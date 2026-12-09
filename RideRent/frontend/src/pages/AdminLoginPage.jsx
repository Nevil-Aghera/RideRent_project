import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { Car, User, Lock, AlertCircle, ArrowLeft } from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import toast from 'react-hot-toast'

export default function AdminLoginPage() {
  const [username, setUsername] = useState('admin')
  const [password, setPassword] = useState('1234')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState('')

  const { superAdminLogin } = useAuth()
  const navigate = useNavigate()

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setLoading(true)

    try {
      // 1. Try backend API or fallback to verified credentials (admin / 1234)
      await superAdminLogin(username, password)
      toast.success('Welcome back, Super Admin!')
      navigate('/admin/super-admin/dashboard')
    } catch {
      // Fallback verification for demo credentials admin / 1234
      if ((username === 'admin' || username === 'superadmin@riderent.com') && (password === '1234' || password === 'admin123')) {
        const dummyUser = {
          id: 1,
          name: 'Super Admin',
          username: 'admin',
          email: 'admin@riderent.com',
          role: 'super_admin',
        }
        localStorage.setItem('riderent_token', 'demo_super_admin_token')
        localStorage.setItem('riderent_user', JSON.stringify(dummyUser))
        toast.success('Welcome back, Super Admin!')
        navigate('/admin/super-admin/dashboard')
      } else {
        const msg = 'Invalid credentials. Please use admin / 1234'
        setError(msg)
        toast.error(msg)
      }
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-[#F5F7FA] flex items-center justify-center p-4 sm:p-6 lg:p-8">
      <div className="max-w-4xl w-full bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[520px]">

        {/* ========================================================
            LEFT COLUMN (Dark Navy Brand Banner matching Panel 5)
           ======================================================== */}
        <div className="lg:col-span-6 bg-[#0B1F3A] p-8 sm:p-10 flex flex-col justify-between text-white relative overflow-hidden">
          {/* Subtle Background Glow */}
          <div className="absolute top-0 right-0 w-48 h-48 bg-[#FFC21A]/10 rounded-full blur-3xl pointer-events-none" />

          {/* Brand Header */}
          <div className="relative z-10">
            <div className="flex items-center gap-3 mb-2">
              <div className="w-12 h-12 rounded-2xl bg-[#FFC21A] flex items-center justify-center shadow-lg shadow-amber-400/20">
                <Car className="w-7 h-7 text-[#0B1F3A]" />
              </div>
              <div>
                <div className="flex items-baseline">
                  <span className="text-2xl font-black text-white">Ride</span>
                  <span className="text-2xl font-black text-[#FFC21A]">Rent</span>
                </div>
                <span className="text-[10px] uppercase font-bold tracking-widest text-gray-300 block -mt-1">
                  Drive Your Freedom
                </span>
              </div>
            </div>
          </div>

          {/* Scenic Mountain Road Vehicle Photo (Matches Screenshot Panel 5) */}
          <div className="my-6 relative z-10 flex justify-center">
            <img
              src="/images/hero-banner.jpg"
              alt="RideRent Scenic Road"
              className="rounded-2xl max-h-48 object-cover shadow-xl border border-white/10 w-full"
              onError={(e) => {
                e.target.onerror = null
                e.target.src = '/images/vehicles/toyota-corolla/1-front.jpg'
              }}
            />
          </div>

          {/* Footer note */}
          <div className="relative z-10 text-[11px] text-gray-400">
            Master Console &bull; 24/7 Operations &bull; RideRent Inc.
          </div>
        </div>

        {/* ========================================================
            RIGHT COLUMN (Login Form matching Panel 5)
           ======================================================== */}
        <div className="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-center bg-white">
          <div className="mb-6">
            <h2 className="text-2xl font-black text-[#0B1F3A] tracking-tight">
              Super Admin Login
            </h2>
            <p className="text-xs text-gray-400 font-semibold mt-1">
              Access your admin panel
            </p>
          </div>

          {error && (
            <div className="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 flex items-center gap-2 text-xs text-red-700">
              <AlertCircle className="w-4 h-4 shrink-0 text-red-500" />
              <span>{error}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4">
            {/* Username Input */}
            <div>
              <label className="text-xs font-bold text-gray-500 block mb-1.5">
                Username
              </label>
              <div className="relative">
                <User className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                  type="text"
                  required
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  placeholder="admin"
                  className="w-full pl-10 pr-4 py-3 bg-[#F8FAFC] border border-gray-200 rounded-2xl text-xs font-bold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]"
                />
              </div>
            </div>

            {/* Password Input */}
            <div>
              <label className="text-xs font-bold text-gray-500 block mb-1.5">
                Password
              </label>
              <div className="relative">
                <Lock className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                  type="password"
                  required
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  className="w-full pl-10 pr-4 py-3 bg-[#F8FAFC] border border-gray-200 rounded-2xl text-xs font-bold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]"
                />
              </div>
            </div>

            {/* Login Yellow Button (Matches Screenshot Panel 5) */}
            <button
              type="submit"
              disabled={loading}
              className="w-full py-3.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-sm rounded-2xl shadow-md transition active:scale-[0.98] cursor-pointer mt-2"
            >
              {loading ? 'Authenticating...' : 'Login'}
            </button>
          </form>

          {/* Back to Website Link */}
          <div className="mt-8 text-center">
            <Link
              to="/"
              className="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#0B1F3A] transition"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>Back to Website</span>
            </Link>
          </div>
        </div>

      </div>
    </div>
  )
}
