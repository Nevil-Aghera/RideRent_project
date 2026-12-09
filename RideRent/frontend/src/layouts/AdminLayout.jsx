import { useState, useEffect } from 'react'
import { Link, NavLink, Outlet, useNavigate, useLocation } from 'react-router-dom'
import {
  Menu,
  X,
  LogOut,
  ArrowLeft,
} from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import api from '../api'
import { Toaster } from 'react-hot-toast'
import toast from 'react-hot-toast'

export default function AdminLayout() {
  const { user, isSuperAdmin, isSubAgent, logout } = useAuth()
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const [pendingCount, setPendingCount] = useState(0)
  const navigate = useNavigate()
  const location = useLocation()

  // Close sidebar on route change on mobile
  useEffect(() => {
    setSidebarOpen(false)
  }, [location.pathname])

  // Fetch pending booking notification count
  useEffect(() => {
    const fetchPending = async () => {
      try {
        const res = await api.get('/admin/bookings', { params: { status: 'pending' } })
        if (res.data?.data) {
          setPendingCount(res.data.data.length)
        }
      } catch {
        // Ignore
      }
    }

    fetchPending()
    const interval = setInterval(fetchPending, 30000)
    return () => clearInterval(interval)
  }, [])

  const handleLogout = async () => {
    try {
      await logout()
      toast.success('Logged out successfully')
      navigate('/')
    } catch {
      toast.error('Logout error')
    }
  }

  // Exact matching styling from user design reference
  const navItemClass = ({ isActive }) =>
    `flex items-center justify-between px-5 py-3 rounded-xl font-bold text-sm transition-all duration-150 ${isActive
      ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm'
      : 'text-gray-300 hover:text-white hover:bg-[#142646]'
    }`

  // Check if Sub-Agents is active via search query or path
  const isSubAgentsActive = location.pathname === '/admin/agents' && location.search.includes('role=sub_agent')
  const isAgentsActive = location.pathname === '/admin/agents' && !location.search.includes('role=sub_agent')

  return (
    <div className="min-h-screen bg-[#F4F6F9] flex text-[#0B1B3A] font-sans antialiased">
      <Toaster position="top-right" />

      {/* Mobile Sidebar Backdrop */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Sidebar matching user design reference */}
      <aside
        className={`fixed top-0 bottom-0 left-0 z-50 w-64 bg-[#0B1B3A] border-r border-[#142646] flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'
          }`}
      >
        {/* Brand Header */}
        <div className="h-20 flex items-center justify-between px-6 border-b border-[#142646]/60">
          <Link to="/admin" className="flex flex-col">
            <div className="flex items-baseline">
              <span className="text-2xl font-black text-white tracking-tight">Ride</span>
              <span className="text-2xl font-black text-[#FFC21A] tracking-tight">Rent</span>
            </div>
            <span className="text-[10px] tracking-widest font-extrabold text-gray-400 uppercase -mt-0.5">
              ADMIN PANEL
            </span>
          </Link>
          <button
            onClick={() => setSidebarOpen(false)}
            className="lg:hidden text-gray-400 hover:text-white p-1"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Navigation Items (Exact matching user design in Image 1 and Image 2) */}
        <nav className="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
          {/* 1. Dashboard */}
          <NavLink to="/admin" end className={navItemClass}>
            <span>Dashboard</span>
          </NavLink>

          {/* 2. Bookings */}
          <NavLink to="/admin/bookings" className={navItemClass}>
            <span>Bookings</span>
            {pendingCount > 0 && (
              <span className="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-500 text-white">
                {pendingCount}
              </span>
            )}
          </NavLink>

          {/* 3. Payments */}
          <NavLink to="/admin/payments" className={navItemClass}>
            <span>Payments</span>
          </NavLink>

          {/* 4. Agents */}
          <NavLink to="/admin/agents" end className={navItemClass}>
            <span>Agents</span>
          </NavLink>

          {/* 5. Sub-Agents */}
          <NavLink to="/admin/sub-agents" className={navItemClass}>
            <span>Sub-Agents</span>
          </NavLink>

          {/* 6. Reports */}
          <NavLink to="/admin/reports" className={navItemClass}>
            <span>Reports</span>
          </NavLink>

          {/* SYSTEM MASTER Header */}
          <div className="pt-4 mt-3 border-t border-[#142646] space-y-1">
            <span className="px-4 text-[10px] font-extrabold uppercase tracking-wider text-gray-400 block mb-1">
              SYSTEM MASTER
            </span>

            {/* 7. Manage Fleet (Cars/Bikes) */}
            <NavLink to="/admin/vehicles" className={navItemClass}>
              <span>Manage Fleet (Cars/Bikes)</span>
            </NavLink>

            {/* 8. City & Areas */}
            <NavLink to="/admin/cities" className={navItemClass}>
              <span>City &amp; Areas</span>
            </NavLink>

            {/* 9. Customers */}
            <NavLink to="/admin/customers" className={navItemClass}>
              <span>Customers</span>
            </NavLink>

            {/* 10. Employees */}
            <NavLink to="/admin/employees" className={navItemClass}>
              <span>Employees</span>
            </NavLink>

            {/* 11. Documents */}
            <NavLink to="/admin/documents" className={navItemClass}>
              <span>Documents</span>
            </NavLink>

            {/* 12. Contact Messages */}
            <NavLink to="/admin/messages" className={navItemClass}>
              <span>Contact Messages</span>
            </NavLink>

            {/* 13. Settings */}
            <NavLink to="/admin/settings" className={navItemClass}>
              <span>Settings</span>
            </NavLink>
          </div>
        </nav>

        {/* Footer Actions */}
        <div className="p-4 border-t border-[#142646] space-y-1.5">
          <Link
            to="/"
            className="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-gray-300 hover:text-white hover:bg-[#142646] transition"
          >
            <ArrowLeft className="w-4 h-4 text-[#FFC21A]" />
            <span>Customer Website</span>
          </Link>

          <button
            onClick={handleLogout}
            className="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-red-400 hover:bg-red-950/40 transition cursor-pointer"
          >
            <LogOut className="w-4 h-4" />
            <span>Log Out</span>
          </button>
        </div>
      </aside>

      {/* Main Wrapper */}
      <div className="flex-1 lg:pl-64 flex flex-col min-w-0">
        {/* Top Navbar */}
        <header className="h-16 bg-white border-b border-gray-200/80 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-2xs">
          <div className="flex items-center gap-3">
            <button
              onClick={() => setSidebarOpen(true)}
              className="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 cursor-pointer"
            >
              <Menu className="w-5 h-5" />
            </button>
            <span className="text-xs uppercase font-extrabold tracking-wider text-gray-400">
              SUPER ADMINISTRATOR CONSOLE
            </span>
          </div>

          <div className="flex items-center gap-3">
            <div className="text-right">
              <p className="text-xs font-bold text-[#0B1F3A] leading-tight">Super Administrator</p>
              <p className="text-[10px] font-extrabold text-[#D97706] uppercase tracking-wider">
                SUPER ADMIN
              </p>
            </div>
            <div className="w-8 h-8 rounded-full bg-[#0B1B3A] text-white flex items-center justify-center font-bold text-xs shadow-xs">
              S
            </div>
          </div>
        </header>

        {/* Main Content Body */}
        <main className="flex-1 p-6 sm:p-8 overflow-x-hidden">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
