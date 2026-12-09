import { useState, useEffect } from 'react'
import {
  Users,
  Search,
  FileText,
  ShieldCheck,
  ShieldAlert,
  Ban,
  CheckCircle,
  Eye,
  X,
  Phone,
  Mail,
  MapPin,
  Calendar,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminCustomers() {
  const { hasPermission } = useAuth()
  const [customers, setCustomers] = useState([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('all')
  const [selectedCustomer, setSelectedCustomer] = useState(null)
  const [previewDocUrl, setPreviewDocUrl] = useState(null)
  const [previewDocTitle, setPreviewDocTitle] = useState('')

  const canEdit = hasPermission('customers', 'edit')

  const fetchCustomers = async () => {
     try {
      setLoading(true)
      const res = await api.get('/admin/customers', {
        params: { search, status: statusFilter !== 'all' ? statusFilter : undefined },
      })
      setCustomers(res.data.data || [])
    } catch {
      toast.error('Failed to load customers')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    const timer = setTimeout(() => {
      fetchCustomers()
    }, 250)
    return () => clearTimeout(timer)
  }, [search, statusFilter])

  const handleToggleBlock = async (id, currentBlocked) => {
    if (!canEdit) {
      toast.error('You do not have permission to modify customer status')
      return
    }
    try {
      const res = await api.patch(`/admin/customers/${id}/toggle-block`)
      toast.success(res.data.message)
      setCustomers((prev) =>
        prev.map((c) =>
          c.id === id ? { ...c, is_blocked: !currentBlocked, status: !currentBlocked ? 'blocked' : 'active' } : c
        )
      )
    } catch {
      toast.error('Action failed')
    }
  }

  const handleViewDocument = async (docId, type) => {
    try {
      const res = await api.get(`/admin/documents/${docId}/view`, {
        responseType: 'blob',
      })
      const url = URL.createObjectURL(res.data)
      setPreviewDocUrl(url)
      setPreviewDocTitle(type === 'aadhar' ? 'Aadhar Card Document' : 'Driving Licence Document')
    } catch {
      toast.error('Could not load document preview')
    }
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-black text-[#0B1F3A] flex items-center gap-2.5">
            <Users className="w-7 h-7 text-[#FFC21A]" />
            Customer Data &amp; Verification
          </h1>
          <p className="text-sm text-gray-500 mt-1">
            Registered customer profiles, booking history, and government ID verification records
          </p>
        </div>
        <div className="flex items-center gap-2">
          <span className="px-3 py-1.5 bg-blue-50 text-blue-800 text-xs font-bold rounded-lg border border-blue-200">
            Total Customers: {customers.length}
          </span>
        </div>
      </div>

      {/* Filter and Search Bar */}
      <div className="bg-white p-4 rounded-2xl border border-gray-200 shadow-xs flex flex-col md:flex-row gap-4 items-center justify-between">
        <div className="relative w-full md:w-96">
          <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search by name, phone, email, Aadhar or DL..."
            className="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#FFC21A] focus:bg-white transition"
          />
        </div>

        <div className="flex items-center gap-3 w-full md:w-auto">
          <select
            value={statusFilter}
            onChange={(e) => setStatusFilter(e.target.value)}
            className="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:border-[#FFC21A]"
          >
            <option value="all">All Statuses</option>
            <option value="active">Active Only</option>
            <option value="blocked">Blocked / Suspended</option>
          </select>
        </div>
      </div>

      {/* Table */}
      <div className="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        {loading ? (
          <div className="p-12 text-center text-gray-500">
            <div className="w-8 h-8 border-4 border-[#FFC21A] border-t-transparent rounded-full animate-spin mx-auto mb-3" />
            Loading customer records...
          </div>
        ) : customers.length === 0 ? (
          <div className="p-12 text-center text-gray-500">
            <Users className="w-12 h-12 text-gray-300 mx-auto mb-2" />
            <p className="font-semibold">No customers found</p>
            <p className="text-xs text-gray-400 mt-1">Try adjusting your search query or filters</p>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="bg-gray-50/80 border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                  <th className="py-4 px-6">Customer</th>
                  <th className="py-4 px-6">Contact Details</th>
                  <th className="py-4 px-6">Identity Verification</th>
                  <th className="py-4 px-6">Bookings</th>
                  <th className="py-4 px-6">Status</th>
                  <th className="py-4 px-6 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 text-sm">
                {customers.map((c) => (
                  <tr key={c.id} className="hover:bg-amber-50/20 transition">
                    <td className="py-4 px-6">
                      <div className="font-bold text-[#0B1F3A]">{c.name}</div>
                      <div className="text-xs text-gray-400">ID #{c.id}</div>
                    </td>
                    <td className="py-4 px-6">
                      <div className="flex items-center gap-1.5 text-gray-700 text-xs">
                        <Mail className="w-3.5 h-3.5 text-gray-400" />
                        <span>{c.email}</span>
                      </div>
                      {c.phone && (
                        <div className="flex items-center gap-1.5 text-gray-500 text-xs mt-1">
                          <Phone className="w-3.5 h-3.5 text-gray-400" />
                          <span>{c.phone}</span>
                        </div>
                      )}
                    </td>
                    <td className="py-4 px-6">
                      <div className="space-y-1">
                        <div className="text-xs">
                          <span className="font-bold text-gray-700">Aadhar: </span>
                          <span className="font-mono text-gray-600">
                            {c.aadhar_number || <span className="text-gray-400 italic">Not on file</span>}
                          </span>
                        </div>
                        <div className="text-xs">
                          <span className="font-bold text-gray-700">Licence: </span>
                          <span className="font-mono text-gray-600">
                            {c.driving_licence_no || <span className="text-gray-400 italic">Not on file</span>}
                          </span>
                        </div>
                        {c.documents?.length > 0 && (
                          <div className="flex items-center gap-1.5 pt-1">
                            <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800">
                              <ShieldCheck className="w-3 h-3 text-green-600" />
                              {c.documents.length} Docs Attached
                            </span>
                          </div>
                        )}
                      </div>
                    </td>
                    <td className="py-4 px-6">
                      <span className="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-100 text-blue-900">
                        {c.bookings_count} Bookings
                      </span>
                    </td>
                    <td className="py-4 px-6">
                      {c.is_blocked ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                          <Ban className="w-3.5 h-3.5" />
                          Suspended
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                          <CheckCircle className="w-3.5 h-3.5" />
                          Active
                        </span>
                      )}
                    </td>
                    <td className="py-4 px-6 text-right">
                      <div className="flex items-center justify-end gap-2">
                        <button
                          type="button"
                          onClick={() => setSelectedCustomer(c)}
                          className="px-3 py-1.5 bg-gray-100 hover:bg-[#FFC21A] text-[#0B1F3A] rounded-lg text-xs font-bold transition flex items-center gap-1 cursor-pointer"
                        >
                          <Eye className="w-3.5 h-3.5" />
                          <span>Details</span>
                        </button>
                        {canEdit && (
                          <button
                            type="button"
                            onClick={() => handleToggleBlock(c.id, c.is_blocked)}
                            className={`px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer ${c.is_blocked
                              ? 'bg-green-600 hover:bg-green-700 text-white'
                              : 'bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200'
                              }`}
                          >
                            {c.is_blocked ? 'Activate' : 'Suspend'}
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* Customer Details & Documents Modal */}
      {selectedCustomer && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-gray-200 overflow-hidden flex flex-col max-h-[90vh]">
            <div className="p-6 bg-[#0B1F3A] text-white flex items-center justify-between">
              <div>
                <h3 className="text-xl font-bold">{selectedCustomer.name}</h3>
                <p className="text-xs text-amber-300">Customer ID #{selectedCustomer.id} • Registered Profile</p>
              </div>
              <button
                onClick={() => setSelectedCustomer(null)}
                className="text-gray-400 hover:text-white p-1 rounded-lg"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="p-6 overflow-y-auto space-y-6">
              {/* Profile Details */}
              <div className="grid grid-cols-2 gap-4 text-sm bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div>
                  <span className="text-xs text-gray-500 font-bold block">Email:</span>
                  <span className="font-semibold text-gray-800">{selectedCustomer.email}</span>
                </div>
                <div>
                  <span className="text-xs text-gray-500 font-bold block">Phone:</span>
                  <span className="font-semibold text-gray-800">{selectedCustomer.phone || 'N/A'}</span>
                </div>
                <div>
                  <span className="text-xs text-gray-500 font-bold block">Aadhar Card Number:</span>
                  <span className="font-mono font-bold text-gray-900">{selectedCustomer.aadhar_number || 'Not provided'}</span>
                </div>
                <div>
                  <span className="text-xs text-gray-500 font-bold block">Driving Licence Number:</span>
                  <span className="font-mono font-bold text-gray-900">{selectedCustomer.driving_licence_no || 'Not provided'}</span>
                </div>
              </div>

              {/* Uploaded Documents List */}
              <div>
                <h4 className="font-bold text-[#0B1F3A] mb-3 flex items-center gap-2">
                  <FileText className="w-4 h-4 text-[#FFC21A]" />
                  Uploaded Verification Documents
                </h4>
                {selectedCustomer.documents?.length === 0 ? (
                  <p className="text-xs text-gray-500 italic p-3 bg-gray-50 rounded-lg">
                    No physical document scans uploaded yet.
                  </p>
                ) : (
                  <div className="space-y-2">
                    {selectedCustomer.documents?.map((doc) => (
                      <div
                        key={doc.id}
                        className="flex items-center justify-between p-3.5 bg-gray-50 border border-gray-200 rounded-xl"
                      >
                        <div className="flex items-center gap-3">
                          <div className="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">
                            {doc.document_type === 'aadhar' ? 'UID' : 'DL'}
                          </div>
                          <div>
                            <p className="text-sm font-bold text-gray-800 capitalize">
                              {doc.document_type?.replace('_', ' ')}: {doc.document_number}
                            </p>
                            <p className="text-xs text-gray-400">{doc.original_name || 'Document Scan'}</p>
                          </div>
                        </div>
                        <button
                          type="button"
                          onClick={() => handleViewDocument(doc.id, doc.document_type)}
                          className="px-3 py-1.5 bg-[#0B1F3A] hover:bg-[#1E3B68] text-[#FFC21A] text-xs font-bold rounded-lg transition flex items-center gap-1.5 cursor-pointer"
                        >
                          <Eye className="w-3.5 h-3.5" />
                          <span>View Scan</span>
                        </button>
                      </div>
                    ))}
                  </div>
                )}
              </div>
            </div>

            <div className="p-4 bg-gray-50 border-t border-gray-200 flex justify-end">
              <button
                type="button"
                onClick={() => setSelectedCustomer(null)}
                className="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold text-xs rounded-xl transition cursor-pointer"
              >
                Close
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Document Scan Preview Modal */}
      {previewDocUrl && (
        <div className="fixed inset-0 z-60 bg-black/80 flex items-center justify-center p-4">
          <div className="bg-white w-full max-w-3xl rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
            <div className="p-4 bg-[#0B1F3A] text-white flex items-center justify-between">
              <h4 className="font-bold text-sm text-[#FFC21A]">{previewDocTitle}</h4>
              <button
                onClick={() => {
                  URL.revokeObjectURL(previewDocUrl)
                  setPreviewDocUrl(null)
                }}
                className="text-gray-400 hover:text-white"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-4 flex-1 overflow-auto flex items-center justify-center bg-gray-100">
              <iframe
                src={previewDocUrl}
                title="Document Scan Preview"
                className="w-full h-[600px] border-none rounded-lg"
              />
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
