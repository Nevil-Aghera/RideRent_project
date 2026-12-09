import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { Car, User, Mail, Phone, Lock, AlertCircle, ArrowRight, Eye, EyeOff } from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import toast from 'react-hot-toast'

export default function RegisterPage() {
  const { register } = useAuth()
  const navigate = useNavigate()

  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
  })
  const [showPassword, setShowPassword] = useState(false)
  const [loading, setLoading] = useState(false)
  const [errors, setErrors] = useState({})
  const [errorMessage, setErrorMessage] = useState(null)

  const handleChange = (e) => {
    setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }))
    if (errors[e.target.name]) {
      setErrors((prev) => ({ ...prev, [e.target.name]: null }))
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})
    setErrorMessage(null)

    // Client-side validations
    const fieldErrors = {}
    if (!formData.name.trim()) fieldErrors.name = 'Full name is required'
    if (!formData.email.trim()) fieldErrors.email = 'Email address is required'
    if (!formData.phone.trim()) fieldErrors.phone = 'Phone number is required'
    if (formData.password.length < 6) {
      fieldErrors.password = 'Password must be at least 6 characters'
    }
    if (formData.password !== formData.password_confirmation) {
      fieldErrors.password_confirmation = 'Passwords do not match'
    }

    if (Object.keys(fieldErrors).length > 0) {
      setErrors(fieldErrors)
      return
    }

    setLoading(true)

    try {
      const newUser = await register(
        formData.name,
        formData.email,
        formData.password,
        formData.password_confirmation,
        formData.phone
      )
      toast.success(`Account created! Welcome, ${newUser.name}`)
      navigate('/', { replace: true })
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data?.errors || {})
        setErrorMessage(err.response.data?.message || 'Validation failed. Please check the inputs.')
      } else {
        setErrorMessage(
          err.response?.data?.message || 'Registration failed. Please try again later.'
        )
      }
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-[90vh] bg-[#EDF2F7] flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
      {/* Split Card Container matching design - Generous "Moto Box" */}
      <div className="max-w-5xl w-full bg-white rounded-3xl sm:rounded-[32px] shadow-2xl border border-gray-100 p-5 sm:p-7 md:p-8 flex flex-col md:flex-row items-stretch gap-6 md:gap-10">
        
        {/* Left Side: Car and Bike Ride Image Banner */}
        <div className="md:w-1/2 w-full rounded-2xl sm:rounded-[24px] overflow-hidden relative shadow-inner min-h-[280px] md:min-h-[560px] bg-[#0E2448] flex items-center justify-center">
          <img
            src="/images/auth-banner.jpg?v=10"
            alt="Drive Your Journey With RideRent"
            className="w-full h-full object-cover object-center"
          />
        </div>

        {/* Right Side: Sign Up Form */}
        <div className="md:w-1/2 w-full flex flex-col justify-center px-1 sm:px-4 py-2">
          
          {/* Official Brand Logo Header */}
          <div className="text-center mb-4">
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
            <h2 className="text-2xl font-black text-[#0B1F3A] mt-2">Create Your Account</h2>
            <p className="text-xs text-gray-400 mt-1">
              Join RideRent to start renting verified cars and bikes instantly
            </p>
          </div>

          {/* Global Error Banner */}
          {errorMessage && (
            <div className="p-3 bg-red-50 border border-red-200 rounded-xl mb-4 flex items-start gap-2 text-xs text-red-700">
              <AlertCircle className="w-4 h-4 text-red-500 shrink-0 mt-0.5" />
              <span>{errorMessage}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-3">
            
            {/* Full Name */}
            <div>
              <label className="block text-xs font-semibold text-gray-500 mb-1">
                Full Name
              </label>
              <div className="relative">
                <input
                  type="text"
                  name="name"
                  value={formData.name}
                  onChange={handleChange}
                  placeholder="John Doe"
                  className={`w-full bg-white pl-4 pr-10 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.name
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                <User className="w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>
              {errors.name && (
                <p className="text-xs text-red-600 mt-0.5">{errors.name}</p>
              )}
            </div>

            {/* Email Address */}
            <div>
              <label className="block text-xs font-semibold text-gray-500 mb-1">
                Email Address
              </label>
              <div className="relative">
                <input
                  type="email"
                  name="email"
                  value={formData.email}
                  onChange={handleChange}
                  placeholder="john@example.com"
                  className={`w-full bg-white pl-4 pr-10 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.email
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                <Mail className="w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>
              {errors.email && (
                <p className="text-xs text-red-600 mt-0.5">{errors.email}</p>
              )}
            </div>

            {/* Phone */}
            <div>
              <label className="block text-xs font-semibold text-gray-500 mb-1">
                Phone Number
              </label>
              <div className="relative">
                <input
                  type="tel"
                  name="phone"
                  value={formData.phone}
                  onChange={handleChange}
                  placeholder="9876543210"
                  className={`w-full bg-white pl-4 pr-10 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.phone
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                <Phone className="w-4 h-4 text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>
              {errors.phone && (
                <p className="text-xs text-red-600 mt-0.5">{errors.phone}</p>
              )}
            </div>

            {/* Password & Confirm Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1">
                  Password
                </label>
                <div className="relative">
                  <input
                    type={showPassword ? 'text' : 'password'}
                    name="password"
                    value={formData.password}
                    onChange={handleChange}
                    placeholder="Min. 6 chars"
                    className={`w-full bg-white pl-3.5 pr-9 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                      errors.password
                        ? 'border-red-400 focus:ring-red-400'
                        : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                    }`}
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword(!showPassword)}
                    className="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition cursor-pointer"
                  >
                    {showPassword ? <EyeOff className="w-3.5 h-3.5 text-[#4353FF]" /> : <Eye className="w-3.5 h-3.5" />}
                  </button>
                </div>
                {errors.password && (
                  <p className="text-xs text-red-600 mt-0.5">{errors.password}</p>
                )}
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1">
                  Confirm Password
                </label>
                <input
                  type={showPassword ? 'text' : 'password'}
                  name="password_confirmation"
                  value={formData.password_confirmation}
                  onChange={handleChange}
                  placeholder="Repeat password"
                  className={`w-full bg-white px-3.5 py-2.5 text-xs sm:text-sm rounded-xl border transition focus:outline-none focus:ring-2 ${
                    errors.password_confirmation
                      ? 'border-red-400 focus:ring-red-400'
                      : 'border-gray-200 focus:border-[#4353FF] focus:ring-[#4353FF]/20'
                  }`}
                />
                {errors.password_confirmation && (
                  <p className="text-xs text-red-600 mt-0.5">{errors.password_confirmation}</p>
                )}
              </div>
            </div>

            {/* Sign Up Button */}
            <button
              type="submit"
              disabled={loading}
              className="w-full mt-3 py-3 bg-[#4353FF] hover:bg-[#3442E8] active:scale-[0.99] text-white font-black text-sm rounded-xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
            >
              {loading ? (
                <div className="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" />
              ) : (
                <>
                  <span>Create Account</span>
                  <ArrowRight className="w-4 h-4" />
                </>
              )}
            </button>
          </form>

          {/* Login Link */}
          <p className="text-center text-xs text-gray-500 mt-4">
            Already have an account?{' '}
            <Link to="/login" className="font-bold text-[#4353FF] hover:underline">
              Sign In
            </Link>
          </p>

        </div>

      </div>
    </div>
  )
}
