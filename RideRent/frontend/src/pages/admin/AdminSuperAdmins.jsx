import { useState, useEffect } from 'react'
import {
  Shield,
  Plus,
  Trash2,
  Mail,
  Phone,
  Calendar,
  X,
  Lock,
  UserCheck,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminSuperAdmins() {
  const { user: currentUser } = useAuth()
  const [admins, setAdmins] = useState([])
  const [loading, setLoading] = useState(true)

  // Modal
  const [modalOpen, setModalOpen] = useState(false)
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    phone: '',
  })
  const [submitting, setSubmitting] = useState(false)

  const fetchAdmins = async () => {
    try {
      setLoading(true)
      const res = await api.get('/admin/super-admins')
      setAdmins(res.data.data || [])
    } catch {
      toast.error('Failed to load super administrators')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchAdmins()
  }, [])

  const handleSubmit = async (e) => {
    e.preventDefault()
    setSubmitting(true)

    try {
      await api.post('/admin/super-admins', formData)
      toast.success(`Super Admin '${formData.name}' created successfully`)
      setModalOpen(false)
      setFormData({ name: '', email: '', password: '', phone: '' })
      fetchAdmins()
    } catch (err) {
      toast.error(err.response?.data?.message || 'Error creating super admin')
    } finally {
      setSubmitting(false)
    }
  }

  const handleDelete = async (id, name) => {
    if (id === currentUser?.id) {
      toast.error('You cannot delete your own active Super Admin account')
      return
    }
    if (!window.confirm(`Are you sure you want to revoke Super Admin privileges for '${name}'?`)) {
      return
    }

    try {
      await api.delete(`/admin/super-admins/${id}`)
      toast.success(`Super Admin '${name}' removed`)
      fetchAdmins()
    } catch (err) {
      toast.error(err.response?.data?.message || 'Failed to remove admin')
    }
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-black text-[#0B1F3A] flex items-center gap-2.5">
            <Shield className="w-7 h-7 text-[#FFC21A]" />
            Super Administrators Management
          </h1>
          <p className="text-sm text-gray-500 mt-1">
            Manage executive master accounts with unrestricted system-wide authority across all branches and modules
          </p>
        </div>
        <button
          onClick={() => {
            setFormData({ name: '', email: '', password: '', phone: '' })
            setModalOpen(true)
          }}
          className="px-4 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer self-start"
        >
          <Plus className="w-4 h-4" />
          <span>Add Super Admin</span>
        </button>
      </div>

      {/* Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        {loading ? (
          <div className="col-span-full p-12 text-center text-gray-500">
            <div className="w-8 h-8 border-4 border-[#FFC21A] border-t-transparent rounded-full animate-spin mx-auto mb-3" />
            Loading Super Admins...
          </div>
        ) : admins.length === 0 ? (
          <div className="col-span-full p-12 text-center text-gray-500 bg-white rounded-2xl border border-gray-200">
            <Shield className="w-12 h-12 text-gray-300 mx-auto mb-2" />
            <p className="font-semibold">No Super Administrators found</p>
          </div>
        ) : (
          admins.map((adm) => {
            const isMe = adm.id === currentUser?.id
            return (
              <div
                key={adm.id}
                className={`bg-white rounded-2xl p-6 border shadow-xs transition flex flex-col justify-between ${
                  isMe ? 'border-amber-400 ring-2 ring-amber-400/20' : 'border-gray-200 hover:shadow-md'
                }`}
              >
                <div>
                  <div className="flex items-start justify-between">
                    <div className="flex items-center gap-3">
                      <div className="w-12 h-12 rounded-2xl bg-[#0B1F3A] text-[#FFC21A] flex items-center justify-center font-bold shadow-md">
                        <Shield className="w-6 h-6" />
                      </div>
                      <div>
                        <div className="flex items-center gap-2">
                          <h3 className="font-bold text-base text-[#0B1F3A]">{adm.name}</h3>
                          {isMe && (
                            <span className="px-2 py-0.5 bg-amber-100 text-amber-900 text-[10px] font-black rounded-md">
                              YOU
                            </span>
                          )}
                        </div>
                        <span className="text-xs text-amber-600 font-bold uppercase tracking-wider">
                          Super Administrator
                        </span>
                      </div>
                    </div>
                  </div>

                  <div className="mt-5 space-y-2 text-xs text-gray-600 pt-4 border-t border-gray-100">
                    <div className="flex items-center gap-2">
                      <Mail className="w-3.5 h-3.5 text-gray-400" />
                      <span>{adm.email}</span>
                    </div>
                    {adm.phone && (
                      <div className="flex items-center gap-2">
                        <Phone className="w-3.5 h-3.5 text-gray-400" />
                        <span>{adm.phone}</span>
                      </div>
                    )}
                    <div className="flex items-center gap-2 text-gray-400">
                      <Calendar className="w-3.5 h-3.5" />
                      <span>Registered {new Date(adm.created_at).toLocaleDateString()}</span>
                    </div>
                  </div>
                </div>

                <div className="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
                  <span className="inline-flex items-center gap-1 text-[11px] font-bold text-green-700 bg-green-50 px-2 py-1 rounded-md">
                    <UserCheck className="w-3 h-3" />
                    Full Unrestricted Access
                  </span>
                  {!isMe && (
                    <button
                      onClick={() => handleDelete(adm.id, adm.name)}
                      className="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition cursor-pointer"
                      title="Remove Super Admin"
                    >
                      <Trash2 className="w-4 h-4" />
                    </button>
                  )}
                </div>
              </div>
            )
          })
        )}
      </div>

      {/* Add Modal */}
      {modalOpen && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
            <div className="p-5 bg-[#0B1F3A] text-white flex items-center justify-between">
              <h3 className="text-lg font-bold">Register New Super Administrator</h3>
              <button onClick={() => setModalOpen(false)} className="text-gray-400 hover:text-white">
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                  Full Name *
                </label>
                <input
                  type="text"
                  required
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  placeholder="e.g. Vikram Mehta"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                  Email Address *
                </label>
                <input
                  type="email"
                  required
                  value={formData.email}
                  onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                  placeholder="e.g. admin2@riderent.com"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                  Initial Password *
                </label>
                <input
                  type="password"
                  required
                  value={formData.password}
                  onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                  placeholder="Minimum 6 characters"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                  Phone (Optional)
                </label>
                <input
                  type="text"
                  value={formData.phone}
                  onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                  placeholder="e.g. +91 98765 43210"
                  className="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A]"
                />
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
                  {submitting ? 'Registering...' : 'Register Super Admin'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
