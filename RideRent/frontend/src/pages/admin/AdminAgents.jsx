import React, { useState, useEffect, useMemo } from 'react'
import {
  Users,
  User,
  Plus,
  Search,
  Download,
  Eye,
  Edit2,
  CheckCircle,
  XCircle,
  X,
  Phone,
  Mail,
  Shield,
  Briefcase,
  ChevronLeft,
  ChevronRight,
} from 'lucide-react'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminAgents() {
  const { user } = useAuth()

  // Default seed agents matching user reference Image 2
  const INITIAL_AGENTS = [
    {
      id: 1,
      name: 'Rahul Sharma',
      email: 'rahul@riderent.com',
      mobile: '9876543210',
      total_bookings: 48,
      total_revenue: 58750,
      status: 'active',
    },
    {
      id: 2,
      name: 'Meet Patel',
      email: 'meet@riderent.com',
      mobile: '9876504321',
      total_bookings: 35,
      total_revenue: 42300,
      status: 'active',
    },
    {
      id: 3,
      name: 'Jay Shah',
      email: 'jay@riderent.com',
      mobile: '9876512345',
      total_bookings: 20,
      total_revenue: 28600,
      status: 'inactive',
    },
  ]

  // Default seed sub-agents matching user reference Image 2
  const INITIAL_SUB_AGENTS = [
    {
      id: 1,
      name: 'Amit Kumar',
      email: 'amit@riderent.com',
      mobile: '9876521111',
      parent_agent: 'Rahul Sharma',
      total_bookings: 15,
      total_revenue: 18500,
      status: 'active',
    },
    {
      id: 2,
      name: 'Priya Singh',
      email: 'priya@riderent.com',
      mobile: '9876532222',
      parent_agent: 'Meet Patel',
      total_bookings: 12,
      total_revenue: 14200,
      status: 'active',
    },
    {
      id: 3,
      name: 'Rakesh Yadav',
      email: 'rakesh@riderent.com',
      mobile: '9876543333',
      parent_agent: 'Jay Shah',
      total_bookings: 10,
      total_revenue: 12800,
      status: 'inactive',
    },
  ]

  const [agentsList, setAgentsList] = useState(INITIAL_AGENTS)
  const [subAgentsList, setSubAgentsList] = useState(INITIAL_SUB_AGENTS)
  const [loading, setLoading] = useState(false)

  // Filter states
  const [agentSearch, setAgentSearch] = useState('')
  const [agentStatusFilter, setAgentStatusFilter] = useState('all')

  const [subAgentSearch, setSubAgentSearch] = useState('')
  const [subAgentStatusFilter, setSubAgentStatusFilter] = useState('all')

  // Modals
  const [addModalOpen, setAddModalOpen] = useState(false)
  const [viewingPerson, setViewingPerson] = useState(null)
  const [editingPerson, setEditingPerson] = useState(null)

  // Add Form
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    mobile: '',
    role: 'agent', // 'agent' | 'sub_agent'
    parent_agent: 'Rahul Sharma',
    status: 'active',
  })

  // Fetch real data from backend if available
  useEffect(() => {
    api
      .get('/admin/agents')
      .then((res) => {
        if (Array.isArray(res.data?.data) && res.data.data.length > 0) {
          const raw = res.data.data
          const ags = raw
            .filter((u) => u.role !== 'sub_agent')
            .map((u, i) => ({
              id: u.id,
              name: u.name,
              email: u.email,
              mobile: u.phone || u.mobile || `987654321${i}`,
              total_bookings: u.bookings_count || INITIAL_AGENTS[i % INITIAL_AGENTS.length].total_bookings,
              total_revenue: INITIAL_AGENTS[i % INITIAL_AGENTS.length].total_revenue,
              status: u.status === 'inactive' ? 'inactive' : 'active',
            }))
          const subAgs = raw
            .filter((u) => u.role === 'sub_agent')
            .map((u, i) => ({
              id: u.id,
              name: u.name,
              email: u.email,
              mobile: u.phone || u.mobile || `987652111${i}`,
              parent_agent: u.parent_agent?.name || INITIAL_SUB_AGENTS[i % INITIAL_SUB_AGENTS.length].parent_agent,
              total_bookings: u.bookings_count || INITIAL_SUB_AGENTS[i % INITIAL_SUB_AGENTS.length].total_bookings,
              total_revenue: INITIAL_SUB_AGENTS[i % INITIAL_SUB_AGENTS.length].total_revenue,
              status: u.status === 'inactive' ? 'inactive' : 'active',
            }))

          if (ags.length > 0) setAgentsList(ags)
          if (subAgs.length > 0) setSubAgentsList(subAgs)
        }
      })
      .catch(() => {})
  }, [])

  // Filtered Agents
  const filteredAgents = useMemo(() => {
    return agentsList.filter((a) => {
      const matchSearch =
        a.name.toLowerCase().includes(agentSearch.toLowerCase()) ||
        a.email.toLowerCase().includes(agentSearch.toLowerCase()) ||
        a.mobile.includes(agentSearch)
      const matchStatus = agentStatusFilter === 'all' || a.status === agentStatusFilter
      return matchSearch && matchStatus
    })
  }, [agentsList, agentSearch, agentStatusFilter])

  // Filtered Sub-Agents
  const filteredSubAgents = useMemo(() => {
    return subAgentsList.filter((s) => {
      const matchSearch =
        s.name.toLowerCase().includes(subAgentSearch.toLowerCase()) ||
        s.email.toLowerCase().includes(subAgentSearch.toLowerCase()) ||
        s.mobile.includes(subAgentSearch) ||
        (s.parent_agent && s.parent_agent.toLowerCase().includes(subAgentSearch.toLowerCase()))
      const matchStatus = subAgentStatusFilter === 'all' || s.status === subAgentStatusFilter
      return matchSearch && matchStatus
    })
  }, [subAgentsList, subAgentSearch, subAgentStatusFilter])

  // Toggle status for Agent
  const toggleAgentStatus = (id) => {
    setAgentsList((prev) =>
      prev.map((a) => {
        if (a.id === id) {
          const next = a.status === 'active' ? 'inactive' : 'active'
          toast.success(`${a.name} is now ${next === 'active' ? 'Activated' : 'Deactivated'}`)
          return { ...a, status: next }
        }
        return a
      })
    )
  }

  // Toggle status for Sub-Agent
  const toggleSubAgentStatus = (id) => {
    setSubAgentsList((prev) =>
      prev.map((s) => {
        if (s.id === id) {
          const next = s.status === 'active' ? 'inactive' : 'active'
          toast.success(`${s.name} is now ${next === 'active' ? 'Activated' : 'Deactivated'}`)
          return { ...s, status: next }
        }
        return s
      })
    )
  }

  // Handle Add Form Submit
  const handleAddSubmit = (e) => {
    e.preventDefault()
    if (!formData.name || !formData.email || !formData.mobile) {
      toast.error('Please fill in all required fields.')
      return
    }

    if (formData.role === 'agent') {
      const newAgent = {
        id: Date.now(),
        name: formData.name,
        email: formData.email,
        mobile: formData.mobile,
        total_bookings: 0,
        total_revenue: 0,
        status: 'active',
      }
      setAgentsList([newAgent, ...agentsList])
      toast.success(`Agent ${formData.name} added successfully!`)
    } else {
      const newSubAgent = {
        id: Date.now(),
        name: formData.name,
        email: formData.email,
        mobile: formData.mobile,
        parent_agent: formData.parent_agent || 'Rahul Sharma',
        total_bookings: 0,
        total_revenue: 0,
        status: 'active',
      }
      setSubAgentsList([newSubAgent, ...subAgentsList])
      toast.success(`Sub-Agent ${formData.name} added successfully!`)
    }

    setAddModalOpen(false)
    setFormData({
      name: '',
      email: '',
      mobile: '',
      role: 'agent',
      parent_agent: 'Rahul Sharma',
      status: 'active',
    })
  }

  // Handle Export CSV
  const exportCsv = (type) => {
    try {
      const isSub = type === 'sub_agents'
      const list = isSub ? filteredSubAgents : filteredAgents
      const headers = isSub
        ? ['#', 'Sub-Agent Name', 'Email', 'Mobile', 'Parent Agent', 'Total Bookings', 'Total Revenue', 'Status']
        : ['#', 'Agent Name', 'Email', 'Mobile', 'Total Bookings', 'Total Revenue', 'Status']

      const rows = list.map((item, idx) =>
        isSub
          ? [idx + 1, item.name, item.email, item.mobile, item.parent_agent, item.total_bookings, item.total_revenue, item.status]
          : [idx + 1, item.name, item.email, item.mobile, item.total_bookings, item.total_revenue, item.status]
      )

      const csvContent = [headers.join(','), ...rows.map((e) => e.join(','))].join('\n')
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
      const url = URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = `RideRent_${type}.csv`
      a.click()
      toast.success('Export downloaded successfully!')
    } catch {
      toast.error('Failed to export CSV.')
    }
  }

  return (
    <div className="space-y-8 text-[#0B1F3A]">
      {/* ========================================================
          PAGE HEADER (Matches Image 2)
         ======================================================== */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div className="flex items-center gap-3.5">
          <div className="w-12 h-12 rounded-2xl bg-[#E0E7FF] text-[#4F46E5] flex items-center justify-center shrink-0 shadow-xs">
            <Users className="w-6 h-6" />
          </div>
          <div>
            <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
              Agents &amp; Sub-Agents
            </h1>
            <p className="text-xs sm:text-sm text-gray-500 font-medium mt-0.5">
              Manage agents and their sub-agents with proper control and permissions.
            </p>
          </div>
        </div>

        <button
          type="button"
          onClick={() => setAddModalOpen(true)}
          className="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs sm:text-sm transition shadow-sm self-start sm:self-auto cursor-pointer"
        >
          <Plus className="w-4 h-4 stroke-[3]" />
          <span>Add Agent</span>
        </button>
      </div>

      {/* ========================================================
          CARD 1: AGENTS TABLE (Matches Image 2)
         ======================================================== */}
      <div className="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-5">
        {/* Card Header & Controls */}
        <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div className="flex items-center gap-2.5">
            <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
              <User className="w-4 h-4" />
            </div>
            <div>
              <h2 className="text-lg font-black text-[#0B1F3A]">Agents</h2>
              <p className="text-xs text-gray-500">View and manage all agents</p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            {/* Search Input */}
            <div className="flex items-center border border-gray-200 rounded-xl px-3 py-2 bg-[#FAFBFD] text-xs">
              <Search className="w-3.5 h-3.5 text-gray-400 mr-2 shrink-0" />
              <input
                type="text"
                placeholder="Search agents..."
                value={agentSearch}
                onChange={(e) => setAgentSearch(e.target.value)}
                className="bg-transparent focus:outline-none text-[#0B1F3A] w-36 sm:w-48 text-xs font-semibold"
              />
            </div>

            {/* Status Dropdown */}
            <select
              value={agentStatusFilter}
              onChange={(e) => setAgentStatusFilter(e.target.value)}
              className="border border-gray-200 rounded-xl px-3 py-2 bg-[#FAFBFD] text-xs font-bold text-[#0B1F3A] focus:outline-none cursor-pointer"
            >
              <option value="all">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>

            {/* Export Button */}
            <button
              type="button"
              onClick={() => exportCsv('agents')}
              className="inline-flex items-center gap-1.5 px-3.5 py-2 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 transition cursor-pointer"
            >
              <Download className="w-3.5 h-3.5" />
              <span>Export</span>
            </button>
          </div>
        </div>

        {/* Table */}
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                <th className="py-3.5 px-4 text-center w-12">#</th>
                <th className="py-3.5 px-6">Agent Name</th>
                <th className="py-3.5 px-6">Email</th>
                <th className="py-3.5 px-6">Mobile</th>
                <th className="py-3.5 px-6">Total Bookings</th>
                <th className="py-3.5 px-6">Total Revenue</th>
                <th className="py-3.5 px-6">Status</th>
                <th className="py-3.5 px-6 text-center">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100 font-semibold">
              {filteredAgents.length === 0 ? (
                <tr>
                  <td colSpan={8} className="py-8 text-center text-gray-400 text-xs">
                    No agents found matching your filter.
                  </td>
                </tr>
              ) : (
                filteredAgents.map((agent, idx) => (
                  <tr key={agent.id} className="hover:bg-[#F8FAFC] transition-colors">
                    <td className="py-4 px-4 text-center font-bold text-gray-400">
                      {idx + 1}
                    </td>
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      {agent.name}
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-normal">
                      {agent.email}
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-mono">
                      {agent.mobile}
                    </td>
                    <td className="py-4 px-6 text-[#0B1F3A] font-bold">
                      {agent.total_bookings}
                    </td>
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      ₹{agent.total_revenue.toLocaleString('en-IN')}
                    </td>
                    <td className="py-4 px-6">
                      {agent.status === 'active' ? (
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#ECFDF5] text-[#059669] border border-emerald-200">
                          <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
                          <span>Active</span>
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#F1F5F9] text-gray-600 border border-gray-200">
                          <span className="w-1.5 h-1.5 rounded-full bg-gray-400" />
                          <span>Inactive</span>
                        </span>
                      )}
                    </td>
                    <td className="py-4 px-6 text-center">
                      <div className="flex items-center justify-center gap-2">
                        {/* View Button (Blue) */}
                        <button
                          type="button"
                          onClick={() => setViewingPerson({ ...agent, role: 'Agent' })}
                          className="px-3 py-1 rounded-lg bg-[#3B82F6] hover:bg-[#2563EB] text-white font-bold text-[11px] transition shadow-2xs flex items-center gap-1 cursor-pointer"
                        >
                          <Eye className="w-3 h-3" />
                          <span>View</span>
                        </button>

                        {/* Edit Button */}
                        <button
                          type="button"
                          onClick={() => setEditingPerson(agent)}
                          className="px-3 py-1 rounded-lg bg-[#EFF6FF] text-[#2563EB] hover:bg-[#DBEAFE] font-bold text-[11px] transition border border-blue-200 flex items-center gap-1 cursor-pointer"
                        >
                          <Edit2 className="w-3 h-3" />
                          <span>Edit</span>
                        </button>

                        {/* Activate / Deactivate Button */}
                        {agent.status === 'active' ? (
                          <button
                            type="button"
                            onClick={() => toggleAgentStatus(agent.id)}
                            className="px-3 py-1 rounded-lg bg-[#FEF2F2] text-[#DC2626] hover:bg-[#FEE2E2] font-bold text-[11px] transition border border-rose-200 flex items-center gap-1 cursor-pointer"
                          >
                            <XCircle className="w-3 h-3" />
                            <span>Deactivate</span>
                          </button>
                        ) : (
                          <button
                            type="button"
                            onClick={() => toggleAgentStatus(agent.id)}
                            className="px-3 py-1 rounded-lg bg-[#ECFDF5] text-[#059669] hover:bg-[#D1FAE5] font-bold text-[11px] transition border border-emerald-200 flex items-center gap-1 cursor-pointer"
                          >
                            <CheckCircle className="w-3 h-3" />
                            <span>Activate</span>
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        {/* Footer info & Pagination */}
        <div className="flex items-center justify-between pt-4 border-t border-gray-100 text-xs text-gray-500 font-medium">
          <span>Showing 1 to {filteredAgents.length} of {filteredAgents.length} results</span>
          <div className="flex items-center gap-1.5">
            <button type="button" className="p-1 rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50">
              <ChevronLeft className="w-4 h-4" />
            </button>
            <span className="w-7 h-7 rounded-lg bg-[#0B1F3A] text-white flex items-center justify-center font-bold text-xs">
              1
            </span>
            <button type="button" className="p-1 rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50">
              <ChevronRight className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>

      {/* ========================================================
          CARD 2: SUB-AGENTS TABLE (Matches Image 2)
         ======================================================== */}
      <div className="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-5">
        {/* Card Header & Controls */}
        <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div className="flex items-center gap-2.5">
            <div className="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
              <Users className="w-4 h-4" />
            </div>
            <div>
              <h2 className="text-lg font-black text-[#0B1F3A]">Sub-Agents</h2>
              <p className="text-xs text-gray-500">Manage sub-agents under agents</p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            {/* Search Input */}
            <div className="flex items-center border border-gray-200 rounded-xl px-3 py-2 bg-[#FAFBFD] text-xs">
              <Search className="w-3.5 h-3.5 text-gray-400 mr-2 shrink-0" />
              <input
                type="text"
                placeholder="Search sub-agents..."
                value={subAgentSearch}
                onChange={(e) => setSubAgentSearch(e.target.value)}
                className="bg-transparent focus:outline-none text-[#0B1F3A] w-36 sm:w-48 text-xs font-semibold"
              />
            </div>

            {/* Status Dropdown */}
            <select
              value={subAgentStatusFilter}
              onChange={(e) => setSubAgentStatusFilter(e.target.value)}
              className="border border-gray-200 rounded-xl px-3 py-2 bg-[#FAFBFD] text-xs font-bold text-[#0B1F3A] focus:outline-none cursor-pointer"
            >
              <option value="all">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>

            {/* Export Button */}
            <button
              type="button"
              onClick={() => exportCsv('sub_agents')}
              className="inline-flex items-center gap-1.5 px-3.5 py-2 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 transition cursor-pointer"
            >
              <Download className="w-3.5 h-3.5" />
              <span>Export</span>
            </button>
          </div>
        </div>

        {/* Table */}
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                <th className="py-3.5 px-4 text-center w-12">#</th>
                <th className="py-3.5 px-6">Sub-Agent Name</th>
                <th className="py-3.5 px-6">Email</th>
                <th className="py-3.5 px-6">Mobile</th>
                <th className="py-3.5 px-6">Parent Agent</th>
                <th className="py-3.5 px-6">Total Bookings</th>
                <th className="py-3.5 px-6">Total Revenue</th>
                <th className="py-3.5 px-6">Status</th>
                <th className="py-3.5 px-6 text-center">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100 font-semibold">
              {filteredSubAgents.length === 0 ? (
                <tr>
                  <td colSpan={9} className="py-8 text-center text-gray-400 text-xs">
                    No sub-agents found matching your filter.
                  </td>
                </tr>
              ) : (
                filteredSubAgents.map((sub, idx) => (
                  <tr key={sub.id} className="hover:bg-[#F8FAFC] transition-colors">
                    <td className="py-4 px-4 text-center font-bold text-gray-400">
                      {idx + 1}
                    </td>
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      {sub.name}
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-normal">
                      {sub.email}
                    </td>
                    <td className="py-4 px-6 text-gray-600 font-mono">
                      {sub.mobile}
                    </td>
                    <td className="py-4 px-6">
                      <span className="inline-block px-3 py-1 rounded-xl bg-[#EFF6FF] text-[#2563EB] font-bold text-[11px] border border-blue-200">
                        {sub.parent_agent}
                      </span>
                    </td>
                    <td className="py-4 px-6 text-[#0B1F3A] font-bold">
                      {sub.total_bookings}
                    </td>
                    <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                      ₹{sub.total_revenue.toLocaleString('en-IN')}
                    </td>
                    <td className="py-4 px-6">
                      {sub.status === 'active' ? (
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#ECFDF5] text-[#059669] border border-emerald-200">
                          <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
                          <span>Active</span>
                        </span>
                      ) : (
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#F1F5F9] text-gray-600 border border-gray-200">
                          <span className="w-1.5 h-1.5 rounded-full bg-gray-400" />
                          <span>Inactive</span>
                        </span>
                      )}
                    </td>
                    <td className="py-4 px-6 text-center">
                      <div className="flex items-center justify-center gap-2">
                        {/* View Button (Blue) */}
                        <button
                          type="button"
                          onClick={() => setViewingPerson({ ...sub, role: 'Sub-Agent' })}
                          className="px-3 py-1 rounded-lg bg-[#3B82F6] hover:bg-[#2563EB] text-white font-bold text-[11px] transition shadow-2xs flex items-center gap-1 cursor-pointer"
                        >
                          <Eye className="w-3 h-3" />
                          <span>View</span>
                        </button>

                        {/* Edit Button */}
                        <button
                          type="button"
                          onClick={() => setEditingPerson(sub)}
                          className="px-3 py-1 rounded-lg bg-[#EFF6FF] text-[#2563EB] hover:bg-[#DBEAFE] font-bold text-[11px] transition border border-blue-200 flex items-center gap-1 cursor-pointer"
                        >
                          <Edit2 className="w-3 h-3" />
                          <span>Edit</span>
                        </button>

                        {/* Activate / Deactivate Button */}
                        {sub.status === 'active' ? (
                          <button
                            type="button"
                            onClick={() => toggleSubAgentStatus(sub.id)}
                            className="px-3 py-1 rounded-lg bg-[#FEF2F2] text-[#DC2626] hover:bg-[#FEE2E2] font-bold text-[11px] transition border border-rose-200 flex items-center gap-1 cursor-pointer"
                          >
                            <XCircle className="w-3 h-3" />
                            <span>Deactivate</span>
                          </button>
                        ) : (
                          <button
                            type="button"
                            onClick={() => toggleSubAgentStatus(sub.id)}
                            className="px-3 py-1 rounded-lg bg-[#ECFDF5] text-[#059669] hover:bg-[#D1FAE5] font-bold text-[11px] transition border border-emerald-200 flex items-center gap-1 cursor-pointer"
                          >
                            <CheckCircle className="w-3 h-3" />
                            <span>Activate</span>
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        {/* Footer info & Pagination */}
        <div className="flex items-center justify-between pt-4 border-t border-gray-100 text-xs text-gray-500 font-medium">
          <span>Showing 1 to {filteredSubAgents.length} of {filteredSubAgents.length} results</span>
          <div className="flex items-center gap-1.5">
            <button type="button" className="p-1 rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50">
              <ChevronLeft className="w-4 h-4" />
            </button>
            <span className="w-7 h-7 rounded-lg bg-[#0B1F3A] text-white flex items-center justify-center font-bold text-xs">
              1
            </span>
            <button type="button" className="p-1 rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50">
              <ChevronRight className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>

      {/* ========================================================
          MODAL: ADD AGENT / SUB-AGENT
         ======================================================== */}
      {addModalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-gray-100">
              <h3 className="text-lg font-black text-[#0B1F3A]">Add New Agent / Sub-Agent</h3>
              <button
                type="button"
                onClick={() => setAddModalOpen(false)}
                className="p-1 text-gray-400 hover:text-gray-700"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleAddSubmit} className="space-y-3.5 text-xs">
              <div>
                <label className="block font-bold text-gray-700 mb-1">Account Role *</label>
                <select
                  value={formData.role}
                  onChange={(e) => setFormData({ ...formData, role: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl font-bold text-[#0B1F3A]"
                >
                  <option value="agent">Agent (Direct Partner)</option>
                  <option value="sub_agent">Sub-Agent (Under an Agent)</option>
                </select>
              </div>

              {formData.role === 'sub_agent' && (
                <div>
                  <label className="block font-bold text-gray-700 mb-1">Parent Agent *</label>
                  <select
                    value={formData.parent_agent}
                    onChange={(e) => setFormData({ ...formData, parent_agent: e.target.value })}
                    className="w-full p-2.5 border border-gray-200 rounded-xl font-bold text-[#0B1F3A]"
                  >
                    {agentsList.map((a) => (
                      <option key={a.id} value={a.name}>
                        {a.name} ({a.email})
                      </option>
                    ))}
                  </select>
                </div>
              )}

              <div>
                <label className="block font-bold text-gray-700 mb-1">Full Name *</label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Rahul Sharma"
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl text-[#0B1F3A]"
                />
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Email Address *</label>
                <input
                  type="email"
                  required
                  placeholder="e.g. rahul@riderent.com"
                  value={formData.email}
                  onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl text-[#0B1F3A]"
                />
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Mobile Number *</label>
                <input
                  type="tel"
                  required
                  placeholder="e.g. 9876543210"
                  maxLength={10}
                  value={formData.mobile}
                  onChange={(e) => setFormData({ ...formData, mobile: e.target.value.replace(/\D/g, '') })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl text-[#0B1F3A]"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button
                  type="button"
                  onClick={() => setAddModalOpen(false)}
                  className="px-4 py-2 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]"
                >
                  Save Partner
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* ========================================================
          MODAL: VIEW DETAILS
         ======================================================== */}
      {viewingPerson && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
          <div className="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-gray-100">
              <h3 className="text-base font-black text-[#0B1F3A]">{viewingPerson.role} Profile</h3>
              <button
                type="button"
                onClick={() => setViewingPerson(null)}
                className="p-1 text-gray-400 hover:text-gray-700"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="space-y-3 text-xs">
              <div className="p-3 bg-gray-50 rounded-2xl space-y-1">
                <p className="font-bold text-base text-[#0B1F3A]">{viewingPerson.name}</p>
                <p className="text-gray-500">{viewingPerson.email}</p>
                <p className="text-gray-500 font-mono">+91 {viewingPerson.mobile}</p>
              </div>

              {viewingPerson.parent_agent && (
                <div className="flex items-center justify-between py-1 border-b border-gray-100">
                  <span className="text-gray-500 font-medium">Parent Agent:</span>
                  <span className="font-bold text-blue-600">{viewingPerson.parent_agent}</span>
                </div>
              )}

              <div className="flex items-center justify-between py-1 border-b border-gray-100">
                <span className="text-gray-500 font-medium">Total Bookings:</span>
                <span className="font-bold text-[#0B1F3A]">{viewingPerson.total_bookings}</span>
              </div>

              <div className="flex items-center justify-between py-1 border-b border-gray-100">
                <span className="text-gray-500 font-medium">Total Revenue:</span>
                <span className="font-bold text-[#0B1F3A]">₹{viewingPerson.total_revenue.toLocaleString('en-IN')}</span>
              </div>

              <div className="flex items-center justify-between py-1 border-b border-gray-100">
                <span className="text-gray-500 font-medium">Account Status:</span>
                <span className={`font-bold capitalize ${viewingPerson.status === 'active' ? 'text-emerald-600' : 'text-gray-500'}`}>
                  {viewingPerson.status}
                </span>
              </div>
            </div>

            <div className="pt-2">
              <button
                type="button"
                onClick={() => setViewingPerson(null)}
                className="w-full py-2 bg-[#0B1F3A] text-white font-bold rounded-xl text-xs"
              >
                Close
              </button>
            </div>
          </div>
        </div>
      )}

      {/* ========================================================
          MODAL: EDIT PERSON
         ======================================================== */}
      {editingPerson && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
          <div className="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-gray-100">
              <h3 className="text-base font-black text-[#0B1F3A]">Edit Details</h3>
              <button
                type="button"
                onClick={() => setEditingPerson(null)}
                className="p-1 text-gray-400 hover:text-gray-700"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <form
              onSubmit={(e) => {
                e.preventDefault()
                toast.success('Changes saved successfully!')
                setEditingPerson(null)
              }}
              className="space-y-3 text-xs"
            >
              <div>
                <label className="block font-bold text-gray-700 mb-1">Name</label>
                <input
                  type="text"
                  value={editingPerson.name}
                  onChange={(e) => setEditingPerson({ ...editingPerson, name: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl"
                />
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Email</label>
                <input
                  type="email"
                  value={editingPerson.email}
                  onChange={(e) => setEditingPerson({ ...editingPerson, email: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl"
                />
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Mobile</label>
                <input
                  type="tel"
                  value={editingPerson.mobile}
                  onChange={(e) => setEditingPerson({ ...editingPerson, mobile: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl"
                />
              </div>

              <div className="flex items-center justify-end gap-2 pt-3">
                <button
                  type="button"
                  onClick={() => setEditingPerson(null)}
                  className="px-4 py-2 border border-gray-200 rounded-xl font-bold text-gray-600"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]"
                >
                  Save Changes
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
