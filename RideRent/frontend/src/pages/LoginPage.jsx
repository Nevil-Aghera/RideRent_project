import { useState, useEffect } from 'react'
import { Link, useNavigate, useLocation } from 'react-router-dom'
import { Car, Mail, Lock, AlertCircle, ArrowRight, Shield, User, Eye, EyeOff } from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import toast from 'react-hot-toast'
import GoogleAccountChooserModal from '../components/GoogleAccountChooserModal'

export default function LoginPage() {
  const { login, loginWithGoogle } = useAuth()
  const navigate = useNavigate()
  const location = useLocation()

  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [showPassword, setShowPassword] = useState(false)
  const [rememberMe, setRememberMe] = useState(true)
  const [loading, setLoading] = useState(false)
  const [errors, setErrors] = useState({})
  const [errorMessage, setErrorMessage] = useState(null)
  const [googleModalOpen, setGoogleModalOpen] = useState(false)

  const from = location.state?.from
    ? typeof location.state.from === 'string'
      ? location.state.from
      : (location.state.from.pathname || '/') + (location.state.from.search || '')
    : null

  useEffect(() => {
    const hasSession = Boolean(
      localStorage.getItem('riderent_user') ||
      localStorage.getItem('riderent_token')
    )
    if (hasSession) {
      navigate(from || '/', { replace: true })
    }
  }, [navigate, from])

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})
    setErrorMessage(null)

    // Basic inline validation
    const fieldErrors = {}
    if (!email) fieldErrors.email = 'Email or username is required'
    if (!password) fieldErrors.password = 'Password is required'
    if (Object.keys(fieldErrors).length > 0) {
      setErrors(fieldErrors)
      return
    }

    setLoading(true)

    try {
      const loggedUser = await login(email, password)
      toast.success(`Welcome back, ${loggedUser.name}!`)

      if (from) {
        navigate(from, { replace: true })
      } else if (loggedUser.role === 'admin') {
        navigate('/admin', { replace: true })
      } else {
        navigate('/', { replace: true })
      }
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data?.errors || {})
        setErrorMessage(err.response.data?.message || 'Validation failed')
      } else if (err.response?.status === 401) {
        setErrorMessage(err.response.data?.message || 'Invalid email or password')
      } else {
        setErrorMessage('Unable to connect to server. Please ensure backend is running.')
      }
    } finally {
      setLoading(false)
    }
  }

  const fillCredentials = (demoEmail, demoPassword) => {
    setEmail(demoEmail)
    setPassword(demoPassword)
    setErrors({})
    setErrorMessage(null)
  }

  const handleGoogleSelect = async (account) => {
    try {
      const loggedUser = await loginWithGoogle({
        email: account.email,
        name: account.name,
        role: account.role || 'customer',
      })
      toast.success(`Signed in as ${loggedUser.name}!`)
      setGoogleModalOpen(false)

      if (from) {
        navigate(from, { replace: true })
      } else if (loggedUser.role === 'admin') {
        navigate('/admin', { replace: true })
      } else {
        navigate('/', { replace: true })
      }
    } catch (err) {
      toast.error('Failed to sign in with Google account.')
    }
  }

  const handleSocialClick = (provider) => {
    if (provider === 'Google') {
      setGoogleModalOpen(true)
      return
    }
    toast.success(`Signing in with ${provider}...`)
  }

  return (
    <div className="min-h-[88vh] bg-[#EDF2F7] flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
      {/* Split Card Container matching design - Generous "Moto Box" */}
      <div className="max-w-5xl w-full bg-white rounded-3xl sm:rounded-[32px] shadow-2xl border border-gray-100 p-5 sm:p-7 md:p-8 flex flex-col md:flex-row items-stretch gap-6 md:gap-10">
        
        {/* Left Side: Car and Bike Ride Image Banner */}
        <div className="md:w-1/2 w-full rounded-2xl sm:rounded-[24px] overflow-hidden relative shadow-inner min-h-[280px] md:min-h-[540px] bg-[#0E2448] flex items-center justify-center">
          <img
            src="/images/auth-banner.jpg?v=10"
            alt="Drive Your Journey With RideRent"
            className="w-full h-full object-cover object-center"
          />
        </div>

        {/* Right Side: Sign In Form */}
        <div className="md:w-1/2 w-full flex flex-col justify-center px-1 sm:px-4 py-2">
          
          {/* Official Brand Logo Header */}
          <div className="text-center mb-5">
            <Link to="/" className="inline-flex items-center gap-3 mb-2 focus:outline-none transition-transform hover:scale-105">
              <div className="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#FFC21A] to-[#FFD566] flex items-center justify-center shadow-md shadow-[#FFC21A]/25">
                <Car className="w-6 h-6 text-[#0B1F3A]" />
              </div>
              <div className="flex flex-col text-left">
                <div className="flex items-baseline">
                  <span className="text-2xl sm:text-[26px] font-black text-[#0B1F3A] tracking-tight">Ride</span>
                  <span className="text-2xl sm:text-[26px] font-black text-[#FFC21A] tracking-tight">Rent</span>
                </div>
                <span className="text-[10px] uppercase font-bold tracking-widest text-gray-400 -mt-1">
                  Drive Your Freedom
                </span>
              </div>
            </Link>
            <h2 className="text-2xl font-black text-[#0B1F3A] mt-2">
              Sign In to your account
            </h2>
            <p className="text-xs text-gray-400 mt-1">
              Enter your details to proceed further
            </p>
          </div>

          {/* Global Error Banner */}
          {errorMessage && (
            <div className="p-3 bg-red-50 border border-red-200 rounded-xl mb-4 flex items-start gap-2 text-xs text-red-700">
              <AlertCircle className="w-4 h-4 text-red-500 shrink-0 mt-0.5" />
              <span>{errorMessage}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4">
            
            {/* Email / Username Field */}
            <div>
              <label className="block text-xs font-semibold text-gray-500 mb-1">
                Enter email
              </label>
              <div className="relative">
                <input
                  type="text"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  placeholder="Enter email"
                  className={`w-full bg-white pl-4 pr-10 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.email
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                <User className="w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>
              {errors.email && (
                <p className="text-xs text-red-600 mt-1">{errors.email}</p>
              )}
            </div>

            {/* Password Field with Eye Toggle */}
            <div>
              <label className="block text-xs font-semibold text-gray-500 mb-1">
                Enter password
              </label>
              <div className="relative">
                <input
                  type={showPassword ? 'text' : 'password'}
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="Enter password"
                  className={`w-full bg-white pl-4 pr-11 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.password
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  title={showPassword ? 'Hide password' : 'Show password'}
                  className="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition cursor-pointer"
                >
                  {showPassword ? (
                    <EyeOff className="w-4 h-4 text-[#4353FF]" />
                  ) : (
                    <Eye className="w-4 h-4" />
                  )}
                </button>
              </div>
              {errors.password && (
                <p className="text-xs text-red-600 mt-1">{errors.password}</p>
              )}
            </div>

            {/* Remember Me & Recover Password */}
            <div className="flex items-center justify-between text-xs pt-0.5">
              <label className="flex items-center gap-2 text-gray-600 font-medium cursor-pointer select-none">
                <input
                  type="checkbox"
                  checked={rememberMe}
                  onChange={(e) => setRememberMe(e.target.checked)}
                  className="w-3.5 h-3.5 rounded text-[#4353FF] focus:ring-[#4353FF] border-gray-300 cursor-pointer"
                />
                <span>Remember me</span>
              </label>
              <button
                type="button"
                onClick={() => toast('Password recovery email link sent!')}
                className="font-semibold text-[#4353FF] hover:underline cursor-pointer"
              >
                Recover Password
              </button>
            </div>

            {/* Sign In Button */}
            <button
              type="submit"
              disabled={loading}
              className="w-full mt-2 py-3 bg-[#4353FF] hover:bg-[#3442E8] active:scale-[0.99] text-white font-black text-sm rounded-xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
            >
              {loading ? (
                <div className="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" />
              ) : (
                <span>Sign In</span>
              )}
            </button>
          </form>

          {/* "Or" Divider */}
          <div className="relative my-4">
            <div className="absolute inset-0 flex items-center">
              <div className="w-full border-t border-gray-200" />
            </div>
            <div className="relative flex justify-center text-xs">
              <span className="px-3 bg-white text-gray-400 font-medium">Or</span>
            </div>
          </div>

          {/* Social Sign-in Options matching design */}
          <div className="space-y-2">
            {/* Google */}
            <button
              type="button"
              onClick={() => handleSocialClick('Google')}
              className="w-full py-2 px-3 bg-white hover:bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 flex items-center justify-center gap-2.5 transition shadow-2xs cursor-pointer"
            >
              <svg className="w-4 h-4" viewBox="0 0 24 24">
                <path
                  fill="#4285F4"
                  d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                />
                <path
                  fill="#34A853"
                  d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                />
                <path
                  fill="#FBBC05"
                  d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                />
                <path
                  fill="#EA4335"
                  d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                />
              </svg>
              <span>Sign In with Google</span>
            </button>
          </div>

          {/* Register Link */}
          <p className="text-center text-xs text-gray-500 mt-5">
            Don't have an account?{' '}
            <Link to="/register" className="font-bold text-[#4353FF] hover:underline">
              Register for free
            </Link>
          </p>

        </div>

      </div>

      {/* Google Account Chooser Modal */}
      <GoogleAccountChooserModal
        isOpen={googleModalOpen}
        onClose={() => setGoogleModalOpen(false)}
        onSelectAccount={handleGoogleSelect}
      />
    </div>
  )
}
