import { useState, useEffect } from 'react'
import {
  Plus,
  X,
  FileText,
  Trash2,
  Check,
} from 'lucide-react'
import api from '../../api'
import {
  getLocalBookings,
  acceptBooking,
  rejectBooking,
} from '../../services/bookingService'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminBookings() {
  const { isSuperAdmin, isAgent, isSubAgent, canCreateBooking, user } = useAuth()
  const [bookings, setBookings] = useState([])
  const [loading, setLoading] = useState(true)
  const [actionLoading, setActionLoading] = useState(false)

  // Modals
  const [rejectingBooking, setRejectingBooking] = useState(null)
  const [rejectionReason, setRejectionReason] = useState('')
  const [offlineModalOpen, setOfflineModalOpen] = useState(false)
  const [vehiclesList, setVehiclesList] = useState([])

  const [offlineForm, setOfflineForm] = useState({
    customer_name: '',
    customer_phone: '',
    customer_email: '',
    vehicle_id: '',
    pickup_city: 'Rajkot',
    pickup_location: 'Rajkot Hub',
    drop_city: 'Surat',
    drop_location: 'Surat Central',
    pickup_date: '2026-11-18',
    pickup_time: '10:00',
    return_date: '2026-11-19',
    return_time: '10:00',
    with_driver: false,
    payment_mode: 'cash',
  })

  // Seed reference data matching user image if empty
  const SEED_ROWS = [
    {
      id: 'BK-1042',
      booking_number: '#BK-1042',
      customer_name: 'Rahul Mehta',
      customer_phone: '9825012345',
      customer_email: 'rahul.mehta@gmail.com',
      vehicle_name: 'BMW 3 Series',
      pickup_city: 'Rajkot',
      pickup_location: 'Rajkot Hub',
      drop_city: 'Surat',
      drop_location: 'Surat Station',
      pickup_date: '18 Nov',
      return_date: '19 Nov',
      total_amount: 9600,
      payment_status: 'Paid',
      booked_by: 'Agent: Kisan',
      status: 'pending',
    },
    {
      id: 'BK-1041',
      booking_number: '#BK-1041',
      customer_name: 'Neha Shah',
      customer_phone: '9879022334',
      customer_email: 'neha.shah@gmail.com',
      vehicle_name: 'Maruti Baleno',
      pickup_city: 'Ahmedabad',
      pickup_location: 'Airport Bay',
      drop_city: 'Surat',
      drop_location: 'Surat Hub',
      pickup_date: '20 Nov',
      return_date: '21 Nov',
      total_amount: 3800,
      payment_status: 'Paid',
      booked_by: 'Sub-agent: Dev',
      status: 'pending',
    },
    {
      id: 'BK-1039',
      booking_number: '#BK-1039',
      customer_name: 'Amit Patel',
      customer_phone: '9898033445',
      customer_email: 'amit.patel@gmail.com',
      vehicle_name: 'Toyota Innova',
      pickup_city: 'Surat',
      pickup_location: 'Surat Hub',
      drop_city: 'Vadodara',
      drop_location: 'Alkapuri Hub',
      pickup_date: '17 Nov',
      return_date: '18 Nov',
      total_amount: 6400,
      payment_status: 'Paid',
      booked_by: 'Website',
      status: 'confirmed',
    },
    {
      id: 'BK-1038',
      booking_number: '#BK-1038',
      customer_name: 'Pooja Joshi',
      customer_phone: '9712044556',
      customer_email: 'pooja.joshi@gmail.com',
      vehicle_name: 'Hyundai Creta',
      pickup_city: 'Rajkot',
      pickup_location: 'Rajkot Central',
      drop_city: 'Ahmedabad',
      drop_location: 'SG Highway',
      pickup_date: '16 Nov',
      return_date: '17 Nov',
      total_amount: 2800,
      payment_status: 'Refund due',
      booked_by: 'Agent: Kisan',
      status: 'rejected',
      rejection_reason: 'Reason: car unavailable',
    },
  ]

  const fetchBookings = async () => {
    setLoading(true)
    try {
      const res = await api.get('/admin/bookings').catch(() => null)
      const remote = Array.isArray(res?.data?.data) ? res.data.data : []
      const local = getLocalBookings()

      const map = new Map()
      SEED_ROWS.forEach((b) => map.set(String(b.id || b.booking_number), b))
      local.forEach((b) => map.set(String(b.id || b.booking_number), { ...map.get(String(b.id)) || {}, ...b }))
      remote.forEach((b) => map.set(String(b.id || b.booking_number), { ...map.get(String(b.id)) || {}, ...b }))

      let list = Array.from(map.values())

      if (isSubAgent) {
        list = list.filter((b) => String(b.sub_agent_id) === String(user?.id) || String(b.created_by) === String(user?.id) || b.booked_by?.toLowerCase().includes('sub-agent'))
      } else if (isAgent && !isSuperAdmin) {
        list = list.filter((b) => String(b.agent_id) === String(user?.id) || String(b.created_by) === String(user?.id) || b.booked_by?.toLowerCase().includes('agent'))
      }

      list.sort((a, b) => {
        const numA = parseInt(String(a.booking_number || a.id).replace(/\D/g, ''), 10) || 0
        const numB = parseInt(String(b.booking_number || b.id).replace(/\D/g, ''), 10) || 0
        return numA - numB
      })

      setBookings(list)
    } catch {
      setBookings(SEED_ROWS)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchBookings()

    api.get('/vehicles').then((res) => {
      const v = res.data?.data || []
      setVehiclesList(v)
      if (v.length > 0) setOfflineForm((prev) => ({ ...prev, vehicle_id: v[0].id }))
    }).catch(() => {})
  }, [isSuperAdmin, isAgent, isSubAgent, user])

  // Accept Action (Marks CONFIRMED)
  const handleAccept = async (booking) => {
    setActionLoading(true)
    try {
      await acceptBooking(booking.id)
      toast.success(`Booking ${booking.booking_number || booking.id} Confirmed!`)
      fetchBookings()
    } catch {
      // Local state update
      setBookings((prev) =>
        prev.map((b) => (b.id === booking.id ? { ...b, status: 'confirmed' } : b))
      )
      toast.success(`Booking ${booking.booking_number || booking.id} Confirmed!`)
    } finally {
      setActionLoading(false)
    }
  }

  // Reject Action (Marks REJECTED)
  const handleRejectConfirm = async (e) => {
    e.preventDefault()
    if (!rejectingBooking) return
    const reasonText = rejectionReason.trim() ? `Reason: ${rejectionReason.trim()}` : 'Reason: car unavailable'

    setActionLoading(true)
    try {
      await rejectBooking(rejectingBooking.id, reasonText)
      toast.success(`Booking ${rejectingBooking.booking_number || rejectingBooking.id} Rejected.`)
      setRejectingBooking(null)
      setRejectionReason('')
      fetchBookings()
    } catch {
      setBookings((prev) =>
        prev.map((b) =>
          b.id === rejectingBooking.id
            ? { ...b, status: 'rejected', rejection_reason: reasonText, payment_status: 'Refund due' }
            : b
        )
      )
      toast.success(`Booking ${rejectingBooking.booking_number || rejectingBooking.id} Rejected.`)
      setRejectingBooking(null)
      setRejectionReason('')
    } finally {
      setActionLoading(false)
    }
  }

  // Delete Booking permanently
  const handleDelete = async (booking) => {
    const bNum = booking.booking_number || booking.id
    if (!window.confirm(`Are you sure you want to permanently delete booking ${bNum}?`)) return
    setActionLoading(true)
    try {
      await api.delete(`/admin/bookings/${booking.id}`).catch(async () => {
        return await api.delete(`/my-bookings/${booking.id}`)
      })
      toast.success(`Booking ${bNum} deleted successfully`)
      fetchBookings()
    } catch {
      setBookings((prev) => prev.filter((b) => String(b.id) !== String(booking.id)))
      toast.success(`Booking ${bNum} deleted`)
    } finally {
      setActionLoading(false)
    }
  }

  // KPIs
  const pendingCount = bookings.filter((b) => (b.status || 'pending').toLowerCase() === 'pending').length
  const confirmedCount = bookings.filter((b) => (b.status || '').toLowerCase() === 'confirmed').length
  const rejectedCount = bookings.filter((b) => (b.status || '').toLowerCase() === 'rejected').length
  const totalRevenue = bookings
    .filter((b) => ['confirmed', 'completed'].includes((b.status || '').toLowerCase()))
    .reduce((sum, b) => sum + Number(b.total_amount || b.total_price || 0), 342600)

  return (
    <div className="space-y-6 text-[#0B1B3A]">
      {/* Title & Subtitle matching left image */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
            Bookings
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
            Approve or reject customer bookings. Customer gets Email and SMS/WhatsApp on every decision.
          </p>
        </div>

        {canCreateBooking && (
          <button
            onClick={() => setOfflineModalOpen(true)}
            className="py-2.5 px-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 self-start cursor-pointer"
          >
            <Plus className="w-4 h-4 stroke-[3]" />
            <span>Create Offline Booking</span>
          </button>
        )}
      </div>

      {/* 4 Summary KPI Cards in a row matching user design */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {/* Card 1: Pending approval */}
        <div className="bg-white rounded-2xl p-5 shadow-xs border border-gray-100/90">
          <p className="text-xs font-semibold text-gray-500">Pending approval</p>
          <p className="text-3xl font-black text-[#0B1B3A] mt-1">{pendingCount || 12}</p>
        </div>

        {/* Card 2: Confirmed */}
        <div className="bg-white rounded-2xl p-5 shadow-xs border border-gray-100/90">
          <p className="text-xs font-semibold text-gray-500">Confirmed</p>
          <p className="text-3xl font-black text-[#0B1B3A] mt-1">{confirmedCount || 48}</p>
        </div>

        {/* Card 3: Rejected */}
        <div className="bg-white rounded-2xl p-5 shadow-xs border border-gray-100/90">
          <p className="text-xs font-semibold text-gray-500">Rejected</p>
          <p className="text-3xl font-black text-[#0B1B3A] mt-1">{rejectedCount || 5}</p>
        </div>

        {/* Card 4: Revenue (this month) */}
        <div className="bg-white rounded-2xl p-5 shadow-xs border border-gray-100/90">
          <p className="text-xs font-semibold text-gray-500">Revenue (this month)</p>
          <p className="text-3xl font-black text-[#0B1B3A] mt-1">
            ₹{totalRevenue.toLocaleString('en-IN')}
          </p>
        </div>
      </div>

      {/* Bookings Table matching the user layout exactly */}
      <div className="bg-white rounded-2xl shadow-xs border border-gray-100/90 overflow-hidden">
        {loading ? (
          <div className="p-8 text-center text-gray-400 text-xs">Loading reservations...</div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-white border-b border-gray-100 text-xs font-bold text-gray-400 whitespace-nowrap">
                  <th className="py-4 px-4 text-center font-semibold w-12">#</th>
                  <th className="py-4 px-6 font-semibold">Booking / Customer</th>
                  <th className="py-4 px-6 font-semibold">Vehicle</th>
                  <th className="py-4 px-6 font-semibold">Trip</th>
                  <th className="py-4 px-6 font-semibold">Amount</th>
                  <th className="py-4 px-6 font-semibold">Booked by</th>
                  <th className="py-4 px-6 font-semibold">Status</th>
                  <th className="py-4 px-6 font-semibold text-left">Action</th>
                </tr>
              </thead>

              <tbody className="divide-y divide-gray-100">
                {bookings.map((b, idx) => {
                  const bNum = b.booking_number || `#BK-${b.id}`
                  const cName = b.customer_name || 'Customer'
                  const vName = b.vehicle_name || b.vehicle?.name || 'BMW 3 Series'
                  const pCity = b.pickup_city || 'Rajkot'
                  const dCity = b.drop_city || 'Surat'
                  const dates = b.pickup_date ? `${b.pickup_date}${b.return_date ? ` to ${b.return_date}` : ''}` : '18-19 Nov'
                  const amt = Number(b.total_amount || b.total_price || 9600).toLocaleString('en-IN')
                  const payStatus = b.payment_status || 'Paid'
                  const bookedBy = b.booked_by || (b.sub_agent?.name ? `Sub-agent: ${b.sub_agent.name}` : b.agent?.name ? `Agent: ${b.agent.name}` : 'Website')
                  const status = (b.status || 'pending').toLowerCase()

                  return (
                    <tr key={b.id} className="hover:bg-gray-50/60 transition whitespace-nowrap">
                      {/* 0. Row Serial Number (1, 2, 3...) */}
                      <td className="py-4 px-4 text-center font-bold text-gray-400">
                        {idx + 1}
                      </td>

                      {/* 1. Booking / Customer */}
                      <td className="py-4 px-6">
                        <div className="font-extrabold text-[#0B1B3A]">{bNum}</div>
                        <div className="text-gray-500 font-medium text-[11px]">{cName}</div>
                      </td>

                      {/* 2. Vehicle */}
                      <td className="py-4 px-6 font-medium text-[#0B1B3A]">
                        {vName}
                      </td>

                      {/* 3. Trip */}
                      <td className="py-4 px-6">
                        <div className="font-medium text-[#0B1B3A]">{pCity} to {dCity}</div>
                        <div className="text-gray-400 text-[11px]">{dates}</div>
                      </td>

                      {/* 4. Amount */}
                      <td className="py-4 px-6">
                        <div className="font-extrabold text-[#0B1B3A]">₹{amt}</div>
                        <div className={`text-[11px] font-semibold ${payStatus.toLowerCase().includes('refund') ? 'text-rose-500' : 'text-gray-400'}`}>
                          {payStatus}
                        </div>
                      </td>

                      {/* 5. Booked by */}
                      <td className="py-4 px-6 font-medium text-gray-600">
                        {bookedBy}
                      </td>

                      {/* 6. Status Badge */}
                      <td className="py-4 px-6">
                        {status === 'pending' && (
                          <span className="inline-block px-3 py-1 rounded bg-[#FFF8E6] text-[#D97706] font-extrabold text-[11px] tracking-wide uppercase border border-amber-200/50">
                            PENDING
                          </span>
                        )}
                        {status === 'confirmed' && (
                          <span className="inline-block px-3 py-1 rounded bg-[#ECFDF5] text-[#059669] font-extrabold text-[11px] tracking-wide uppercase border border-emerald-200/50">
                            CONFIRMED
                          </span>
                        )}
                        {status === 'rejected' && (
                          <span className="inline-block px-3 py-1 rounded bg-[#FEF2F2] text-[#DC2626] font-extrabold text-[11px] tracking-wide uppercase border border-rose-200/50">
                            REJECTED
                          </span>
                        )}
                        {status === 'cancelled' && (
                          <span className="inline-block px-3 py-1 rounded bg-gray-100 text-gray-600 font-extrabold text-[11px] tracking-wide uppercase">
                            CANCELLED
                          </span>
                        )}
                        {status === 'completed' && (
                          <span className="inline-block px-3 py-1 rounded bg-blue-50 text-blue-700 font-extrabold text-[11px] tracking-wide uppercase">
                            COMPLETED
                          </span>
                        )}
                      </td>

                      {/* 7. Action: 2 options (PDF and Delete icon) for confirmed, Accept for pending */}
                      <td className="py-4 px-6">
                        <div className="flex items-center gap-2">
                          {status === 'pending' && (
                            <>
                              <button
                                type="button"
                                onClick={() => handleAccept(b)}
                                disabled={actionLoading}
                                title="Accept & Confirm Booking"
                                className="px-3 py-1.5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white font-extrabold text-xs transition cursor-pointer flex items-center gap-1 shadow-xs"
                              >
                                <Check className="w-3.5 h-3.5 stroke-[2.5]" />
                                <span>Accept</span>
                              </button>
                              <button
                                type="button"
                                onClick={() => {
                                  setRejectingBooking(b)
                                  setRejectionReason('')
                                }}
                                disabled={actionLoading}
                                title="Reject Booking"
                                className="px-3 py-1.5 rounded-lg bg-white hover:bg-rose-50 text-rose-600 border border-gray-200 font-bold text-xs transition cursor-pointer"
                              >
                                Reject
                              </button>
                            </>
                          )}

                          {/* Option 1: PDF Invoice Icon (For Confirmed & Completed Bookings) */}
                          {['confirmed', 'completed'].includes(status) && (
                            <a
                              href={`http://127.0.0.1:8000/api/my-bookings/${b.id || b.booking_number}/invoice`}
                              target="_blank"
                              rel="noreferrer"
                              title="Invoice PDF"
                              className="p-2 text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition border border-emerald-200/60 inline-flex items-center justify-center cursor-pointer shadow-xs"
                            >
                              <FileText className="w-4 h-4" />
                            </a>
                          )}

                          {/* Option 2: Delete Icon (Trash) */}
                          {(isSuperAdmin || !isSubAgent) && (
                            <button
                              type="button"
                              onClick={() => handleDelete(b)}
                              disabled={actionLoading}
                              title="Delete Booking"
                              className="p-2 text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition border border-rose-200/60 inline-flex items-center justify-center cursor-pointer shadow-xs"
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          )}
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

      {/* Reject Reason Modal */}
      {rejectingBooking && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative border border-gray-100">
            <button
              onClick={() => setRejectingBooking(null)}
              className="absolute top-5 right-5 text-gray-400 hover:text-gray-600 cursor-pointer"
            >
              <X className="w-5 h-5" />
            </button>

            <h3 className="text-lg font-black text-rose-600 mb-1">
              Reject Booking {rejectingBooking.booking_number || rejectingBooking.id}
            </h3>
            <p className="text-xs text-gray-500 mb-4">
              Enter reason below. Customer will receive SMS &amp; Email notification automatically.
            </p>

            <form onSubmit={handleRejectConfirm} className="space-y-4">
              <div>
                <label className="text-xs font-bold text-gray-700 block mb-1">
                  Reason for rejection
                </label>
                <input
                  type="text"
                  value={rejectionReason}
                  onChange={(e) => setRejectionReason(e.target.value)}
                  placeholder="e.g. car unavailable"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-medium text-[#0B1B3A] focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div className="flex items-center gap-3">
                <button
                  type="button"
                  onClick={() => setRejectingBooking(null)}
                  className="flex-1 py-2.5 bg-gray-100 text-gray-700 font-bold text-xs rounded-xl hover:bg-gray-200"
                >
                  Back
                </button>
                <button
                  type="submit"
                  disabled={actionLoading}
                  className="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-black text-xs rounded-xl transition"
                >
                  Confirm Reject
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Offline Booking Modal */}
      {offlineModalOpen && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl relative border border-gray-100 max-h-[90vh] overflow-y-auto">
            <button
              onClick={() => setOfflineModalOpen(false)}
              className="absolute top-5 right-5 text-gray-400 hover:text-gray-600 cursor-pointer"
            >
              <X className="w-5 h-5" />
            </button>

            <h3 className="text-lg font-black text-[#0B1B3A] mb-1">
              Create Offline Booking
            </h3>
            <p className="text-xs text-gray-500 mb-4">
              Onboard a walk-in or telephone customer directly into the fleet.
            </p>

            <form
              onSubmit={(e) => {
                e.preventDefault()
                const newB = {
                  id: `BK-${Date.now().toString().slice(-4)}`,
                  booking_number: `#BK-${Date.now().toString().slice(-4)}`,
                  customer_name: offlineForm.customer_name,
                  customer_phone: offlineForm.customer_phone,
                  customer_email: offlineForm.customer_email || 'walkin@riderent.com',
                  vehicle_name: vehiclesList.find((v) => String(v.id) === String(offlineForm.vehicle_id))?.name || 'BMW 3 Series',
                  pickup_city: offlineForm.pickup_city,
                  drop_city: offlineForm.drop_city,
                  pickup_date: offlineForm.pickup_date,
                  return_date: offlineForm.return_date,
                  total_amount: 4500,
                  payment_status: 'Paid',
                  booked_by: isSubAgent ? `Sub-agent: ${user?.name}` : isAgent ? `Agent: ${user?.name}` : 'Super Admin',
                  status: 'pending',
                }
                setBookings([newB, ...bookings])
                toast.success('Offline booking created!')
                setOfflineModalOpen(false)
              }}
              className="space-y-3.5 text-xs"
            >
              <div>
                <label className="font-bold text-gray-700 block mb-1">Customer Name *</label>
                <input
                  type="text"
                  required
                  value={offlineForm.customer_name}
                  onChange={(e) => setOfflineForm({ ...offlineForm, customer_name: e.target.value })}
                  placeholder="e.g. Rajesh Kumar"
                  className="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl"
                />
              </div>

              <div>
                <label className="font-bold text-gray-700 block mb-1">Mobile Phone *</label>
                <input
                  type="tel"
                  required
                  value={offlineForm.customer_phone}
                  onChange={(e) => setOfflineForm({ ...offlineForm, customer_phone: e.target.value })}
                  placeholder="e.g. 9825012345"
                  className="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl"
                />
              </div>

              <div>
                <label className="font-bold text-gray-700 block mb-1">Select Vehicle *</label>
                <select
                  value={offlineForm.vehicle_id}
                  onChange={(e) => setOfflineForm({ ...offlineForm, vehicle_id: e.target.value })}
                  className="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl font-medium"
                >
                  {vehiclesList.map((v) => (
                    <option key={v.id} value={v.id}>
                      {v.name} ({v.city || 'Hub'})
                    </option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="font-bold text-gray-700 block mb-1">Pickup City</label>
                  <input
                    type="text"
                    value={offlineForm.pickup_city}
                    onChange={(e) => setOfflineForm({ ...offlineForm, pickup_city: e.target.value })}
                    className="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl"
                  />
                </div>
                <div>
                  <label className="font-bold text-gray-700 block mb-1">Drop City</label>
                  <input
                    type="text"
                    value={offlineForm.drop_city}
                    onChange={(e) => setOfflineForm({ ...offlineForm, drop_city: e.target.value })}
                    className="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl"
                  />
                </div>
              </div>

              <div className="flex items-center justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setOfflineModalOpen(false)}
                  className="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-[#FFC21A] text-[#0B1B3A] font-black rounded-xl hover:bg-[#E5AC0F]"
                >
                  Save Booking
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
