import { useState, useEffect } from 'react'
import {
  KeyRound,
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
import { getLocalBookings, markVehicleHandover } from '../../services/bookingService'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AgentHandover() {
  const { user } = useAuth()
  const [bookings, setBookings] = useState([])
  const [loading, setLoading] = useState(true)
  const [handingOverId, setHandingOverId] = useState(null)

  const loadData = () => {
    setLoading(true)
    const local = getLocalBookings()
    // Bookings that are Confirmed and waiting for vehicle handover
    const ready = local.filter((b) => b.status === 'confirmed' || (b.status === 'in_progress' && !b.handover_done))
    setBookings(ready)
    setLoading(false)
  }

  useEffect(() => {
    loadData()
  }, [])

  const handleCompleteHandover = async (booking) => {
    setHandingOverId(booking.id)
    try {
      await markVehicleHandover(booking.id)
      toast.success(`Vehicle handover completed for ${booking.booking_number}! Ride is now IN PROGRESS.`)
      loadData()
    } catch {
      toast.error('Failed to update handover status')
    } finally {
      setHandingOverId(null)
    }
  }

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
            Vehicle Handover Dispatch
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
            Verify customer identity documents, inspect vehicle condition, and handover keys.
          </p>
        </div>
        <span className="px-4 py-2 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-black self-start">
          {bookings.length} Ready for Handover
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
            <KeyRound className="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <h3 className="text-base font-black text-[#0B1F3A]">No vehicles pending handover</h3>
            <p className="text-xs text-gray-400 mt-1">All confirmed bookings for your hub have been dispatched.</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-[#FAFBFD] border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                  <th className="py-4 px-6">Booking ID</th>
                  <th className="py-4 px-6">Vehicle</th>
                  <th className="py-4 px-6">Customer &amp; Phone</th>
                  <th className="py-4 px-6">Pickup Hub</th>
                  <th className="py-4 px-6">Documents Status</th>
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
                      <div className="text-[11px] text-gray-400">{b.driver_option === 'with_driver' ? 'Chauffeur' : 'Self-Drive'}</div>
                    </td>
                    <td className="py-4 px-6">
                      <div className="font-bold text-[#0B1F3A]">{b.customer_name}</div>
                      <div className="text-[11px] text-gray-500 font-semibold">{b.customer_phone}</div>
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-semibold">
                      {b.pickup_city} ({b.pickup_location})
                    </td>
                    <td className="py-4 px-6">
                      <span className="inline-flex items-center gap-1 text-emerald-600 font-extrabold bg-emerald-50 px-2.5 py-1 rounded-full text-[11px]">
                        <ShieldCheck className="w-3.5 h-3.5" />
                        <span>Verified</span>
                      </span>
                    </td>
                    <td className="py-4 px-6 text-center">
                      <button
                        type="button"
                        onClick={() => handleCompleteHandover(b)}
                        disabled={handingOverId === b.id}
                        className="py-2 px-4 rounded-xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs transition shadow-xs cursor-pointer active:scale-95"
                      >
                        {handingOverId === b.id ? 'Updating...' : 'Handover Vehicle'}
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
