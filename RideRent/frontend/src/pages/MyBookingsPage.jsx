import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  Calendar,
  Clock,
  MapPin,
  Car,
  Compass,
  AlertCircle,
  XCircle,
  CheckCircle2,
  Eye,
  X,
  Search,
  ArrowRight,
  ShieldCheck,
  User,
  Phone,
  Mail,
  CreditCard,
  FileText,
  Trash2,
} from 'lucide-react'
import api, { getBackendHost } from '../api'
import {
  getLocalBookings,
  saveLocalBookings,
  cancelBooking,
  deleteBooking,
  markBookingAsDeleted,
  isBookingDeleted,
} from '../services/bookingService'
import toast from 'react-hot-toast'

// Helper to resolve brand/model specific vehicle image
export const getBookingVehicleImage = (booking) => {
  const name = String(booking?.vehicle_name || '').toLowerCase().trim()

  if (name.includes('pulsar')) return '/images/vehicles/bajaj-pulsar-ns200/1-side.jpg'
  if (name.includes('ertiga')) return '/images/vehicles/maruti-ertiga/1-front.jpg'
  if (name.includes('creta')) return '/images/vehicles/hyundai-creta/1-front.jpg'
  if (name.includes('seltos')) return '/images/vehicles/kia-seltos/1-front.jpg'
  if (name.includes('electric activa') || name.includes('activa –') || name.includes('activa -')) {
    return '/images/vehicles/electric-activa-standard/1-main.jpg'
  }
  if (name.includes('activa')) return '/images/vehicles/honda-activa/1-side.jpg'
  if (name.includes('scorpio')) return '/images/vehicles/mahindra-scorpio-n/1-front.jpg'
  if (name.includes('baleno')) return '/images/vehicles/maruti-baleno/1-front.jpg'
  if (name.includes('thar')) return '/images/vehicles/mahindra-thar/1-front.jpg'
  if (name.includes('innova')) return '/images/vehicles/toyota-innova-crysta/1-front.jpg'
  if (name.includes('corolla')) return '/images/vehicles/toyota-corolla/1-front.jpg'
  if (name.includes('classic') || name.includes('bullet') || name.includes('royal enfield')) {
    return '/images/vehicles/royal-enfield-classic-350/1-side.jpg'
  }

  if (
    booking?.vehicle_image &&
    !booking.vehicle_image.includes('toyota-corolla') &&
    booking.vehicle_image !== '/images/vehicles/vehicle-placeholder.svg'
  ) {
    return booking.vehicle_image
  }

  return booking?.vehicle_image || '/images/vehicles/toyota-corolla/1-front.jpg'
}

export const formatDateOnly = (dStr) => {
  if (!dStr) return ''
  return String(dStr).split('T')[0].split(' ')[0].trim()
}

export default function MyBookingsPage() {
  const [bookings, setBookings] = useState(() => {
    try {
      const local = getLocalBookings().filter((b) => !isBookingDeleted(b))
      return Array.isArray(local) && local.length > 0 ? local : []
    } catch {
      return []
    }
  })
  const [loading, setLoading] = useState(false)

  // Modals
  const [viewingBooking, setViewingBooking] = useState(null)
  const [trackModalOpen, setTrackModalOpen] = useState(false)
  const [trackQuery, setTrackQuery] = useState('')
  const [trackResult, setTrackResult] = useState(null)

  const [cancellingId, setCancellingId] = useState(null)
  const [deletingId, setDeletingId] = useState(null)

  // Format booking IDs sequentially: Ride 1, Ride 2, Ride 3, Ride 4... (matching row # 1, 2, 3, 4)
  // Chronological order: 1, 2, 3 at top, new bookings at the bottom!
  const sortAndNormalize = (list) => {
    if (!Array.isArray(list)) return []
    const sorted = [...list].sort((a, b) => {
      const aId = Number(a.backend_id || a.id || 0)
      const bId = Number(b.backend_id || b.id || 0)
      if (aId && bId && aId !== bId) return aId - bId
      const aTime = new Date(a.created_at || a.pickup_datetime || 0).getTime()
      const bTime = new Date(b.created_at || b.pickup_datetime || 0).getTime()
      return aTime - bTime
    })

    return sorted.map((b, idx) => {
      const rowNum = idx + 1
      const rideLabel = `Ride ${rowNum}`
      const bStatus = String(b.status || 'pending').toLowerCase()
      let pStatus = String(b.payment_status || '').toLowerCase()

      if (['cancelled', 'rejected'].includes(bStatus)) {
        pStatus = 'refunded'
      } else if (['confirmed', 'completed'].includes(bStatus)) {
        if (!pStatus || pStatus === 'pending') pStatus = 'paid'
      }

      return {
        ...b,
        row_num: rowNum,
        booking_no: rowNum,
        booking_number: rideLabel,
        status: bStatus,
        payment_status: pStatus,
      }
    })
  }

  const fetchBookings = async (showLoading = false) => {
    if (showLoading && bookings.length === 0) setLoading(true)
    try {
      // 1. Fetch from Laravel backend
      const res = await api.get('/my-bookings').catch(() => null)

      // If backend responds, use database as single source of truth (even when empty)
      if (res && res.data && Array.isArray(res.data.data)) {
        const activeRemote = res.data.data.filter((b) => !isBookingDeleted(b))
        const sorted = sortAndNormalize(activeRemote)
        setBookings(sorted)
        try {
          saveLocalBookings(sorted)
        } catch {
          // Ignore localStorage sync error
        }
      } else {
        const local = getLocalBookings().filter((b) => !isBookingDeleted(b))
        const sorted = sortAndNormalize(local)
        setBookings(sorted)
      }
    } catch {
      const local = getLocalBookings().filter((b) => !isBookingDeleted(b))
      setBookings(sortAndNormalize(local))
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchBookings(false)

    // Re-sync when user switches back to this browser tab or when booking updates
    const handleSync = () => fetchBookings(false)
    window.addEventListener('focus', handleSync)
    document.addEventListener('visibilitychange', handleSync)
    window.addEventListener('storage', handleSync)
    window.addEventListener('riderent-booking-updated', handleSync)

    // Live auto-polling every 15s when active tab so Admin Accept/Reject updates cleanly without hammering the server
    const interval = setInterval(() => {
      if (!document.hidden) {
        fetchBookings(false)
      }
    }, 15000)

    return () => {
      window.removeEventListener('focus', handleSync)
      document.removeEventListener('visibilitychange', handleSync)
      window.removeEventListener('storage', handleSync)
      window.removeEventListener('riderent-booking-updated', handleSync)
      clearInterval(interval)
    }
  }, [])

  // Handle Cancel Booking
  const handleCancel = async (booking) => {
    if (['cancelled', 'rejected'].includes(String(booking.status || '').toLowerCase())) {
      toast.error('This booking is already cancelled.')
      return
    }
    if (!window.confirm(`Are you sure you want to cancel booking ${booking.booking_number}?`)) {
      return
    }

    setCancellingId(booking.id)
    try {
      await cancelBooking(booking.id, 'Customer requested cancellation from portal')
      toast.success(`Booking ${booking.booking_number} cancelled successfully`)
      await fetchBookings()
      if (viewingBooking && viewingBooking.id === booking.id) {
        setViewingBooking((prev) => ({ ...prev, status: 'cancelled', payment_status: 'refunded' }))
      }
    } catch (err) {
      toast.error('Failed to cancel booking')
    } finally {
      setCancellingId(null)
    }
  }

  // Handle Delete Booking (Permanently removed, never restored on refresh)
  const handleDelete = async (booking) => {
    if (!window.confirm(`Are you sure you want to delete booking ${booking.booking_number}? This cannot be undone.`)) {
      return
    }

    setDeletingId(booking.id)
    // Mark as deleted immediately
    markBookingAsDeleted(booking.id, booking.booking_number, booking.booking_no)
    // Optimistically remove from state and immediately re-sequence remaining rides (1, 2, 3...)
    setBookings((prev) => sortAndNormalize(prev.filter((b) => !isBookingDeleted(b) && b.id !== booking.id)))

    try {
      await deleteBooking(booking)
      toast.success(`Booking ${booking.booking_number} deleted successfully`)
      await fetchBookings(false)
      if (viewingBooking && viewingBooking.id === booking.id) {
        setViewingBooking(null)
      }
    } catch (err) {
      toast.error('Failed to delete booking')
    } finally {
      setDeletingId(null)
    }
  }

  // Handle Track Booking Search
  const handleTrackSubmit = (e) => {
    e.preventDefault()
    if (!trackQuery.trim()) return

    const q = trackQuery.trim().toLowerCase().replace('#', '').replace(/^ride\s*/i, '').trim()
    const found = bookings.find((b) => {
      const bNum = (b.booking_number || '').toLowerCase().replace('#', '').replace(/^ride\s*/i, '')
      const bId = String(b.id || '').toLowerCase()
      const bDigits = String(b.booking_number || b.id || '').replace(/\D/g, '')
      const bPhone = (b.customer_phone || '').replace(/\D/g, '')
      return bNum.includes(q) || bId === q || bDigits === q || bPhone.includes(q)
    })

    if (found) {
      setTrackResult(found)
      const foundRideNum = parseInt(String(found.booking_number || found.id).replace(/\D/g, ''), 10) || found.id
      toast.success(`Booking found: Ride ${foundRideNum}`)
    } else {
      setTrackResult(null)
      toast.error('No matching booking found for this ID or Mobile Number')
    }
  }

  const renderStatusBadge = (status) => {
    const s = (status || 'pending').toLowerCase()

    if (s === 'confirmed') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
          <span>Confirmed</span>
        </span>
      )
    }

    if (s === 'rejected') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 text-red-700 border border-red-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-red-500" />
          <span>Rejected</span>
        </span>
      )
    }

    if (s === 'cancelled') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-rose-500" />
          <span>Cancelled</span>
        </span>
      )
    }

    if (s === 'in_progress') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" />
          <span>In Progress</span>
        </span>
      )
    }

    if (s === 'completed') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-700 border border-gray-200 rounded-full text-xs font-black">
          <CheckCircle2 className="w-3.5 h-3.5 text-gray-500" />
          <span>Completed</span>
        </span>
      )
    }

    // Default: Pending (Matches orange pill in screenshot)
    return (
      <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-xs font-black">
        <span className="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" />
        <span>Pending</span>
      </span>
    )
  }

  const renderPaymentStatusBadge = (status) => {
    const s = (status || 'pending').toLowerCase()

    if (s === 'paid') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
          <span>Paid</span>
        </span>
      )
    }

    if (s === 'failed') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-rose-500" />
          <span>Failed</span>
        </span>
      )
    }

    if (s === 'refunded' || s === 'partially_refunded') {
      return (
        <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-700 border border-gray-200 rounded-full text-xs font-black">
          <span className="w-1.5 h-1.5 rounded-full bg-gray-500" />
          <span>Refunded</span>
        </span>
      )
    }

    return (
      <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-xs font-black">
        <span className="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" />
        <span>Pending</span>
      </span>
    )
  }

  return (
    <div className="bg-[#F8FAFC] min-h-screen py-10 text-[#0B1F3A]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* Top Header Row with Title and "Track Booking" Button */}
        <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
              My Bookings
            </h1>
            <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
              Track and manage your bookings in real time.
            </p>
          </div>

          {/* Track Booking Button (Matches Screenshot Panel 4) */}
          <button
            type="button"
            onClick={() => {
              setTrackQuery('')
              setTrackResult(null)
              setTrackModalOpen(true)
            }}
            className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#0B1F3A] hover:bg-[#142B4E] text-white font-black text-xs transition shadow-md active:scale-95 cursor-pointer shrink-0"
          >
            <Compass className="w-4 h-4 text-[#FFC21A]" />
            <span>Track Booking</span>
          </button>
        </div>

        {/* Bookings Table (Exact columns matching screenshot Panel 4) */}
        <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
          {loading ? (
            <div className="p-8 space-y-4">
              {Array.from({ length: 4 }).map((_, i) => (
                <div key={i} className="h-16 bg-gray-50 rounded-2xl animate-pulse" />
              ))}
            </div>
          ) : bookings.length === 0 ? (
            <div className="p-12 text-center">
              <div className="w-16 h-16 rounded-full bg-amber-50 text-[#FFC21A] flex items-center justify-center mx-auto mb-4">
                <Calendar className="w-8 h-8" />
              </div>
              <h3 className="text-lg font-black text-[#0B1F3A]">No bookings yet</h3>
              <p className="text-xs text-gray-500 mt-1 mb-6">
                Explore our car and bike fleet and book your first ride today.
              </p>
              <Link
                to="/vehicles"
                className="py-3 px-6 bg-[#FFC21A] text-[#0B1F3A] font-black text-xs rounded-xl shadow-sm hover:shadow"
              >
                Explore Vehicles Fleet
              </Link>
            </div>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-left border-collapse">
                <thead>
                  <tr className="bg-[#FAFBFD] border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                    <th className="py-4 px-4 text-center w-12">#</th>
                    <th className="py-4 px-6">Booking ID</th>
                    <th className="py-4 px-6">Vehicle</th>
                    <th className="py-4 px-6">Pickup - Drop</th>
                    <th className="py-4 px-6">Dates</th>
                    <th className="py-4 px-6">Amount</th>
                    <th className="py-4 px-6">Payment</th>
                    <th className="py-4 px-6">Status</th>
                    <th className="py-4 px-6 text-center">Action</th>
                  </tr>
                </thead>

                <tbody className="divide-y divide-gray-100 text-xs">
                  {bookings.map((booking, idx) => {
                    const bookingNum = booking.booking_number || `RIDE${7250 - idx}`
                    const pickupLocation = booking.pickup_location || 'SG Highway'
                    const dropLocation = booking.drop_location || 'Destination Bay'
                    const pickupCity = booking.pickup_city || 'Ahmedabad'
                    const dropCity = booking.drop_city || 'Surat'
                    const bStatus = (booking.status || 'pending').toLowerCase()
                    const isConfirmed = ['confirmed', 'completed'].includes(bStatus)
                    const isCancelled = ['cancelled', 'rejected'].includes(bStatus)
                    const isPending = bStatus === 'pending'
                    const canCancel = isPending

                    // Derive true payment status: cancelled bookings ALWAYS show Refunded, NEVER Paid
                    let pStatus = (booking.payment_status || '').toLowerCase()
                    if (isCancelled) {
                      pStatus = 'refunded'
                    } else if (isConfirmed) {
                      pStatus = (pStatus === 'failed') ? 'failed' : 'paid'
                    } else if (!pStatus) {
                      pStatus = 'pending'
                    }

                    const payMethodDisplay = booking.payment_method || (booking.payment_type ? String(booking.payment_type).toUpperCase() : 'COD')

                    return (
                      <tr key={booking.id} className="hover:bg-[#F8FAFC] transition-colors">
                        {/* 0. Sequential Row Number (1, 2, 3...) */}
                        <td className="py-4 px-4 text-center font-bold text-gray-400 text-xs">
                          {idx + 1}
                        </td>

                        {/* 1. Booking ID (Ride 1, Ride 2, Ride 3, etc.) */}
                        <td className="py-4 px-6 font-black text-[#0B1F3A]">
                          {booking.booking_number || `Ride ${idx + 1}`}
                        </td>

                        {/* 2. Vehicle Thumbnail & Name */}
                        <td className="py-4 px-6">
                          <div className="flex items-center gap-3">
                            <div className="w-14 h-10 bg-[#F1F5F9] rounded-xl flex items-center justify-center p-1 overflow-hidden shrink-0">
                              <img
                                src={getBookingVehicleImage(booking)}
                                alt={booking.vehicle_name}
                                className="max-h-full max-w-full object-contain"
                                onError={(e) => {
                                  e.target.onerror = null
                                  e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                                }}
                              />
                            </div>
                            <span className="font-bold text-[#0B1F3A] line-clamp-1">
                              {booking.vehicle_name}
                            </span>
                          </div>
                        </td>

                        {/* 3. Pickup - Drop */}
                        <td className="py-4 px-6">
                          <div className="font-bold text-[#0B1F3A]">
                            {(() => {
                              const pC = booking.pickup_city || 'Rajkot'
                              const dC = (booking.drop_city && booking.drop_city.toLowerCase() !== 'drop') ? booking.drop_city : 'Ahmedabad'
                              return `${pC} to ${dC}`
                            })()}
                          </div>
                        </td>

                        {/* 4. Dates */}
                        <td className="py-4 px-6">
                          <div className="font-semibold text-gray-700">
                            {formatDateOnly(booking.pickup_date || '20-11-2026')}
                          </div>
                          <div className="font-semibold text-gray-500 text-[11px] mt-0.5">
                            to {formatDateOnly(booking.return_date || booking.drop_date || booking.pickup_date || '20-11-2026')}
                          </div>
                        </td>

                        {/* 5. Total Amount */}
                        <td className="py-4 px-6 font-black text-[#0B1F3A]">
                          ₹{Number(booking.total_amount || 1785).toLocaleString('en-IN')}
                        </td>

                        {/* 6. Payment Method (UPI, COD, Net Banking) */}
                        <td className="py-4 px-6 font-semibold text-gray-600">
                          {payMethodDisplay}
                        </td>

                        {/* 7. Status Badge */}
                        <td className="py-4 px-6">
                          {renderStatusBadge(booking.status)}
                        </td>

                        {/* 8. Actions (Matching Panel 6: View button + Invoice when confirmed + Delete) */}
                        <td className="py-4 px-6 text-center">
                          <div className="flex items-center justify-center gap-2">
                            {/* View Details Button */}
                            <button
                              type="button"
                              onClick={() => setViewingBooking(booking)}
                              className="px-3 py-1.5 rounded-lg bg-[#0B1F3A] hover:bg-[#142B4E] text-white font-bold text-xs transition shadow-2xs cursor-pointer flex items-center gap-1"
                              title="View"
                            >
                              <span>View</span>
                            </button>

                            {/* Download Invoice PDF: ONLY when Confirmed */}
                            {isConfirmed && pStatus === 'paid' && (
                              <a
                                href={`${getBackendHost()}/my-bookings/${booking.backend_id || booking.id}/invoice`}
                                target="_blank"
                                rel="noreferrer"
                                className="p-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition shadow-2xs cursor-pointer inline-flex items-center justify-center"
                                title="Invoice PDF"
                              >
                                <FileText className="w-3.5 h-3.5" />
                              </a>
                            )}

                            {/* Delete Booking */}
                            <button
                              type="button"
                              disabled={deletingId === booking.id}
                              onClick={() => handleDelete(booking)}
                              className="p-1.5 rounded-lg bg-gray-100 hover:bg-rose-50 text-gray-400 hover:text-rose-600 border border-gray-200 hover:border-rose-200 transition shadow-2xs cursor-pointer disabled:opacity-50"
                              title="Delete"
                            >
                              <Trash2 className="w-3.5 h-3.5" />
                            </button>
                          </div>
                        </td>
                      </tr>
                    )
                  })}
                </tbody>
              </table>
            </div>
          )}
        </div>

      </div>

      {/* ========================================================
          VIEW BOOKING DETAILS MODAL
         ======================================================== */}
      {viewingBooking && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl relative border border-gray-100 my-8">
            <button
              onClick={() => setViewingBooking(null)}
              className="absolute top-5 right-5 text-gray-400 hover:text-gray-600 cursor-pointer"
            >
              <X className="w-5 h-5" />
            </button>

            <div className="flex items-center gap-3 mb-4">
              <div className="w-10 h-10 rounded-2xl bg-[#FFC21A]/20 flex items-center justify-center text-[#0B1F3A]">
                <Calendar className="w-5 h-5" />
              </div>
              <div>
                <h3 className="text-lg font-black text-[#0B1F3A]">
                  Booking Details {viewingBooking.booking_number}
                </h3>
                <span className="text-xs text-gray-400 font-semibold">
                  Created {new Date(viewingBooking.created_at).toLocaleDateString()}
                </span>
              </div>
            </div>

            {/* Status Pill */}
            <div className="mb-5 flex items-center justify-between bg-[#F8FAFC] p-3 rounded-2xl border border-gray-100">
              <span className="text-xs font-bold text-gray-500">Current Status:</span>
              <div>{renderStatusBadge(viewingBooking.status)}</div>
            </div>

            {/* Confirmed Notice & Invoice Download */}
            {['confirmed', 'completed'].includes(String(viewingBooking.status || '').toLowerCase()) && (
              <div className="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-xs text-emerald-900 font-bold shadow-xs">
                <div className="flex items-center gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
                  <span>Booking is Confirmed!</span>
                </div>
                <a
                  href={`http://localhost:8000/my-bookings/${viewingBooking.backend_id || viewingBooking.id}/invoice`}
                  target="_blank"
                  rel="noreferrer"
                  className="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-black rounded-xl transition inline-flex items-center gap-1 shadow-xs cursor-pointer"
                >
                  <FileText className="w-3.5 h-3.5" />
                  <span>Download Invoice</span>
                </a>
              </div>
            )}

            {viewingBooking.rejection_reason && (
              <div className="mb-4 p-3 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                <strong>Rejection Reason:</strong> {viewingBooking.rejection_reason}
              </div>
            )}

            {/* Vehicle Card Inside Modal */}
            <div className="bg-[#FAFBFD] p-3.5 rounded-2xl border border-gray-100 flex items-center gap-4 mb-4">
              <div className="w-16 h-12 bg-white rounded-xl flex items-center justify-center p-1 border border-gray-100 shrink-0">
                <img
                  src={getBookingVehicleImage(viewingBooking)}
                  alt={viewingBooking.vehicle_name}
                  className="max-h-full max-w-full object-contain"
                />
              </div>
              <div>
                <h4 className="text-sm font-black text-[#0B1F3A]">{viewingBooking.vehicle_name}</h4>
                <p className="text-xs text-gray-500 font-semibold">
                  Driver Mode: <strong className="text-[#0B1F3A]">{viewingBooking.driver_option === 'with_driver' ? 'With Driver (Chauffeur)' : 'Self-Drive'}</strong>
                </p>
              </div>
            </div>

            {/* Trip Details Grid */}
            <div className="grid grid-cols-2 gap-3 text-xs mb-5">
              <div className="bg-[#F8FAFC] p-3 rounded-xl col-span-2">
                <span className="text-gray-400 font-bold block mb-0.5">Trip &amp; Route</span>
                <span className="font-bold text-[#0B1F3A] flex items-center gap-2">
                  <span className={`px-2 py-0.5 rounded text-[10px] font-black ${
                    viewingBooking.trip_type === 'one_way' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'
                  }`}>
                    {viewingBooking.trip_type === 'one_way' ? 'One way' : 'Round trip'}
                  </span>
                  <span>{viewingBooking.route || (viewingBooking.trip_type === 'one_way' ? `${viewingBooking.pickup_city} → ${viewingBooking.drop_city}` : `${viewingBooking.pickup_city} → ${viewingBooking.drop_city} → ${viewingBooking.pickup_city}`)}</span>
                </span>
              </div>

              <div className="bg-[#F8FAFC] p-3 rounded-xl">
                <span className="text-gray-400 font-bold block mb-0.5">Pickup Location</span>
                <span className="font-bold text-[#0B1F3A]">{viewingBooking.pickup_city} ({viewingBooking.pickup_location})</span>
              </div>

              <div className="bg-[#F8FAFC] p-3 rounded-xl">
                <span className="text-gray-400 font-bold block mb-0.5">Drop Location</span>
                <span className="font-bold text-[#0B1F3A]">{viewingBooking.drop_city || viewingBooking.pickup_city} ({viewingBooking.drop_location || 'Standard Drop'})</span>
              </div>

              <div className="bg-[#F8FAFC] p-3 rounded-xl">
                <span className="text-gray-400 font-bold block mb-0.5">Pickup Date &amp; Time</span>
                <span className="font-bold text-[#0B1F3A]">{viewingBooking.pickup_date} @ {viewingBooking.pickup_time || '10:00 AM'}</span>
              </div>

              <div className="bg-[#F8FAFC] p-3 rounded-xl">
                <span className="text-gray-400 font-bold block mb-0.5">Return Date &amp; Time</span>
                <span className="font-bold text-[#0B1F3A]">{viewingBooking.return_date} @ {viewingBooking.return_time || '10:00 AM'}</span>
              </div>
            </div>

            {/* Total Fare */}
            <div className="border-t border-gray-100 pt-4 flex items-center justify-between mb-6">
              <span className="text-sm font-bold text-gray-500">Total Rental Fare:</span>
              <span className="text-2xl font-black text-[#0B1F3A]">
                ₹{Number(viewingBooking.total_amount).toLocaleString('en-IN')}
              </span>
            </div>

            {/* Cancel Booking Button (for Pending or Confirmed) */}
            {['pending', 'confirmed'].includes(String(viewingBooking.status || '').toLowerCase()) && (
              <button
                type="button"
                onClick={() => handleCancel(viewingBooking)}
                disabled={cancellingId === viewingBooking.id}
                className="w-full py-3 bg-rose-50 hover:bg-rose-100 text-rose-700 font-black text-xs rounded-xl transition border border-rose-200 cursor-pointer"
              >
                {cancellingId === viewingBooking.id ? 'Cancelling...' : 'Cancel Ride Booking'}
              </button>
            )}
          </div>
        </div>
      )}

      {/* ========================================================
          TRACK BOOKING MODAL
         ======================================================== */}
      {trackModalOpen && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl relative border border-gray-100">
            <button
              onClick={() => setTrackModalOpen(false)}
              className="absolute top-5 right-5 text-gray-400 hover:text-gray-600 cursor-pointer"
            >
              <X className="w-5 h-5" />
            </button>

            <div className="flex items-center gap-3 mb-4">
              <div className="w-10 h-10 rounded-2xl bg-[#0B1F3A] flex items-center justify-center text-[#FFC21A]">
                <Compass className="w-5 h-5" />
              </div>
              <div>
                <h3 className="text-lg font-black text-[#0B1F3A]">Track Your Ride</h3>
                <span className="text-xs text-gray-400 font-semibold">Enter Booking ID or Mobile Number</span>
              </div>
            </div>

            <form onSubmit={handleTrackSubmit} className="space-y-4 mb-4">
              <div className="relative">
                <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                <input
                  type="text"
                  required
                  value={trackQuery}
                  onChange={(e) => setTrackQuery(e.target.value)}
                  placeholder="e.g. BK001 or 9825123456"
                  className="w-full pl-10 pr-4 py-3 bg-[#FAFBFD] border border-gray-200 rounded-2xl text-xs font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <button
                type="submit"
                className="w-full py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs rounded-xl shadow-xs transition"
              >
                Track Booking Status
              </button>
            </form>

            {/* Found Result Card */}
            {trackResult && (
              <div className="bg-[#FAFBFD] p-4 rounded-2xl border border-gray-100 space-y-3">
                <div className="flex items-center justify-between">
                  <span className="font-black text-sm text-[#0B1F3A]">{trackResult.booking_number}</span>
                  <div>{renderStatusBadge(trackResult.status)}</div>
                </div>
                <p className="text-xs text-gray-600 font-semibold">
                  Vehicle: <strong className="text-[#0B1F3A]">{trackResult.vehicle_name}</strong>
                </p>
                <p className="text-xs text-gray-600 font-semibold">
                  Customer: <strong className="text-[#0B1F3A]">{trackResult.customer_name}</strong>
                </p>
                <div className="pt-2 border-t border-gray-200/60 flex items-center justify-between">
                  <span className="text-xs font-bold text-gray-500">Amount: ₹{trackResult.total_amount}</span>
                  <button
                    type="button"
                    onClick={() => {
                      setTrackModalOpen(false)
                      setViewingBooking(trackResult)
                    }}
                    className="text-xs font-extrabold text-[#0B1F3A] hover:underline"
                  >
                    View Full Details &rarr;
                  </button>
                </div>
              </div>
            )}
          </div>
        </div>
      )}

    </div>
  )
}
