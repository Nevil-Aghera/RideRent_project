import { useState, useEffect } from 'react'
import {
  Compass,
  Clock,
  CheckCircle,
  AlertTriangle,
  Ban,
  Search,
  Car,
  Calendar,
  MapPin,
  UserCheck,
  UserX,
  X,
  RefreshCw,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminRides() {
  const { hasPermission } = useAuth()
  const [rides, setRides] = useState([])
  const [counts, setCounts] = useState({ all: 0, ongoing: 0, upcoming: 0, completed: 0, cancelled: 0 })
  const [loading, setLoading] = useState(true)
  const [activeTab, setActiveTab] = useState('all')
  const [search, setSearch] = useState('')
  const [cityFilter, setCityFilter] = useState('')
  const [vehicleTypeFilter, setVehicleTypeFilter] = useState('')

  // Cancel ride modal
  const [cancelRideModal, setCancelRideModal] = useState(null)
  const [cancelReason, setCancelReason] = useState('')
  const [cancelling, setCancelling] = useState(false)

  const canEdit = hasPermission('rides', 'edit')

  const fetchRides = async () => {
    try {
      setLoading(true)
      const res = await api.get('/admin/rides', {
        params: {
          tab: activeTab,
          search: search || undefined,
          city: cityFilter || undefined,
          vehicle_type: vehicleTypeFilter || undefined,
        },
      })
      setRides(res.data.data || [])
      if (res.data.counts) {
        setCounts(res.data.counts)
      }
    } catch {
      toast.error('Failed to load rides')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    const timer = setTimeout(() => {
      fetchRides()
    }, 250)
    return () => clearTimeout(timer)
  }, [activeTab, search, cityFilter, vehicleTypeFilter])

  const handleCancelSubmit = async (e) => {
    e.preventDefault()
    if (!cancelRideModal) return

    try {
      setCancelling(true)
      await api.patch(`/admin/rides/${cancelRideModal.id}/cancel`, {
        reason: cancelReason,
      })
      toast.success(`Ride #${cancelRideModal.id} has been cancelled`)
      setCancelRideModal(null)
      setCancelReason('')
      fetchRides()
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to cancel ride')
    } finally {
      setCancelling(false)
    }
  }

  const formatDateTime = (dtStr) => {
    if (!dtStr) return 'N/A'
    const d = new Date(dtStr)
    return d.toLocaleString('en-IN', {
      day: 'numeric',
      month: 'short',
      hour: '2-digit',
      minute: '2-digit',
    })
  }

  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-black text-[#0B1F3A] flex items-center gap-2.5">
            <Compass className="w-7 h-7 text-[#FFC21A]" />
            Rides &amp; Trips Management
          </h1>
          <p className="text-sm text-gray-500 mt-1">
            Track ongoing trips, upcoming customer departures, completed rentals, and dispatch operations
          </p>
        </div>
        <button
          onClick={fetchRides}
          className="px-4 py-2 bg-white hover:bg-gray-50 text-[#0B1F3A] border border-gray-200 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer shadow-xs self-start"
        >
          <RefreshCw className="w-3.5 h-3.5" />
          <span>Refresh Data</span>
        </button>
      </div>

      {/* Tabs */}
      <div className="flex flex-wrap gap-2 border-b border-gray-200 pb-3">
        {[
          { key: 'all', label: 'All Trips', count: counts.all, color: 'bg-gray-100 text-gray-800' },
          { key: 'ongoing', label: '🚗 Ongoing Now', count: counts.ongoing, color: 'bg-amber-100 text-amber-900 font-bold' },
          { key: 'upcoming', label: '🗓️ Upcoming', count: counts.upcoming, color: 'bg-blue-100 text-blue-900' },
          { key: 'completed', label: '✅ Completed', count: counts.completed, color: 'bg-green-100 text-green-900' },
          { key: 'cancelled', label: '❌ Cancelled', count: counts.cancelled, color: 'bg-red-100 text-red-900' },
        ].map((tab) => (
          <button
            key={tab.key}
            onClick={() => setActiveTab(tab.key)}
            className={`px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer ${
              activeTab === tab.key
                ? 'bg-[#0B1F3A] text-[#FFC21A] shadow-md shadow-slate-900/10'
                : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'
            }`}
          >
            <span>{tab.label}</span>
            <span
              className={`px-2 py-0.5 rounded-full text-[11px] ${
                activeTab === tab.key ? 'bg-[#FFC21A] text-[#0B1F3A]' : tab.color
              }`}
            >
              {tab.count}
            </span>
          </button>
        ))}
      </div>

      {/* Search & Filters */}
      <div className="bg-white p-4 rounded-2xl border border-gray-200 shadow-xs flex flex-col md:flex-row gap-4 items-center justify-between">
        <div className="relative w-full md:w-80">
          <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search ride #, customer, or vehicle..."
            className="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A] focus:bg-white transition"
          />
        </div>

        <div className="flex flex-wrap items-center gap-3 w-full md:w-auto">
          <select
            value={cityFilter}
            onChange={(e) => setCityFilter(e.target.value)}
            className="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-[#FFC21A]"
          >
            <option value="">All Cities</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Gandhinagar">Gandhinagar</option>
            <option value="Manali">Manali</option>
            <option value="Rajkot">Rajkot</option>
            <option value="Surat">Surat</option>
            <option value="Vadodara">Vadodara</option>
          </select>

          <select
            value={vehicleTypeFilter}
            onChange={(e) => setVehicleTypeFilter(e.target.value)}
            className="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-[#FFC21A]"
          >
            <option value="">All Types</option>
            <option value="car">Cars</option>
            <option value="bike">Bikes</option>
            <option value="activa">Scooters / Activa</option>
          </select>
        </div>
      </div>

      {/* Rides List */}
      <div className="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        {loading ? (
          <div className="p-12 text-center text-gray-500">
            <div className="w-8 h-8 border-4 border-[#FFC21A] border-t-transparent rounded-full animate-spin mx-auto mb-3" />
            Loading trips &amp; rides...
          </div>
        ) : rides.length === 0 ? (
          <div className="p-12 text-center text-gray-500">
            <Compass className="w-12 h-12 text-gray-300 mx-auto mb-2" />
            <p className="font-semibold">No rides found in this category</p>
            <p className="text-xs text-gray-400 mt-1">Try switching tabs or resetting filters</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="bg-gray-50/80 border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                  <th className="py-4 px-6">Ride #</th>
                  <th className="py-4 px-6">Customer</th>
                  <th className="py-4 px-6">Vehicle Reserved</th>
                  <th className="py-4 px-6">Drive Mode</th>
                  <th className="py-4 px-6">Schedule Dates</th>
                  <th className="py-4 px-6">Fare</th>
                  <th className="py-4 px-6">Ride Status</th>
                  <th className="py-4 px-6 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 text-sm">
                {rides.map((r) => (
                  <tr key={r.id} className="hover:bg-amber-50/20 transition">
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      #{r.id}
                      {r.agent_name && (
                        <div className="text-[10px] text-gray-400 font-normal">
                          Agent: {r.agent_name}
                        </div>
                      )}
                    </td>
                    <td className="py-4 px-6">
                      <div className="font-bold text-[#0B1F3A]">{r.customer_name}</div>
                      <div className="text-xs text-gray-500">{r.customer_phone}</div>
                    </td>
                    <td className="py-4 px-6">
                      <div className="font-semibold text-gray-900">{r.vehicle_name}</div>
                      <div className="text-xs text-gray-500 flex items-center gap-1 mt-0.5">
                        <MapPin className="w-3 h-3 text-gray-400" />
                        <span>{r.pickup_city} • {r.pickup_location}</span>
                      </div>
                    </td>
                    <td className="py-4 px-6">
                      {r.with_driver ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-100 text-amber-900">
                          <UserCheck className="w-3 h-3 text-amber-700" />
                          With Driver
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-100 text-blue-900">
                          <Car className="w-3 h-3 text-blue-700" />
                          Self-Drive
                        </span>
                      )}
                    </td>
                    <td className="py-4 px-6">
                      <div className="text-xs text-gray-700">
                        <span className="font-bold text-gray-500">Pick: </span>
                        {formatDateTime(r.pickup_datetime)}
                      </div>
                      <div className="text-xs text-gray-700 mt-0.5">
                        <span className="font-bold text-gray-500">Drop: </span>
                        {formatDateTime(r.dropoff_datetime)}
                      </div>
                    </td>
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      ₹{r.total_fare?.toLocaleString('en-IN')}
                    </td>
                    <td className="py-4 px-6">
                      {r.ride_stage === 'ongoing' ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                          <Clock className="w-3.5 h-3.5 text-amber-600" />
                          Ongoing Trip
                        </span>
                      ) : r.ride_stage === 'upcoming' ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                          <Calendar className="w-3.5 h-3.5 text-blue-600" />
                          Upcoming
                        </span>
                      ) : r.ride_stage === 'completed' ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                          <CheckCircle className="w-3.5 h-3.5 text-green-600" />
                          Completed
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                          <Ban className="w-3.5 h-3.5 text-red-600" />
                          Cancelled
                        </span>
                      )}
                    </td>
                    <td className="py-4 px-6 text-right">
                      {canEdit && r.can_cancel && (
                        <button
                          type="button"
                          onClick={() => {
                            setCancelRideModal(r)
                            setCancelReason('')
                          }}
                          className="px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-lg text-xs font-bold transition border border-red-200 cursor-pointer"
                        >
                          Cancel Ride
                        </button>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* Cancel Ride Modal */}
      {cancelRideModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
            <div className="p-5 bg-red-600 text-white flex items-center justify-between">
              <h3 className="text-lg font-bold flex items-center gap-2">
                <AlertTriangle className="w-5 h-5" />
                Cancel Ride #{cancelRideModal.id}
              </h3>
              <button
                onClick={() => setCancelRideModal(null)}
                className="text-red-200 hover:text-white"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleCancelSubmit} className="p-6 space-y-4">
              <p className="text-sm text-gray-600">
                Are you sure you want to cancel the trip for{' '}
                <strong>{cancelRideModal.customer_name}</strong> ({cancelRideModal.vehicle_name})?
                This will unblock the vehicle and log the reason in the status timeline.
              </p>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                  Cancellation Reason *
                </label>
                <textarea
                  required
                  rows={3}
                  value={cancelReason}
                  onChange={(e) => setCancelReason(e.target.value)}
                  placeholder="e.g. Customer requested cancellation / Vehicle mechanical maintenance / Weather alert"
                  className="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-red-500"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => setCancelRideModal(null)}
                  className="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer"
                >
                  Dismiss
                </button>
                <button
                  type="submit"
                  disabled={cancelling}
                  className="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl transition cursor-pointer disabled:opacity-50"
                >
                  {cancelling ? 'Cancelling...' : 'Confirm Cancellation'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
