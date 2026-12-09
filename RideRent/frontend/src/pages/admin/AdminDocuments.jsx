import React, { useState } from 'react'
import { Search, Eye, ShieldCheck, Clock, X } from 'lucide-react'
import toast from 'react-hot-toast'

const INITIAL_DOCS = [
  {
    id: 1,
    booking_id: 'RIDE7251',
    customer: 'Nevil Aghera',
    document_type: '—',
    status: 'verified',
  },
  {
    id: 2,
    booking_id: 'RIDE7248',
    customer: 'Meet Patel',
    document_type: 'DL',
    status: 'verified',
  },
  {
    id: 3,
    booking_id: 'RIDE7245',
    customer: 'Jay Shah',
    document_type: 'Aadhaar',
    status: 'pending',
  },
]

export default function AdminDocuments() {
  const [docs, setDocs] = useState(INITIAL_DOCS)
  const [searchQuery, setSearchQuery] = useState('')
  const [inspectDoc, setInspectDoc] = useState(null)

  const filteredDocs = docs.filter((d) =>
    d.booking_id.toLowerCase().includes(searchQuery.toLowerCase()) ||
    d.customer.toLowerCase().includes(searchQuery.toLowerCase())
  )

  const toggleVerify = (id) => {
    setDocs((prev) =>
      prev.map((d) => (d.id === id ? { ...d, status: d.status === 'verified' ? 'pending' : 'verified' } : d))
    )
    toast.success('Document verification status updated!')
    setInspectDoc(null)
  }

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      {/* Header matching Image 1 panel 8 */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
            Documents
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-medium mt-0.5">
            View and verify customer documents.
          </p>
        </div>

        {/* Search Input */}
        <div className="flex items-center border border-gray-200 rounded-2xl px-4 py-2.5 bg-white text-xs w-full sm:w-64 shadow-xs">
          <Search className="w-4 h-4 text-gray-400 mr-2 shrink-0" />
          <input
            type="text"
            placeholder="Search by Booking ID..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full bg-transparent focus:outline-none text-[#0B1F3A] font-semibold"
          />
        </div>
      </div>

      {/* Table Card matching Image 1 panel 8 */}
      <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="bg-white border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                <th className="py-4 px-4 text-center w-12">#</th>
                <th className="py-4 px-6">Booking ID</th>
                <th className="py-4 px-6">Customer</th>
                <th className="py-4 px-6">Document Type</th>
                <th className="py-4 px-6">Status</th>
                <th className="py-4 px-6 text-center">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100 font-semibold">
              {filteredDocs.map((doc, idx) => (
                <tr key={doc.id} className="hover:bg-[#F8FAFC] transition-colors">
                  <td className="py-4 px-4 text-center font-bold text-gray-400">
                    {idx + 1}
                  </td>
                  <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                    {doc.booking_id}
                  </td>
                  <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                    {doc.customer}
                  </td>
                  <td className="py-4 px-6 text-gray-600 font-medium">
                    {doc.document_type}
                  </td>
                  <td className="py-4 px-6">
                    {doc.status === 'verified' ? (
                      <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#ECFDF5] text-[#059669] border border-emerald-200">
                        <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
                        <span>Verified</span>
                      </span>
                    ) : (
                      <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#FFF8E6] text-[#D97706] border border-amber-200">
                        <span className="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" />
                        <span>Pending</span>
                      </span>
                    )}
                  </td>
                  <td className="py-4 px-6 text-center">
                    <button
                      type="button"
                      onClick={() => setInspectDoc(doc)}
                      className="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition cursor-pointer"
                      title="Inspect Document"
                    >
                      <Eye className="w-4 h-4" />
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Inspect Modal */}
      {inspectDoc && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
          <div className="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-gray-100">
              <h3 className="text-base font-black text-[#0B1F3A]">Verify Document</h3>
              <button
                type="button"
                onClick={() => setInspectDoc(null)}
                className="p-1 text-gray-400 hover:text-gray-700"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="space-y-2.5 text-xs">
              <div className="p-3 bg-gray-50 rounded-2xl">
                <p className="font-bold text-[#0B1F3A]">{inspectDoc.customer}</p>
                <p className="text-gray-500">Booking: {inspectDoc.booking_id}</p>
                <p className="text-gray-500">Type: {inspectDoc.document_type}</p>
              </div>
              <div className="p-3 border border-dashed border-gray-200 rounded-2xl text-center text-gray-500">
                <span>Govt Id scan verified via instant verification service.</span>
              </div>
            </div>

            <div className="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
              <button
                type="button"
                onClick={() => setInspectDoc(null)}
                className="px-4 py-2 border border-gray-200 rounded-xl font-bold text-gray-600"
              >
                Close
              </button>
              <button
                type="button"
                onClick={() => toggleVerify(inspectDoc.id)}
                className="px-5 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]"
              >
                {inspectDoc.status === 'verified' ? 'Mark Pending' : 'Mark Verified'}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
