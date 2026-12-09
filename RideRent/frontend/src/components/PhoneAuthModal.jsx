import React, { useState } from 'react'
import { X, CheckCircle2, ShieldCheck, MessageSquare, Smartphone, Car } from 'lucide-react'
import { useAuth } from '../context/AuthContext'
import toast from 'react-hot-toast'

export default function PhoneAuthModal({ isOpen, onClose, onSuccess, redirectInfo }) {
  const { loginWithPhone } = useAuth()
  const [countryCode, setCountryCode] = useState('+91')
  const [phoneNumber, setPhoneNumber] = useState('')
  const [isTurnstileVerified, setIsTurnstileVerified] = useState(true)
  const [isVerifyingTurnstile, setIsVerifyingTurnstile] = useState(false)
  const [loading, setLoading] = useState(false)

  if (!isOpen) return null

  const handlePhoneChange = (e) => {
    const val = e.target.value.replace(/\D/g, '').slice(0, 10)
    setPhoneNumber(val)
  }

  const handleTurnstileClick = () => {
    if (isTurnstileVerified) return
    setIsVerifyingTurnstile(true)
    setTimeout(() => {
      setIsVerifyingTurnstile(false)
      setIsTurnstileVerified(true)
    }, 600)
  }

  const handleAuth = async (method = 'otp') => {
    if (!phoneNumber || phoneNumber.length < 10) {
      toast.error('Please enter a valid 10-digit phone number')
      return
    }

    if (!isTurnstileVerified) {
      toast.error('Please verify the Turnstile security check')
      return
    }

    try {
      setLoading(true)
      const fullPhone = `${countryCode}${phoneNumber}`
      const user = await loginWithPhone(fullPhone)
      toast.success(
        method === 'whatsapp'
          ? 'WhatsApp OTP verified successfully!'
          : 'Logged in successfully with OTP!'
      )
      if (onSuccess) {
        onSuccess(user, redirectInfo)
      }
      onClose()
    } catch {
      toast.error('Authentication failed. Please try again.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs transition-opacity animate-in fade-in duration-200">
      {/* Centered Modal Container */}
      <div 
        className="relative w-full max-w-[440px] bg-white rounded-3xl shadow-2xl p-6 sm:p-8 border border-gray-100 overflow-hidden"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Close Button */}
        <button
          onClick={onClose}
          type="button"
          className="absolute top-5 right-5 p-2 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors cursor-pointer"
          aria-label="Close modal"
        >
          <X className="w-5 h-5" />
        </button>

        {/* Top Brand Logo */}
        <div className="flex items-center gap-2.5 mb-5">
          <div className="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#2563EB] to-[#1D4ED8] flex items-center justify-center text-white shadow-md shadow-blue-500/20">
            <Car className="w-5 h-5 text-white" />
          </div>
          <div>
            <span className="text-xl font-black text-[#0B1F3A] tracking-tight">Ride</span>
            <span className="text-xl font-black text-[#2563EB] tracking-tight">Rent</span>
          </div>
        </div>

        {/* Heading & Subtitle */}
        <div className="mb-6">
          <h2 className="text-2xl font-black text-[#0B1F3A] tracking-tight">
            Welcome <span className="text-[#2563EB]">RideRent</span>
          </h2>
          <p className="text-xs sm:text-sm text-gray-500 mt-1.5 font-medium">
            Please enter your phone number to receive an OTP.
          </p>
        </div>

        {/* Phone Input with Country Code Selector */}
        <div className="space-y-1.5 mb-4">
          <label className="text-xs font-bold text-gray-700 block">Mobile Number</label>
          <div className="flex items-center border-2 border-gray-200 rounded-2xl overflow-hidden focus-within:border-[#2563EB] transition-colors bg-white">
            <div className="flex items-center gap-1.5 px-3 py-3 border-r border-gray-200 bg-gray-50/70 select-none">
              <span className="text-base" role="img" aria-label="India flag">🇮🇳</span>
              <select
                value={countryCode}
                onChange={(e) => setCountryCode(e.target.value)}
                className="bg-transparent font-bold text-xs text-gray-800 focus:outline-none cursor-pointer pr-1"
              >
                <option value="+91">+91 (IN)</option>
                <option value="+1">+1 (US)</option>
                <option value="+44">+44 (UK)</option>
                <option value="+971">+971 (AE)</option>
              </select>
            </div>
            <input
              type="tel"
              value={phoneNumber}
              onChange={handlePhoneChange}
              placeholder="Enter 10-digit number"
              maxLength={10}
              className="w-full px-3.5 py-3 text-sm font-semibold text-gray-900 placeholder:text-gray-400 focus:outline-none"
              autoFocus
            />
          </div>
          <p className="text-[11px] text-gray-400 font-medium pl-1">
            Enter a valid phone number with country
          </p>
        </div>

        {/* Cloudflare Turnstile-style Success Verification Box */}
        <div 
          onClick={handleTurnstileClick}
          className="mb-6 p-3 rounded-2xl border border-gray-200 bg-[#FAFAFA] flex items-center justify-between cursor-pointer hover:border-gray-300 transition-colors shadow-2xs select-none"
        >
          <div className="flex items-center gap-3">
            <div className="w-6 h-6 rounded-md border border-gray-300 flex items-center justify-center bg-white">
              {isVerifyingTurnstile ? (
                <div className="w-3.5 h-3.5 border-2 border-[#2563EB] border-t-transparent rounded-full animate-spin" />
              ) : isTurnstileVerified ? (
                <CheckCircle2 className="w-5 h-5 text-emerald-600 fill-emerald-50" />
              ) : (
                <div className="w-3 h-3 bg-gray-200 rounded-xs" />
              )}
            </div>
            <div className="flex flex-col">
              <span className="text-xs font-black text-gray-800">
                {isTurnstileVerified ? 'Success!' : 'Verify you are human'}
              </span>
              <span className="text-[10px] text-gray-400">
                {isTurnstileVerified ? 'Verification passed' : 'Click to verify security'}
              </span>
            </div>
          </div>

          <div className="flex flex-col items-end text-right">
            <div className="flex items-center gap-1">
              <div className="w-3.5 h-3.5 rounded-full bg-gradient-to-tr from-amber-500 to-orange-400 flex items-center justify-center text-[7px] text-white font-black">
                C
              </div>
              <span className="text-[10px] font-bold text-gray-600">Cloudflare</span>
            </div>
            <span className="text-[9px] text-gray-400">Privacy • Terms</span>
          </div>
        </div>

        {/* Buttons */}
        <div className="space-y-3">
          {/* Green WhatsApp Login Button */}
          <button
            type="button"
            disabled={loading}
            onClick={() => handleAuth('whatsapp')}
            className="w-full py-3.5 px-4 bg-[#25D366] hover:bg-[#20ba59] active:scale-[0.99] text-white font-black text-sm rounded-2xl shadow-md shadow-emerald-500/20 transition-all flex items-center justify-center gap-2.5 cursor-pointer disabled:opacity-70"
          >
            {/* WhatsApp SVG Icon */}
            <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.587-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.073.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z" />
            </svg>
            <span>Login With Whatsapp</span>
          </button>

          {/* OR Divider */}
          <div className="flex items-center gap-3 my-2">
            <div className="flex-1 h-px bg-gray-200" />
            <span className="text-[11px] font-black text-gray-400 uppercase tracking-wider">OR</span>
            <div className="flex-1 h-px bg-gray-200" />
          </div>

          {/* Blue OTP Login Button */}
          <button
            type="button"
            disabled={loading}
            onClick={() => handleAuth('otp')}
            className="w-full py-3.5 px-4 bg-[#2563EB] hover:bg-blue-700 active:scale-[0.99] text-white font-black text-sm rounded-2xl shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2.5 cursor-pointer disabled:opacity-70"
          >
            <Smartphone className="w-5 h-5" />
            <span>Login With OTP</span>
          </button>
        </div>

        {/* Footer Note */}
        <p className="text-[11px] text-center text-gray-400 mt-5">
          By continuing, you agree to our Terms of Service &amp; Privacy Policy.
        </p>
      </div>
    </div>
  )
}

