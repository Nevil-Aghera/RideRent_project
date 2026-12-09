import { useState, useEffect } from 'react'
import { MessageSquare, Mail, Phone, Calendar, Search } from 'lucide-react'
import api from '../../api'
import { TableSkeleton } from '../../components/LoadingSkeleton'
import toast from 'react-hot-toast'

export default function AdminMessages() {
  const [messages, setMessages] = useState([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')

  useEffect(() => {
    let isMounted = true

    api
      .get('/admin/messages')
      .then((res) => {
        if (isMounted && res.data?.data) {
          const sorted = [...res.data.data].sort((a, b) => Number(a.id) - Number(b.id))
          setMessages(sorted)
        }
      })
      .catch(() => toast.error('Failed to load inquiries'))
      .finally(() => {
        if (isMounted) setLoading(false)
      })

    return () => {
      isMounted = false
    }
  }, [])

  const filteredMessages = messages.filter((m) => {
    const q = search.toLowerCase()
    return (
      m.name?.toLowerCase().includes(q) ||
      m.email?.toLowerCase().includes(q) ||
      m.phone?.toLowerCase().includes(q) ||
      m.message?.toLowerCase().includes(q)
    )
  })

  return (
    <div className="space-y-6">

      {/* Header */}
      <div>
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A]">Contact Inquiries</h1>
        <p className="text-xs sm:text-sm text-gray-500 mt-1">
          Review customer inquiries, rental requests, and feedback submitted via the public contact form
        </p>
      </div>

      {/* Search */}
      <div className="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-3">
        <Search className="w-5 h-5 text-gray-400 ml-1" />
        <input
          type="text"
          placeholder="Search inquiries by sender, email, or keywords..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="w-full text-sm text-[#0B1F3A] bg-transparent focus:outline-none"
        />
      </div>

      {/* Messages List / Table */}
      <div className="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        {loading ? (
          <TableSkeleton rows={4} cols={4} />
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left text-sm text-gray-600">
              <thead className="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                <tr>
                  <th className="px-6 py-4">Sender</th>
                  <th className="px-6 py-4">Contact Info</th>
                  <th className="px-6 py-4">Message</th>
                  <th className="px-6 py-4">Date</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100">
                {filteredMessages.length > 0 ? (
                  filteredMessages.map((m, idx) => (
                    <tr key={m.id} className="hover:bg-gray-50/60 transition">
                      <td className="px-6 py-4">
                        <span className="font-bold text-[#0B1F3A] block">{m.name}</span>
                        <span className="text-xs text-gray-400 font-semibold">#{idx + 1}</span>
                      </td>

                      <td className="px-6 py-4">
                        <div className="flex items-center gap-1.5 text-xs text-gray-700">
                          <Mail className="w-3.5 h-3.5 text-gray-400" />
                          <span>{m.email}</span>
                        </div>
                        {m.phone && (
                          <div className="flex items-center gap-1.5 text-xs text-gray-500 mt-0.5">
                            <Phone className="w-3.5 h-3.5 text-gray-400" />
                            <span>{m.phone}</span>
                          </div>
                        )}
                      </td>

                      <td className="px-6 py-4 max-w-md">
                        <p className="text-xs text-gray-700 leading-relaxed whitespace-pre-line line-clamp-3">
                          {m.message}
                        </p>
                      </td>

                      <td className="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                        {m.created_at
                          ? new Date(m.created_at).toLocaleString('en-IN', {
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                          })
                          : '—'}
                      </td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="4" className="px-6 py-8 text-center text-gray-400">
                      No contact messages recorded.
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        )}
      </div>

    </div>
  )
}
