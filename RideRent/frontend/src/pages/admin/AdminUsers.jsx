import { useState, useEffect } from 'react'
import { Users, Search, Shield, User, Phone, Mail, Calendar } from 'lucide-react'
import api from '../../api'
import { TableSkeleton } from '../../components/LoadingSkeleton'
import toast from 'react-hot-toast'

export default function AdminUsers() {
  const [users, setUsers] = useState([])
  const [loading, setLoading] = useState(true)
  const [search, setSearch] = useState('')

  useEffect(() => {
    let isMounted = true

    api
      .get('/admin/users')
      .then((res) => {
        if (isMounted && res.data?.data) {
          setUsers(res.data.data)
        }
      })
      .catch(() => toast.error('Failed to load user directory'))
      .finally(() => {
        if (isMounted) setLoading(false)
      })

    return () => {
      isMounted = false
    }
  }, [])

  const filteredUsers = users
    .filter((u) => {
      const q = search.toLowerCase()
      return (
        u.name?.toLowerCase().includes(q) ||
        u.email?.toLowerCase().includes(q) ||
        u.phone?.toLowerCase().includes(q) ||
        u.role?.toLowerCase().includes(q)
      )
    })
    .sort((a, b) => Number(a.id || 0) - Number(b.id || 0))

  return (
    <div className="space-y-6">

      {/* Header */}
      <div>
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A]">Registered Customers</h1>
        <p className="text-xs sm:text-sm text-gray-500 mt-1">
          Directory of registered platform users and administrators
        </p>
      </div>

      {/* Search */}
      <div className="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-xs flex items-center gap-3">
        <Search className="w-5 h-5 text-gray-400 ml-1" />
        <input
          type="text"
          placeholder="Search by name, email, phone, or role..."
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          className="w-full text-sm text-[#0B1F3A] bg-transparent focus:outline-none"
        />
      </div>

      {/* Table */}
      <div className="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        {loading ? (
          <TableSkeleton rows={5} cols={5} />
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left text-sm text-gray-600">
              <thead className="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                <tr>
                  <th className="px-6 py-4">User</th>
                  <th className="px-6 py-4">Contact</th>
                  <th className="px-6 py-4">Role</th>
                  <th className="px-6 py-4">Joined Date</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100">
                {filteredUsers.length > 0 ? (
                  filteredUsers.map((u) => (
                    <tr key={u.id} className="hover:bg-gray-50/60 transition">
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-3">
                          <div className="w-9 h-9 rounded-full bg-[#1E6FE0] text-white flex items-center justify-center font-bold text-xs uppercase">
                            {u.name ? u.name[0] : 'U'}
                          </div>
                          <div>
                            <span className="font-bold text-[#0B1F3A] block">{u.name}</span>
                          </div>
                        </div>
                      </td>

                      <td className="px-6 py-4">
                        <div className="flex items-center gap-1.5 text-xs text-gray-700">
                          <Mail className="w-3.5 h-3.5 text-gray-400" />
                          <span>{u.email}</span>
                        </div>
                        {u.phone && (
                          <div className="flex items-center gap-1.5 text-xs text-gray-500 mt-0.5">
                            <Phone className="w-3.5 h-3.5 text-gray-400" />
                            <span>{u.phone}</span>
                          </div>
                        )}
                      </td>

                      <td className="px-6 py-4">
                        {u.role === 'admin' ? (
                          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <Shield className="w-3.5 h-3.5 text-amber-600" />
                            Admin
                          </span>
                        ) : (
                          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                            <User className="w-3.5 h-3.5 text-gray-400" />
                            Customer
                          </span>
                        )}
                      </td>

                      <td className="px-6 py-4 text-xs text-gray-500">
                        {u.created_at
                          ? new Date(u.created_at).toLocaleDateString('en-IN', {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                          })
                          : '—'}
                      </td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="4" className="px-6 py-8 text-center text-gray-400">
                      No users match your search query.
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
