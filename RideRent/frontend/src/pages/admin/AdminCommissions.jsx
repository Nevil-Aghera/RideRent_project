import React, { useState, useEffect, useMemo } from 'react'
import {
  DollarSign,
  TrendingUp,
  Clock,
  CheckCircle2,
  XCircle,
  Filter,
  Search,
  Calendar,
  AlertCircle,
  CreditCard,
  UserCheck,
  ChevronRight,
  FileSpreadsheet,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminCommissions() {
  const { user, isSuperAdmin, isAgent, isSubAgent } = useAuth()
  const [commissions, setCommissions] = useState([])
  const [summary, setSummary] = useState({ total_earned: 0, payable: 0, paid: 0, pending: 0 })
  const [loading, setLoading] = useState(true)
  const [statusFilter, setStatusFilter] = useState('all')
  const [searchQuery, setSearchQuery] = useState('')

  // Mark Paid Modal
  const [showPayModal, setShowPayModal] = useState(false)
  const [selectedBooking, setSelectedBooking] = useState(null)
  const [paymentDate, setPaymentDate] = useState(() => new Date().toISOString().split('T')[0])
  const [paymentNotes, setPaymentNotes] = useState('')
  const [processing, setProcessing] = useState(false)

  const fetchCommissions = async () => {
    setLoading(true)
    try {
      const res = await api.get('/admin/commissions', {
        params: {
          status: statusFilter !== 'all' ? statusFilter : undefined,
        },
      })
      if (res.data?.data) {
        setCommissions(res.data.data)
        if (res.data.summary) {
          setSummary(res.data.summary)
        }
      }
    } catch (err) {
      console.error('Failed to load commissions', err)
      toast.error('Failed to load commission data')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchCommissions()
  }, [statusFilter])

  const handleMarkPaidSubmit = async (e) => {
    e.preventDefault()
    if (!selectedBooking) return

    setProcessing(true)
    try {
      await api.patch(`/admin/commissions/${selectedBooking.id}/pay`, {
        payment_date: paymentDate,
        notes: paymentNotes,
      })
      toast.success(`Commission for Booking #${selectedBooking.id} marked as PAID.`)
      setShowPayModal(false)
      setSelectedBooking(null)
      setPaymentNotes('')
      fetchCommissions()
    } catch (err) {
      console.error('Pay error:', err)
      toast.error(err.response?.data?.message || 'Failed to update commission')
    } finally {
      setProcessing(false)
    }
  }

  // Filtered commissions
  const filteredList = useMemo(() => {
    return commissions.filter((c) => {
      if (searchQuery.trim()) {
        const q = searchQuery.toLowerCase()
        const matchId = String(c.booking_id || '').toLowerCase().includes(q)
        const matchCust = String(c.customer_name || '').toLowerCase().includes(q)
        const matchAgent = String(c.agent_name || '').toLowerCase().includes(q)
        const matchSub = String(c.sub_agent_name || '').toLowerCase().includes(q)
        const matchVeh = String(c.vehicle_name || '').toLowerCase().includes(q)
        if (!matchId && !matchCust && !matchAgent && !matchSub && !matchVeh) return false
      }
      return true
    })
  }, [commissions, searchQuery])

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span className="text-[11px] font-black uppercase tracking-wider text-[#FF5E00] block mb-1">
            FINANCIAL MANAGEMENT
          </span>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
            Commission Module
          </h1>
          <p className="text-xs text-gray-500 mt-1">
            {isSubAgent
              ? 'Track your sub-agent commission earnings and disbursements'
              : isAgent
              ? 'Manage agency commissions and sub-agent commission splits'
              : 'Super Admin master commission ledger, approvals, and payout disbursements'}
          </p>
        </div>
      </div>

      {/* KPI Cards */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div className="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-amber-50 text-[#FFC21A] flex items-center justify-center font-black">
            <DollarSign className="w-6 h-6 text-amber-500" />
          </div>
          <div>
            <span className="text-[11px] font-bold text-gray-400 block uppercase">Total Earned</span>
            <span className="text-xl font-black text-[#0B1F3A]">₹{summary.total_earned.toLocaleString('en-IN')}</span>
          </div>
        </div>

        <div className="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
            <Clock className="w-6 h-6" />
          </div>
          <div>
            <span className="text-[11px] font-bold text-gray-400 block uppercase">Payable (Ready)</span>
            <span className="text-xl font-black text-blue-600">₹{summary.payable.toLocaleString('en-IN')}</span>
          </div>
        </div>

        <div className="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
            <CheckCircle2 className="w-6 h-6" />
          </div>
          <div>
            <span className="text-[11px] font-bold text-gray-400 block uppercase">Paid Disbursed</span>
            <span className="text-xl font-black text-emerald-600">₹{summary.paid.toLocaleString('en-IN')}</span>
          </div>
        </div>

        <div className="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
          <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black">
            <TrendingUp className="w-6 h-6" />
          </div>
          <div>
            <span className="text-[11px] font-bold text-gray-400 block uppercase">Pending (Trip Active)</span>
            <span className="text-xl font-black text-purple-600">₹{summary.pending.toLocaleString('en-IN')}</span>
          </div>
        </div>
      </div>

      {/* Filter and Search Bar */}
      <div className="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        {/* Status Tabs */}
        <div className="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
          {[
            { id: 'all', label: 'All Records' },
            { id: 'pending', label: 'Pending' },
            { id: 'payable', label: 'Payable' },
            { id: 'paid', label: 'Paid' },
            { id: 'cancelled', label: 'Cancelled' },
          ].map((tab) => (
            <button
              key={tab.id}
              onClick={() => setStatusFilter(tab.id)}
              className={`px-4 py-2 rounded-xl text-xs font-black transition cursor-pointer shrink-0 ${
                statusFilter === tab.id
                  ? 'bg-[#0B1F3A] text-[#FFC21A] shadow-xs'
                  : 'text-gray-600 hover:bg-gray-100'
              }`}
            >
              {tab.label}
            </button>
          ))}
        </div>

        {/* Search */}
        <div className="relative w-full sm:w-72">
          <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
          <input
            type="text"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder="Search booking ID, agent, vehicle..."
            className="w-full pl-10 pr-4 py-2 bg-[#F8FAFC] border border-gray-200 rounded-xl text-xs font-semibold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]"
          />
        </div>
      </div>

      {/* Commissions Table */}
      <div className="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead className="bg-[#FAFBFD] border-b border-gray-100 text-gray-400 font-extrabold uppercase tracking-wider text-[10px]">
              <tr>
                <th className="py-4 px-5">Booking</th>
                <th className="py-4 px-5">Customer &amp; Vehicle</th>
                <th className="py-4 px-5">Rent Amount</th>
                <th className="py-4 px-5">Agent Attribution</th>
                <th className="py-4 px-5">Commission</th>
                <th className="py-4 px-5">Status</th>
                {isSuperAdmin && <th className="py-4 px-5 text-right">Action</th>}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100 font-semibold text-gray-700">
              {loading ? (
                <tr>
                  <td colSpan={7} className="py-12 text-center text-gray-400">
                    Loading commission ledger...
                  </td>
                </tr>
              ) : filteredList.length === 0 ? (
                <tr>
                  <td colSpan={7} className="py-12 text-center text-gray-400">
                    No commission records found for selected criteria.
                  </td>
                </tr>
              ) : (
                filteredList.map((item) => {
                  const statusColors = {
                    pending: 'bg-amber-50 text-amber-700 border-amber-200',
                    payable: 'bg-blue-50 text-blue-700 border-blue-200',
                    paid: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    cancelled: 'bg-red-50 text-red-700 border-red-200',
                  }

                  return (
                    <tr key={item.id} className="hover:bg-gray-50/70 transition">
                      <td className="py-4 px-5 font-black text-[#0B1F3A]">
                        #{item.booking_id}
                        <span className="block text-[10px] font-semibold text-gray-400">
                          {item.created_at ? item.created_at.slice(0, 10) : ''}
                        </span>
                      </td>

                      <td className="py-4 px-5">
                        <span className="font-bold text-[#0B1F3A] block">{item.customer_name}</span>
                        <span className="text-[11px] text-gray-400">{item.vehicle_name}</span>
                      </td>

                      <td className="py-4 px-5 font-bold text-[#0B1F3A]">
                        ₹{item.total_amount?.toLocaleString('en-IN')}
                      </td>

                      <td className="py-4 px-5">
                        <span className="font-bold text-[#0B1F3A] block">{item.agent_name}</span>
                        {item.sub_agent_name && (
                          <span className="text-[10px] font-bold text-amber-800 bg-amber-50 px-1.5 py-0.5 rounded">
                            Sub-Agent: {item.sub_agent_name}
                          </span>
                        )}
                      </td>

                      <td className="py-4 px-5">
                        <span className="font-black text-[#0B1F3A] text-sm block">
                          ₹{item.my_commission?.toLocaleString('en-IN')}
                        </span>
                        {isSuperAdmin && item.sub_agent_commission > 0 && (
                          <span className="text-[10px] text-gray-400">
                            (Agent: ₹{item.gross_commission - item.sub_agent_commission} | Sub: ₹{item.sub_agent_commission})
                          </span>
                        )}
                      </td>

                      <td className="py-4 px-5">
                        <span
                          className={`px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase border ${
                            statusColors[item.status] || 'bg-gray-100 text-gray-700'
                          }`}
                        >
                          {item.status}
                        </span>
                        {item.paid_at && (
                          <span className="block text-[10px] text-gray-400 mt-0.5">
                            {item.paid_at.slice(0, 10)}
                          </span>
                        )}
                      </td>

                      {isSuperAdmin && (
                        <td className="py-4 px-5 text-right">
                          {item.status !== 'paid' && item.status !== 'cancelled' ? (
                            <button
                              type="button"
                              onClick={() => {
                                setSelectedBooking(item)
                                setShowPayModal(true)
                              }}
                              className="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-xl shadow-xs transition cursor-pointer"
                            >
                              Mark Paid
                            </button>
                          ) : (
                            <span className="text-gray-400 text-[11px] italic">
                              {item.status === 'paid' ? 'Disbursed' : 'Void'}
                            </span>
                          )}
                        </td>
                      )}
                    </tr>
                  )
                })
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Mark Paid Modal */}
      {showPayModal && selectedBooking && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-5 animate-scaleUp">
            <div>
              <span className="text-[11px] font-black uppercase text-[#FF5E00] block mb-1">
                DISBURSE COMMISSION
              </span>
              <h3 className="text-lg font-black text-[#0B1F3A]">
                Mark Commission as Paid
              </h3>
              <p className="text-xs text-gray-500 mt-1">
                Disburse ₹{selectedBooking.gross_commission} to {selectedBooking.agent_name} for Booking #{selectedBooking.booking_id}.
              </p>
            </div>

            <form onSubmit={handleMarkPaidSubmit} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-gray-700 mb-1">Payment Date</label>
                <input
                  type="date"
                  value={paymentDate}
                  onChange={(e) => setPaymentDate(e.target.value)}
                  className="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1F3A] focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-xs font-bold text-gray-700 mb-1">Notes / Transaction Reference</label>
                <textarea
                  value={paymentNotes}
                  onChange={(e) => setPaymentNotes(e.target.value)}
                  placeholder="e.g. Disbursed via Bank Transfer / UTR 94285194"
                  rows={3}
                  className="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1F3A] focus:outline-none"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => setShowPayModal(false)}
                  className="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 font-bold text-xs hover:bg-gray-50"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={processing}
                  className="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs rounded-xl shadow-md transition disabled:opacity-50"
                >
                  {processing ? 'Processing...' : 'Confirm Paid'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
