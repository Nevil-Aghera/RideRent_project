import { Outlet, useLocation, Navigate } from 'react-router-dom'
import { Toaster } from 'react-hot-toast'
import Navbar from '../components/Navbar'
import Footer from '../components/Footer'
import WishlistDrawer from '../components/WishlistDrawer'
import { useAuth } from '../context/AuthContext'

export default function PublicLayout() {
  const { isAuthenticated } = useAuth()
  const location = useLocation()

  // Whitelist login and register routes so unauthenticated users can access them
  const isAuthRoute = location.pathname === '/login' || location.pathname === '/register'

  // Check if session exists in context or localStorage
  const hasSession = Boolean(
    isAuthenticated ||
    (typeof window !== 'undefined' && (localStorage.getItem('riderent_user') || localStorage.getItem('riderent_token')))
  )

  // If user is not logged in and not on login/register page, automatically redirect to login
  if (!isAuthRoute && !hasSession) {
    return <Navigate to="/login" state={{ from: location }} replace />
  }
  return (
    <div className="min-h-screen flex flex-col bg-white text-[#0B1F3A]">
      <Toaster
        position="top-right"
        toastOptions={{
          duration: 3500,
          style: {
            background: '#0B1F3A',
            color: '#FFFFFF',
            borderRadius: '10px',
            fontSize: '14px',
            fontWeight: '500',
          },
          success: {
            iconTheme: {
              primary: '#FFC21A',
              secondary: '#0B1F3A',
            },
          },
          error: {
            iconTheme: {
              primary: '#EF4444',
              secondary: '#FFFFFF',
            },
          },
        }}
      />
      <Navbar />
      <main className="flex-1">
        <Outlet />
      </main>
      <WishlistDrawer />
      <Footer />
    </div>
  )
}
