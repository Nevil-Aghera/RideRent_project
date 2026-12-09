import React, { useState } from 'react'
import { X, UserPlus, Check, ArrowRight } from 'lucide-react'

// Curated accounts for Google Chooser
const DEFAULT_GOOGLE_ACCOUNTS = [
  {
    id: 'nevil',
    name: 'Nevil Aghera',
    email: 'nevilaghera@gmail.com',
    initial: 'N',
    color: 'bg-purple-600',
    role: 'customer',
  },
  {
    id: 'customer',
    name: 'RideRent Customer',
    email: 'customer@gmail.com',
    initial: 'R',
    color: 'bg-emerald-600',
    role: 'customer',
  },
  {
    id: 'admin',
    name: 'RideRent Admin',
    email: 'admin@riderent.com',
    initial: 'A',
    color: 'bg-blue-600',
    role: 'admin',
    badge: 'Admin Access',
  },
]

export default function GoogleAccountChooserModal({ isOpen, onClose, onSelectAccount }) {
  const [selectedId, setSelectedId] = useState(null)
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [showCustomInput, setShowCustomInput] = useState(false)
  const [customName, setCustomName] = useState('')
  const [customEmail, setCustomEmail] = useState('')
  const [customError, setCustomError] = useState('')

  if (!isOpen) return null

  const handlePickAccount = async (account) => {
    setSelectedId(account.id)
    setIsSubmitting(true)
    setTimeout(async () => {
      try {
        await onSelectAccount(account)
      } finally {
        setIsSubmitting(false)
        setSelectedId(null)
      }
    }, 600)
  }

  const handleCustomSubmit = (e) => {
    e.preventDefault()
    setCustomError('')
    if (!customEmail.trim() || !customEmail.includes('@')) {
      setCustomError('Please enter a valid Google email address')
      return
    }
    const resolvedName = customName.trim() || customEmail.split('@')[0]
    const customAccount = {
      id: 'custom_' + Date.now(),
      name: resolvedName,
      email: customEmail.trim().toLowerCase(),
      initial: resolvedName.charAt(0).toUpperCase(),
      color: 'bg-indigo-600',
      role: customEmail.includes('admin') ? 'admin' : 'customer',
    }
    handlePickAccount(customAccount)
  }

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs animate-fade-in">
      <div className="bg-white w-full max-w-md rounded-[28px] shadow-2xl border border-gray-100 overflow-hidden relative transition-all animate-scale-up">
        
        {/* Close Button */}
        <button
          type="button"
          onClick={onClose}
          disabled={isSubmitting}
          className="absolute right-4 top-4 w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition cursor-pointer"
        >
          <X className="w-5 h-5" />
        </button>

        {/* Modal Header */}
        <div className="p-6 sm:p-7 text-center border-b border-gray-100">
          {/* Google 4-Color Logo */}
          <div className="w-10 h-10 mx-auto mb-2 flex items-center justify-center">
            <svg className="w-8 h-8" viewBox="0 0 24 24">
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
          </div>

          <h3 className="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
            Choose an account
          </h3>
          <p className="text-xs sm:text-sm text-gray-500 mt-1">
            to continue to <span className="font-bold text-[#4353FF]">RideRent</span>
          </p>
        </div>

        {/* Account List */}
        <div className="p-3 sm:p-4 max-h-[360px] overflow-y-auto divide-y divide-gray-100">
          {DEFAULT_GOOGLE_ACCOUNTS.map((acc) => {
            const isSelected = selectedId === acc.id
            return (
              <button
                key={acc.id}
                type="button"
                disabled={isSubmitting}
                onClick={() => handlePickAccount(acc)}
                className={`w-full flex items-center justify-between p-3.5 sm:p-4 rounded-2xl hover:bg-gray-50 active:bg-gray-100 text-left transition cursor-pointer group ${
                  isSelected ? 'bg-blue-50/70 border border-blue-200' : ''
                }`}
              >
                <div className="flex items-center gap-3.5 truncate">
                  {/* Avatar with initial */}
                  <div
                    className={`w-10 h-10 rounded-full ${acc.color} text-white font-black text-sm flex items-center justify-center shrink-0 shadow-sm`}
                  >
                    {acc.initial}
                  </div>
                  {/* Account name & email */}
                  <div className="truncate">
                    <div className="flex items-center gap-2">
                      <span className="text-sm font-bold text-gray-900 truncate">
                        {acc.name}
                      </span>
                      {acc.badge && (
                        <span className="text-[10px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-blue-100 text-blue-700">
                          {acc.badge}
                        </span>
                      )}
                    </div>
                    <span className="text-xs text-gray-500 truncate block">
                      {acc.email}
                    </span>
                  </div>
                </div>

                {/* Right Arrow or Spinner */}
                <div className="shrink-0 ml-2">
                  {isSelected && isSubmitting ? (
                    <div className="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin" />
                  ) : (
                    <ArrowRight className="w-4 h-4 text-gray-300 group-hover:text-gray-700 group-hover:translate-x-0.5 transition-all" />
                  )}
                </div>
              </button>
            )
          })}

          {/* "+ Use another account" option */}
          {!showCustomInput ? (
            <button
              type="button"
              disabled={isSubmitting}
              onClick={() => setShowCustomInput(true)}
              className="w-full flex items-center gap-3.5 p-3.5 sm:p-4 rounded-2xl hover:bg-gray-50 text-left text-gray-700 hover:text-blue-600 transition cursor-pointer"
            >
              <div className="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center shrink-0">
                <UserPlus className="w-5 h-5 text-gray-600" />
              </div>
              <span className="text-sm font-semibold">Use another account</span>
            </button>
          ) : (
            <form onSubmit={handleCustomSubmit} className="p-3 bg-gray-50 rounded-2xl space-y-2.5 mt-2">
              <span className="text-xs font-bold text-gray-700 block">
                Enter your Google Account:
              </span>
              <input
                type="text"
                placeholder="Full Name (optional)"
                value={customName}
                onChange={(e) => setCustomName(e.target.value)}
                className="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#4353FF]"
              />
              <input
                type="email"
                placeholder="you@gmail.com"
                value={customEmail}
                onChange={(e) => setCustomEmail(e.target.value)}
                className="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#4353FF]"
              />
              {customError && <p className="text-[11px] text-red-600">{customError}</p>}
              <div className="flex items-center justify-end gap-2 pt-1">
                <button
                  type="button"
                  onClick={() => setShowCustomInput(false)}
                  className="px-3 py-1.5 text-xs text-gray-600 hover:text-gray-900 font-semibold"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="px-4 py-1.5 bg-[#4353FF] text-white text-xs font-bold rounded-lg shadow-sm hover:bg-[#3442E8] transition"
                >
                  {isSubmitting ? 'Signing in...' : 'Sign In with this ID'}
                </button>
              </div>
            </form>
          )}
        </div>

        {/* Footer Privacy Disclaimer */}
        <div className="p-4 sm:p-5 bg-gray-50 border-t border-gray-100 text-[11px] text-gray-500 leading-relaxed">
          To continue, Google will share your name, email address, language preference, and profile picture with RideRent. Before using this app, review RideRent&apos;s privacy policy and terms of service.
        </div>

      </div>
    </div>
  )
}

