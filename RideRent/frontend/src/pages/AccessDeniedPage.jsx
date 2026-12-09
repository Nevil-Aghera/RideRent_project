import React from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { ShieldAlert, Home, LogIn, ArrowLeft } from 'lucide-react'
import { useAuth } from '../context/AuthContext'

export default function AccessDeniedPage() {
  const navigate = useNavigate()
  const { user, isAuthenticated, logout } = useAuth()

  return (
    <div className="min-h-[75vh] bg-[#F5F7FA] flex items-center justify-center py-16 px-4">
      <div className="max-w-md w-full bg-white rounded-3xl p-8 sm:p-10 text-center shadow-xl border border-gray-100">
        <div className="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xs border border-red-100">
          <ShieldAlert className="w-10 h-10" />
        </div>

        <span className="text-xs uppercase font-extrabold tracking-widest text-red-600 bg-red-100/60 px-3 py-1 rounded-full">
          HTTP 403 • ACCESS DENIED
        </span>

        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-4 mb-2 tracking-tight">
          Restricted Permission
        </h1>

        <p className="text-xs sm:text-sm text-gray-500 mb-6 leading-relaxed">
          {isAuthenticated ? (
            <>
              You are currently signed in as <strong className="text-[#0B1F3A]">{user?.name || user?.email}</strong> ({user?.role || 'Customer'}). Your account does not have sufficient administrative permissions to access this specific module.
            </>
          ) : (
            'You do not have permission to view this page. Please sign in with an authorized account or return to the public portal.'
          )}
        </p>

        <div className="flex flex-col sm:flex-row gap-3 justify-center">
          <Link
            to="/"
            className="px-6 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 shadow-xs active:scale-95"
          >
            <Home className="w-4 h-4" />
            <span>Go to Homepage</span>
          </Link>

          {isAuthenticated ? (
            <button
              onClick={async () => {
                await logout()
                navigate('/admin/login')
              }}
              className="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 cursor-pointer active:scale-95"
            >
              <LogIn className="w-4 h-4" />
              <span>Switch Account</span>
            </button>
          ) : (
            <Link
              to="/admin/login"
              className="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 active:scale-95"
            >
              <LogIn className="w-4 h-4" />
              <span>Admin Login</span>
            </Link>
          )}
        </div>
      </div>
    </div>
  )
}
