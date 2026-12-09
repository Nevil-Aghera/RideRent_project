import { useState, useEffect } from 'react'
import { Link, NavLink, useNavigate, useLocation } from 'react-router-dom'
import {
  Car,
  Menu,
  X,
  LogIn,
  LogOut,
  CalendarCheck,
  Heart,
} from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import { useWishlist } from '../context/WishlistContext'
import toast from 'react-hot-toast'

export default function Navbar() {
  const { user, isAuthenticated, isAdmin, logout } = useAuth()
  const { wishlistCount, openWishlist } = useWishlist()
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false)
  const navigate = useNavigate()
  const location = useLocation()

  // Close mobile menu on route change
  useEffect(() => {
    setMobileMenuOpen(false)
  }, [location.pathname, location.hash])

  // Handle hash scrolling on page load/navigation
  useEffect(() => {
    if (location.hash) {
      const id = location.hash.replace('#', '')
      setTimeout(() => {
        const el = document.getElementById(id)
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' })
        }
      }, 100)
    }
  }, [location.pathname, location.hash])

  const handleHomeClick = (e) => {
    e.preventDefault()
    setMobileMenuOpen(false)
    if ('scrollRestoration' in window.history) {
      window.history.scrollRestoration = 'manual'
    }
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' })
    if (location.pathname === '/') {
      window.location.reload()
    } else {
      window.location.href = '/'
    }
  }

  // Smooth scroll handler for anchor sections on homepage
  const scrollToSection = (sectionId) => {
    setMobileMenuOpen(false)
    if (location.pathname === '/') {
      const el = document.getElementById(sectionId)
      if (el) {
        el.scrollIntoView({ behavior: 'smooth' })
      }
    } else {
      navigate(`/#${sectionId}`)
      setTimeout(() => {
        const el = document.getElementById(sectionId)
        if (el) {
          el.scrollIntoView({ behavior: 'smooth' })
        }
      }, 150)
    }
  }

  const handleLogout = async () => {
    try {
      await logout()
      toast.success('Logged out successfully')
      navigate('/')
    } catch {
      toast.error('Logout failed')
    }
  }

  const navLinkClass = ({ isActive }) =>
    `font-medium text-sm transition-all pb-1 ${isActive
      ? 'text-[#FFC21A] border-b-2 border-[#FFC21A]'
      : 'text-gray-200 hover:text-[#FFC21A]'
    }`

  return (
    <header className="sticky top-0 z-50 bg-[#0B1F3A] border-b border-[#142B4E] shadow-lg">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-20">

          {/* Brand Logo */}
          <Link to="/" onClick={handleHomeClick} className="flex items-center gap-3 group shrink-0">
            <div className="w-11 h-11 rounded-xl bg-gradient-to-br from-[#FFC21A] to-[#E5AC0F] flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform">
              <Car className="w-6 h-6 text-[#0B1F3A]" />
            </div>
            <div className="flex flex-col">
              <div className="flex items-baseline">
                <span className="text-2xl font-black text-white tracking-tight">Ride</span>
                <span className="text-2xl font-black text-[#FFC21A] tracking-tight">Rent</span>
              </div>
              <span className="text-[10px] uppercase font-semibold tracking-wider text-gray-300 -mt-1">
                Drive Your Freedom
              </span>
            </div>
          </Link>

          {/* Desktop Navigation Links:
              Home | How It Works | About Us | Contact */}
          <nav className="hidden lg:flex items-center space-x-7">
            {/* 1. Home */}
            <NavLink to="/" onClick={handleHomeClick} className={navLinkClass} end>
              Home
            </NavLink>

            {/* 2. How It Works (smooth-scrolls to #how-it-works on homepage) */}
            <button
              type="button"
              onClick={() => scrollToSection('how-it-works')}
              className="text-gray-200 hover:text-[#FFC21A] font-medium text-sm transition-all pb-1 cursor-pointer"
            >
              How it works
            </button>

            {/* 3. About Us */}
            <NavLink to="/about" className={navLinkClass}>
              About us
            </NavLink>

            {/* 4. Contact */}
            <NavLink to="/contact" className={navLinkClass}>
              Contact
            </NavLink>
          </nav>

          {/* Right Side Buttons: Wishlist + My Bookings + Logout / Login */}
          <div className="hidden lg:flex items-center space-x-3 shrink-0">
            {/* Wishlist Pill / Icon with Live Count Badge (Placed just BEFORE My bookings) */}
            <button
              type="button"
              onClick={openWishlist}
              className="relative flex items-center justify-center w-9 h-9 rounded-full text-gray-200 hover:text-white bg-[#142B4E] hover:bg-[#1E3B68] transition border border-gray-700/50 shadow-xs cursor-pointer group"
              title="Saved Vehicles (Wishlist)"
              aria-label="Wishlist"
            >
              <Heart
                className={`w-4 h-4 transition-transform duration-200 group-hover:scale-110 ${wishlistCount > 0 ? 'text-red-500 fill-red-500' : 'text-gray-200 group-hover:text-red-400'
                  }`}
              />
              {wishlistCount > 0 && (
                <span className="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-extrabold rounded-full flex items-center justify-center shadow-md animate-pulse">
                  {wishlistCount > 99 ? '99+' : wishlistCount}
                </span>
              )}
            </button>

            {/* My Bookings Pill */}
            <Link
              to="/my-bookings"
              className="flex items-center gap-2 px-3.5 py-1.5 text-xs font-semibold text-gray-200 hover:text-[#FFC21A] bg-[#142B4E] hover:bg-[#1E3B68] rounded-full transition border border-gray-700/50 shadow-xs"
            >
              <CalendarCheck className="w-4 h-4 text-[#FFC21A]" />
              <span>My bookings</span>
            </Link>

            {/* Login / Logout Option */}
            {isAuthenticated ? (
              /* Direct Logout Button */
              <button
                onClick={handleLogout}
                className="flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-red-300 hover:text-white bg-red-950/40 hover:bg-red-600 rounded-full border border-red-800/40 transition shadow-xs cursor-pointer"
                title="Logout"
              >
                <LogOut className="w-3.5 h-3.5" />
                <span>Logout</span>
              </button>
            ) : (
              /* Direct Login Button */
              <Link
                to="/login"
                className="flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold text-[#0B1F3A] bg-[#FFC21A] hover:bg-[#E5AC0F] rounded-full shadow-sm hover:shadow transition"
              >
                <LogIn className="w-3.5 h-3.5" />
                <span>Login</span>
              </Link>
            )}
          </div>

          {/* Mobile Menu Actions: Wishlist Heart + Hamburger Button */}
          <div className="flex items-center lg:hidden gap-2">
            <button
              type="button"
              onClick={openWishlist}
              className="relative p-2 rounded-lg text-gray-300 hover:text-white hover:bg-[#142B4E] cursor-pointer"
              aria-label="Wishlist"
            >
              <Heart
                className={`w-5 h-5 ${wishlistCount > 0 ? 'text-red-500 fill-red-500' : 'text-gray-300'
                  }`}
              />
              {wishlistCount > 0 && (
                <span className="absolute top-0.5 right-0.5 min-w-[16px] h-[16px] px-1 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-xs">
                  {wishlistCount > 99 ? '99+' : wishlistCount}
                </span>
              )}
            </button>

            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="p-2 rounded-lg text-gray-300 hover:text-white hover:bg-[#142B4E] cursor-pointer"
              aria-label="Toggle mobile menu"
            >
              {mobileMenuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
            </button>
          </div>

        </div>
      </div>

      {/* Mobile Drawer Menu */}
      {mobileMenuOpen && (
        <div className="lg:hidden bg-[#071527] border-t border-[#142B4E] px-4 pt-4 pb-6 space-y-3 shadow-xl">
          <nav className="flex flex-col space-y-2">
            <NavLink
              to="/"
              onClick={handleHomeClick}
              className={({ isActive }) =>
                `px-3 py-2 rounded-lg text-sm font-semibold transition ${isActive ? 'bg-[#142B4E] text-[#FFC21A]' : 'text-gray-200 hover:bg-[#142B4E]'
                }`
              }
              end
            >
              Home
            </NavLink>

            <button
              type="button"
              onClick={() => scrollToSection('how-it-works')}
              className="text-left px-3 py-2 rounded-lg text-sm font-semibold text-gray-200 hover:bg-[#142B4E] hover:text-[#FFC21A] transition cursor-pointer"
            >
              How it works
            </button>

            <NavLink
              to="/about"
              onClick={() => setMobileMenuOpen(false)}
              className={({ isActive }) =>
                `px-3 py-2 rounded-lg text-sm font-semibold transition ${isActive ? 'bg-[#142B4E] text-[#FFC21A]' : 'text-gray-200 hover:bg-[#142B4E]'
                }`
              }
            >
              About us
            </NavLink>

            <NavLink
              to="/contact"
              onClick={() => setMobileMenuOpen(false)}
              className={({ isActive }) =>
                `px-3 py-2 rounded-lg text-sm font-semibold transition ${isActive ? 'bg-[#142B4E] text-[#FFC21A]' : 'text-gray-200 hover:bg-[#142B4E]'
                }`
              }
            >
              Contact
            </NavLink>
          </nav>

          <div className="pt-4 border-t border-gray-800 space-y-2">
            <button
              type="button"
              onClick={() => {
                setMobileMenuOpen(false)
                openWishlist()
              }}
              className="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-gray-200 hover:bg-[#142B4E] cursor-pointer"
            >
              <div className="flex items-center gap-2">
                <Heart className={`w-5 h-5 ${wishlistCount > 0 ? 'text-red-500 fill-red-500' : 'text-[#FFC21A]'}`} />
                <span>Wishlist (Favourites)</span>
              </div>
              {wishlistCount > 0 && (
                <span className="px-2 py-0.5 text-xs font-bold bg-red-500 text-white rounded-full">
                  {wishlistCount}
                </span>
              )}
            </button>

            <Link
              to="/my-bookings"
              onClick={() => setMobileMenuOpen(false)}
              className="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm text-gray-200 hover:bg-[#142B4E]"
            >
              <CalendarCheck className="w-5 h-5 text-[#FFC21A]" />
              <span>My bookings</span>
            </Link>

            {isAuthenticated ? (
              <button
                onClick={handleLogout}
                className="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm text-red-400 hover:bg-red-950/40 font-medium text-left cursor-pointer"
              >
                <LogOut className="w-5 h-5" />
                <span>Logout</span>
              </button>
            ) : (
              <div className="pt-2">
                <Link
                  to="/login"
                  onClick={() => setMobileMenuOpen(false)}
                  className="flex items-center justify-center gap-2 w-full py-2.5 bg-[#FFC21A] text-[#0B1F3A] font-bold rounded-lg hover:bg-[#E5AC0F] transition"
                >
                  <LogIn className="w-4 h-4" />
                  <span>Login</span>
                </Link>
              </div>
            )}
          </div>
        </div>
      )}
    </header>
  )
}
