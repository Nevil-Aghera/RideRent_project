import { Navigate, useLocation } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

export default function ProtectedRoute({ children }) {
  const { isAuthenticated, loading } = useAuth()
  const location = useLocation()

  if (loading && !localStorage.getItem('riderent_user') && !localStorage.getItem('riderent_token')) {
    return (
      <div className="min-h-[60vh] flex items-center justify-center">
        <div className="w-12 h-12 border-4 border-[#FFC21A] border-t-[#0B1F3A] rounded-full animate-spin"></div>
      </div>
    )
  }

  const hasSession = Boolean(isAuthenticated || localStorage.getItem('riderent_user') || localStorage.getItem('riderent_token'))
  if (!hasSession) {
    return <Navigate to="/login" state={{ from: location }} replace />
  }

  return children
}
