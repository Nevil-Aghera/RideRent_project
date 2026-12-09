import { useState, useEffect } from 'react'
import {
  RotateCcw,
  CheckCircle2,
  Clock,
  Car,
  User,
  Phone,
  ShieldCheck,
  Calendar,
  AlertCircle,
  FileCheck,
} from 'lucide-react'
import { getLocalBookings, markVehicleReturn } from '../../services/bookingService'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AgentReturn() {
  const { user } = useAuth()
  const [bookings, setBookings] = useState([])
  const [loading, setLoading] = useState(true)
  const [returningId, setReturningId] = useState(null)

  const loadData = () => {
    setLoading(true)
    const local = getLocalBookings()
    // Bookings that are in-progress / handed over and pending return
    const onRoad = local.filter((b) => b.status === 'in_progress' || (b.status === 'confirmed' && b.handover_done))
    setBookings(onRoad)
    setLoading(false)
  }

  useEffect(() => {
    loadData()
  }, [])

  const handleCompleteReturn = async (booking) => {
    setReturningId(booking.id)
    try {
      await markVehicleReturn(booking.id)
      toast.success(`Vehicle returned successfully for ${booking.booking_number}! Status: COMPLETED.`)
      loadData()
    } catch {
      toast.error('Failed to complete return process')
    } finally {
      setReturningId(null)
    }
  }

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
            Vehicle Return &amp; Inspection
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
            Check odometer reading, fuel level, verify zero damage, and accept returned vehicle.
          </p>
        </div>
        <span className="px-4 py-2 bg-blue-50 text-blue-700 border border-blue-200 rounded-xl text-xs font-black self-start">
          {bookings.length} Vehicles On Road
        </span>
      </div>

      <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        {loading ? (
          <div className="p-8 space-y-4">
            {Array.from({ length: 3 }).map((_, i) => (
              <div key={i} className="h-16 bg-gray-50 rounded-2xl animate-pulse" />
            ))}
          </div>
        ) : bookings.length === 0 ? (
          <div className="p-12 text-center">
            <RotateCcw className="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <h3 className="text-base font-black text-[#0B1F3A]">No vehicles pending return</h3>
            <p className="text-xs text-gray-400 mt-1">All dispatched vehicles have been inspected and returned.</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-[#FAFBFD] border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                  <th className="py-4 px-6">Booking ID</th>
                  <th className="py-4 px-6">Vehicle</th>
                  <th className="py-4 px-6">Customer</th>
                  <th className="py-4 px-6">Expected Return Date</th>
                  <th className="py-4 px-6">Drop Location</th>
                  <th className="py-4 px-6 text-center">Action</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100">
                {bookings.map((b) => (
                  <tr key={b.id} className="hover:bg-[#F8FAFC] transition-colors">
                    <td className="py-4 px-6 font-black text-[#0B1F3A]">
                      {b.booking_number}
                    </td>
                    <td className="py-4 px-6">
                      <div className="font-bold text-[#0B1F3A]">{b.vehicle_name}</div>
                      <div className="text-[11px] text-gray-400">Total: ₹{b.total_amount}</div>
                    </td>
                    <td className="py-4 px-6">
                      <div className="font-bold text-[#0B1F3A]">{b.customer_name}</div>
                      <div className="text-[11px] text-gray-500 font-semibold">{b.customer_phone}</div>
                    </td>
                    <td className="py-4 px-6 text-gray-700 font-semibold">
                      {b.return_date} @ {b.return_time || '10:00 AM'}
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-semibold">
                      {b.drop_city || b.pickup_city} ({b.drop_location || 'Main Hub'})
                    </td>
                    <td className="py-4 px-6 text-center">
                      <button
                        type="button"
                        onClick={() => handleCompleteReturn(b)}
                        disabled={returningId === b.id}
                        className="py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs transition shadow-xs cursor-pointer active:scale-95"
                      >
                        {returningId === b.id ? 'Verifying...' : 'Accept Return'}
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  )
}
