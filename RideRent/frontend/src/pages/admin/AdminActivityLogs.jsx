import React, { useState, useEffect } from 'react'
import {
  History,
  Search,
  Filter,
  User,
  Calendar,
  ShieldCheck,
  CheckCircle2,
  XCircle,
  Clock,
  Layers,
  FileText,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminActivityLogs() {
  const { user, isSuperAdmin } = useAuth()
  const [logs, setLogs] = useState([])
  const [loading, setLoading] = useState(true)
  const [moduleFilter, setModuleFilter] = useState('all')
  const [searchQuery, setSearchQuery] = useState('')

  const fetchLogs = async () => {
    setLoading(true)
    try {
      const res = await api.get('/admin/activity-logs', {
        params: {
          module: moduleFilter !== 'all' ? moduleFilter : undefined,
          search: searchQuery.trim() || undefined,
        },
      })
      if (res.data?.data) {
        setLogs(res.data.data)
      }
    } catch (err) {
      console.error('Failed to load activity logs', err)
      toast.error('Failed to load audit logs')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchLogs()
  }, [moduleFilter])

  const handleSearchSubmit = (e) => {
    e.preventDefault()
    fetchLogs()
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div>
        <span className="text-[11px] font-black uppercase tracking-wider text-[#FF5E00] block mb-1">
          AUDIT TRAIL &amp; COMPLIANCE
        </span>
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
          System Activity Logs
        </h1>
        <p className="text-xs text-gray-500 mt-1">
          Immutable audit record of all operational actions: who created, accepted, rejected, or updated bookings, agents, and commissions.
        </p>
      </div>

      {/* Filter and Search Bar */}
      <div className="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        {/* Module Filter */}
        <div className="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
          {[
            { id: 'all', label: 'All Activities' },
            { id: 'bookings', label: 'Bookings' },
            { id: 'agents', label: 'Agents & Sub-Agents' },
            { id: 'commission', label: 'Commission' },
            { id: 'system', label: 'System' },
          ].map((m) => (
            <button
              key={m.id}
              onClick={() => setModuleFilter(m.id)}
              className={`px-4 py-2 rounded-xl text-xs font-black transition cursor-pointer shrink-0 ${
                moduleFilter === m.id
                  ? 'bg-[#0B1F3A] text-[#FFC21A] shadow-xs'
                  : 'text-gray-600 hover:bg-gray-100'
              }`}
            >
              {m.label}
            </button>
          ))}
        </div>

        {/* Search */}
        <form onSubmit={handleSearchSubmit} className="relative w-full sm:w-80 flex items-center gap-2">
          <div className="relative flex-1">
            <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search user, action, description..."
              className="w-full pl-10 pr-4 py-2 bg-[#F8FAFC] border border-gray-200 rounded-xl text-xs font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]"
            />
          </div>
          <button
            type="submit"
            className="px-4 py-2 bg-[#0B1F3A] text-[#FFC21A] rounded-xl text-xs font-bold hover:bg-[#142B4E] cursor-pointer"
          >
            Search
          </button>
        </form>
      </div>

      {/* Activity Logs Timeline / Table */}
      <div className="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div className="divide-y divide-gray-100">
          {loading ? (
            <div className="py-12 text-center text-gray-400 text-xs">
              Loading audit logs...
            </div>
          ) : logs.length === 0 ? (
            <div className="py-12 text-center text-gray-400 text-xs">
              No activity log entries found.
            </div>
          ) : (
            logs.map((log) => {
              const isBooking = log.module === 'bookings'
              const isAgentAction = log.module === 'agents'
              const isComm = log.module === 'commission'

              return (
                <div key={log.id} className="p-5 flex items-start gap-4 hover:bg-gray-50/70 transition">
                  <div className="w-10 h-10 rounded-2xl bg-amber-50 text-[#FFC21A] flex items-center justify-center font-black shrink-0 mt-0.5">
                    {isBooking ? (
                      <Layers className="w-5 h-5 text-amber-500" />
                    ) : isAgentAction ? (
                      <User className="w-5 h-5 text-blue-600" />
                    ) : isComm ? (
                      <ShieldCheck className="w-5 h-5 text-emerald-600" />
                    ) : (
                      <Clock className="w-5 h-5 text-purple-600" />
                    )}
                  </div>

                  <div className="flex-1">
                    <div className="flex items-center justify-between gap-4">
                      <div className="flex items-center gap-2">
                        <span className="font-bold text-[#0B1F3A] text-sm">{log.user_name}</span>
                        <span className="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                          {log.user_role}
                        </span>
                        <span className="text-[11px] font-bold text-[#FF5E00] uppercase tracking-wider">
                          • {log.action.replace('_', ' ')}
                        </span>
                      </div>
                      <span className="text-[11px] font-semibold text-gray-400 shrink-0">
                        {log.created_at ? new Date(log.created_at).toLocaleString('en-IN') : ''}
                      </span>
                    </div>

                    <p className="text-xs text-gray-600 mt-1 leading-relaxed">
                      {log.description}
                    </p>

                    {log.ip_address && (
                      <div className="mt-2 text-[10px] text-gray-400 flex items-center gap-3">
                        <span>IP: {log.ip_address}</span>
                        {log.entity_id && (
                          <span>Ref ID: #{log.entity_id}</span>
                        )}
                      </div>
                    )}
                  </div>
                </div>
              )
            })
          )}
        </div>
      </div>
    </div>
  )
}
