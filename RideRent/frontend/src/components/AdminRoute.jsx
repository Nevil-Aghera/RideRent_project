import { Navigate, useLocation } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'
import { ShieldAlert } from 'lucide-react'

export default function AdminRoute({ children, module = null }) {
  const { isAuthenticated, isSuperAdmin, isAgent, isSubAgent, isStaff, hasPermission, loading } = useAuth()
  const location = useLocation()

  if (loading) {
    return (
      <div className="min-h-screen bg-[#0B1F3A] flex items-center justify-center">
        <div className="w-12 h-12 border-4 border-[#FFC21A] border-t-white rounded-full animate-spin"></div>
      </div>
    )
  }

  // Not authenticated -> redirect to appropriate login page
  if (!isAuthenticated) {
    const loginTarget = location.pathname.startsWith('/agent') ? '/agent/login' : '/admin/login'
    return <Navigate to={loginTarget} state={{ from: location }} replace />
  }

  // Neither Super Admin, Agent, nor Sub-Agent -> redirect to Access Denied page (not 404)
  if (!isStaff && !isSuperAdmin && !isAgent && !isSubAgent) {
    return <Navigate to="/access-denied" state={{ from: location }} replace />
  }

  // If specific module permission check is requested
  if (module && !hasPermission(module, 'view')) {
    return (
      <div className="min-h-[400px] flex flex-col items-center justify-center p-8 text-center">
        <div className="w-16 h-16 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center mb-4">
          <ShieldAlert className="w-8 h-8" />
        </div>
        <h3 className="text-xl font-bold text-gray-900">Module Access Restricted</h3>
        <p className="text-sm text-gray-500 max-w-md mt-1">
          Your account does not have permission to view the <strong>{module}</strong> module. Please contact the administrator if you require access.
        </p>
      </div>
    )
  }

  return children
}
