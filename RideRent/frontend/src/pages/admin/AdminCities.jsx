import { useState, useEffect } from 'react'
import {
  MapPin,
  Plus,
  Edit2,
  Trash2,
  CheckCircle,
  XCircle,
  X,
  Building,
  Car,
  Users,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminCities() {
  const { isSuperAdmin } = useAuth()
  const [cities, setCities] = useState([])
  const [loading, setLoading] = useState(true)

  // Add / Edit modal state
  const [modalOpen, setModalOpen] = useState(false)
  const [editingCity, setEditingCity] = useState(null)
  const [formData, setFormData] = useState({
    name: '',
    state: 'Gujarat',
    status: 'active',
  })
  const [submitting, setSubmitting] = useState(false)

  const fetchCities = async () => {
    try {
      setLoading(true)
      const res = await api.get('/admin/cities')
      setCities(res.data.data || [])
    } catch {
      toast.error('Failed to load cities')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchCities()
  }, [])

  const handleOpenAdd = () => {
    setEditingCity(null)
    setFormData({ name: '', state: 'Gujarat', status: 'active' })
    setModalOpen(true)
  }

  const handleOpenEdit = (city) => {
    setEditingCity(city)
    setFormData({
      name: city.name,
      state: city.state,
      status: city.status,
    })
    setModalOpen(true)
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setSubmitting(true)

    try {
      if (editingCity) {
        await api.put(`/admin/cities/${editingCity.id}`, formData)
        toast.success(`City '${formData.name}' updated successfully`)
      } else {
        await api.post('/admin/cities', formData)
        toast.success(`City '${formData.name}' added to network`)
      }
      setModalOpen(false)
      fetchCities()
    } catch (err) {
      toast.error(err.response?.data?.message || 'Error saving city')
    } finally {
      setSubmitting(false)
    }
  }

  const handleToggleStatus = async (id) => {
    try {
      const res = await api.patch(`/admin/cities/${id}/toggle-status`)
      toast.success(res.data.message)
      fetchCities()
    } catch {
      toast.error('Failed to toggle status')
    }
  }

  const handleDelete = async (id, name) => {
    if (!window.confirm(`Are you sure you want to remove '${name}' from service cities?`)) return
    try {
      await api.delete(`/admin/cities/${id}`)
      toast.success(`City '${name}' removed`)
      fetchCities()
    } catch {
      toast.error('Failed to delete city')
    }
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-black text-[#0B1F3A] flex items-center gap-2.5">
            <MapPin className="w-7 h-7 text-[#FFC21A]" />
            Cities &amp; Regional Hubs
          </h1>
          <p className="text-sm text-gray-500 mt-1">
            Manage RideRent active service cities, branch availability, and operational territory
          </p>
        </div>
        {isSuperAdmin && (
          <button
            onClick={handleOpenAdd}
            className="px-4 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer self-start"
          >
            <Plus className="w-4 h-4" />
            <span>Add New City Hub</span>
          </button>
        )}
      </div>

      {/* Cities Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        {loading ? (
          <div className="col-span-full p-12 text-center text-gray-500">
            <div className="w-8 h-8 border-4 border-[#FFC21A] border-t-transparent rounded-full animate-spin mx-auto mb-3" />
            Loading cities...
          </div>
        ) : cities.length === 0 ? (
          <div className="col-span-full p-12 text-center text-gray-500 bg-white rounded-2xl border border-gray-200">
            <MapPin className="w-12 h-12 text-gray-300 mx-auto mb-2" />
            <p className="font-semibold">No operational cities found</p>
          </div>
        ) : (
          cities.map((c) => (
            <div
              key={c.id}
              className="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs hover:shadow-md transition flex flex-col justify-between"
            >
              <div>
                <div className="flex items-start justify-between">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                      <Building className="w-5 h-5" />
                    </div>
                    <div>
                      <h3 className="font-bold text-lg text-[#0B1F3A]">{c.name}</h3>
                      <p className="text-xs text-gray-500">{c.state}</p>
                    </div>
                  </div>
                  <span
                    className={`inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold ${
                      c.status === 'active'
                        ? 'bg-green-100 text-green-800'
                        : 'bg-gray-100 text-gray-600'
                    }`}
                  >
                    {c.status === 'active' ? <CheckCircle className="w-3 h-3 text-green-600" /> : <XCircle className="w-3 h-3" />}
                    <span className="capitalize">{c.status}</span>
                  </span>
                </div>

                <div className="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-gray-100 text-xs">
                  <div className="bg-gray-50 p-3 rounded-xl">
                    <div className="flex items-center gap-1.5 text-gray-500 mb-1">
                      <Car className="w-3.5 h-3.5 text-blue-600" />
                      <span>Fleet Assigned</span>
                    </div>
                    <span className="text-base font-black text-gray-900">{c.vehicle_count}</span>
                  </div>
                  <div className="bg-gray-50 p-3 rounded-xl">
                    <div className="flex items-center gap-1.5 text-gray-500 mb-1">
                      <Users className="w-3.5 h-3.5 text-amber-600" />
                      <span>Local Agents</span>
                    </div>
                    <span className="text-base font-black text-gray-900">{c.agent_count}</span>
                  </div>
                </div>
              </div>

              {isSuperAdmin && (
                <div className="flex items-center justify-end gap-2 mt-5 pt-4 border-t border-gray-100">
                  <button
                    onClick={() => handleToggleStatus(c.id)}
                    className="px-2.5 py-1 text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-lg transition"
                  >
                    {c.status === 'active' ? 'Deactivate' : 'Activate'}
                  </button>
                  <button
                    onClick={() => handleOpenEdit(c)}
                    className="p-1.5 text-gray-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition"
                    title="Edit City"
                  >
                    <Edit2 className="w-4 h-4" />
                  </button>
                  <button
                    onClick={() => handleDelete(c.id, c.name)}
                    className="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                    title="Delete City"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>
              )}
            </div>
          ))
        )}
      </div>

      {/* Add / Edit Modal */}
      {modalOpen && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
            <div className="p-5 bg-[#0B1F3A] text-white flex items-center justify-between">
              <h3 className="text-lg font-bold">
                {editingCity ? `Edit Hub: ${editingCity.name}` : 'Register New Service City Hub'}
              </h3>
              <button onClick={() => setModalOpen(false)} className="text-gray-400 hover:text-white">
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                  City Name *
                </label>
                <input
                  type="text"
                  required
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  placeholder="e.g. Ahmedabad, Surat, Manali"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                  State / Region *
                </label>
                <input
                  type="text"
                  required
                  value={formData.state}
                  onChange={(e) => setFormData({ ...formData, state: e.target.value })}
                  placeholder="e.g. Gujarat, Himachal Pradesh"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                  Operational Status
                </label>
                <select
                  value={formData.status}
                  onChange={(e) => setFormData({ ...formData, status: e.target.value })}
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                >
                  <option value="active">Active (Available for bookings)</option>
                  <option value="inactive">Inactive (Temporarily suspended)</option>
                </select>
              </div>

              <div className="flex items-center justify-end gap-3 pt-3">
                <button
                  type="button"
                  onClick={() => setModalOpen(false)}
                  className="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={submitting}
                  className="px-5 py-2 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs rounded-xl transition cursor-pointer disabled:opacity-50"
                >
                  {submitting ? 'Saving...' : editingCity ? 'Update City Hub' : 'Register City Hub'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
