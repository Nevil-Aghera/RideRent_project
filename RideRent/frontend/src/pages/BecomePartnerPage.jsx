import React, { useState } from 'react'
import { Link } from 'react-router-dom'
import {
  ShieldCheck,
  TrendingUp,
  Clock,
  Car,
  Bike,
  CheckCircle2,
  Users,
  BadgePercent,
  PhoneCall,
  Phone,
  Sparkles,
} from 'lucide-react'
import toast from 'react-hot-toast'
import { TOP_CITIES_LIST } from '../components/TopIndianCities'

export default function BecomePartnerPage() {
  const [formData, setFormData] = useState({
    name: '',
    phone: '',
    city: 'Delhi',
    vehicleType: 'Car',
    vehicleModel: '',
    regNumber: '',
  })
  const [submitted, setSubmitted] = useState(false)
  const [loading, setLoading] = useState(false)

  const handleSubmit = (e) => {
    e.preventDefault()
    if (!formData.name.trim() || !formData.phone.trim() || !formData.vehicleModel.trim()) {
      toast.error('Please fill in all required fields.')
      return
    }

    setLoading(true)
    setTimeout(() => {
      setLoading(false)
      setSubmitted(true)
      toast.success('Application submitted successfully! Our partner manager will call you within 2 hours.')
    }, 800)
  }

  const resetForm = () => {
    setFormData({
      name: '',
      phone: '',
      city: 'Delhi',
      vehicleType: 'Car',
      vehicleModel: '',
      regNumber: '',
    })
    setSubmitted(false)
  }

  return (
    <div className="min-h-screen bg-[#F8FAFC] text-[#0B1F3A]">
      
      {/* Hero Header */}
      <section className="bg-[#0B1F3A] text-white py-16 sm:py-20 relative overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-r from-blue-900/30 to-amber-500/10 pointer-events-none" />
        <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
          <span className="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#142B4E] text-[#FFC21A] text-xs font-bold uppercase tracking-wider mb-4 border border-[#1E3B68]">
            <Sparkles className="w-3.5 h-3.5" />
            RideRent Fleet Partnership Program
          </span>
          <h1 className="text-3xl sm:text-5xl font-black tracking-tight leading-tight max-w-3xl mx-auto">
            Monetize Your Vehicles &amp; Earn Up To <span className="text-[#FFC21A]">₹45,000/Month</span>
          </h1>
          <p className="text-gray-300 text-sm sm:text-base mt-4 max-w-2xl mx-auto">
            Turn your idle cars and bikes into a reliable, passive revenue stream. Complete commercial insurance coverage, verified drivers, and zero onboarding fees.
          </p>
        </div>
      </section>

      {/* Main Grid: Benefits + Application Form */}
      <section className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
          
          {/* Left Column: Benefits & Features (7 cols) */}
          <div className="lg:col-span-7 space-y-8">
            <div>
              <span className="text-xs font-black text-[#2563EB] uppercase tracking-wider">
                Why Partner With RideRent
              </span>
              <h2 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-1 tracking-tight">
                Complete Peace of Mind For Fleet Owners
              </h2>
              <p className="text-sm text-gray-600 mt-2">
                We handle marketing, customer verification, maintenance scheduling, and doorstep handovers so you can sit back and collect weekly payouts.
              </p>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              {[
                {
                  icon: TrendingUp,
                  title: 'Guaranteed Payouts',
                  desc: 'Weekly direct deposits straight into your bank account with complete trip telemetry and earnings breakdown.',
                },
                {
                  icon: ShieldCheck,
                  title: 'Zero Liability Insurance',
                  desc: 'Comprehensive bumper-to-bumper commercial insurance with 24/7 roadside assistance coverage.',
                },
                {
                  icon: Users,
                  title: '100% KYC Verified Renters',
                  desc: 'Government ID verification, driving licence validation, and automated background checks on every renter.',
                },
                {
                  icon: Clock,
                  title: 'Flexible Availability',
                  desc: 'Choose when your vehicle is available for rent. Keep it for personal trips anytime with one-click blackout dates.',
                },
                {
                  icon: BadgePercent,
                  title: 'Zero Onboarding Cost',
                  desc: 'Free GPS device installation and onboarding inspection by certified automotive specialists.',
                },
                {
                  icon: PhoneCall,
                  title: 'Dedicated Partner Manager',
                  desc: 'Direct priority assistance via WhatsApp and dedicated support line for all fleet maintenance needs.',
                },
              ].map((b, i) => {
                const Icon = b.icon
                return (
                  <div
                    key={i}
                    className="p-5 rounded-2xl bg-white border border-gray-200/80 shadow-xs hover:shadow-md transition"
                  >
                    <div className="w-10 h-10 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center mb-3">
                      <Icon className="w-5 h-5" />
                    </div>
                    <h3 className="font-bold text-sm text-[#0B1F3A]">{b.title}</h3>
                    <p className="text-xs text-gray-500 mt-1 leading-relaxed">{b.desc}</p>
                  </div>
                )
              })}
            </div>

            {/* Testimonial Quote */}
            <div className="p-5 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 flex items-center gap-4">
              <div className="w-12 h-12 rounded-full bg-[#2563EB] text-white flex items-center justify-center font-black text-lg shrink-0 shadow-sm">
                RP
              </div>
              <div>
                <p className="text-xs text-gray-700 italic font-medium">
                  "I listed 2 Swift cars and 3 Activas on RideRent in Gurgaon. I make ₹65,000 every single month like clockwork without dealing with renter calls."
                </p>
                <span className="text-[11px] font-bold text-[#0B1F3A] block mt-1">
                  — Rajesh Patel, Fleet Partner since 2024
                </span>
              </div>
            </div>
          </div>

          {/* Right Column: Application Form (5 cols) */}
          <div className="lg:col-span-5">
            <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-100 sticky top-28">
              {submitted ? (
                <div className="text-center py-8 space-y-4">
                  <div className="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto shadow-sm">
                    <CheckCircle2 className="w-8 h-8" />
                  </div>
                  <h3 className="text-2xl font-black text-[#0B1F3A]">Application Received!</h3>
                  <p className="text-xs text-gray-600 leading-relaxed max-w-sm mx-auto">
                    Thank you <strong className="text-[#0B1F3A]">{formData.name}</strong>. Our city partner representative will contact you at <strong className="text-[#0B1F3A]">{formData.phone}</strong> for free vehicle inspection.
                  </p>
                  <button
                    type="button"
                    onClick={resetForm}
                    className="px-6 py-2.5 bg-[#0B1F3A] hover:bg-[#142B4E] text-white font-bold text-xs rounded-xl transition cursor-pointer"
                  >
                    Submit Another Vehicle
                  </button>
                </div>
              ) : (
                <form onSubmit={handleSubmit} className="space-y-4">
                  <div>
                    <span className="text-[10px] font-black uppercase text-[#2563EB] tracking-wider block">
                      Quick Onboarding
                    </span>
                    <h3 className="text-xl font-black text-[#0B1F3A]">Apply as a Fleet Partner</h3>
                    <p className="text-xs text-gray-500 mt-0.5">
                      Takes 60 seconds. Our local team conducts doorstep inspection.
                    </p>
                  </div>

                  {/* Name */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">
                      Full Name <span className="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      required
                      placeholder="e.g. Ramesh Sharma"
                      value={formData.name}
                      onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-gray-50/50"
                    />
                  </div>

                  {/* Phone */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">
                      Phone Number (WhatsApp) <span className="text-red-500">*</span>
                    </label>
                    <div className="flex items-center border border-gray-200 rounded-xl px-3.5 py-2.5 bg-gray-50/50 focus-within:ring-2 focus-within:ring-[#2563EB] focus-within:bg-white transition">
                      <Phone className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                      <span className="text-xs font-bold text-gray-400 mr-2 select-none">+91</span>
                      <input
                        type="tel"
                        required
                        placeholder="Enter phone number"
                        maxLength={10}
                        value={formData.phone}
                        onChange={(e) => setFormData({ ...formData, phone: e.target.value.replace(/\D/g, '').slice(0, 10) })}
                        className="w-full text-xs font-semibold text-gray-800 bg-transparent focus:outline-none"
                      />
                    </div>
                  </div>

                  {/* City */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">
                      City of Operation <span className="text-red-500">*</span>
                    </label>
                    <select
                      value={formData.city}
                      onChange={(e) => setFormData({ ...formData, city: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-white cursor-pointer"
                    >
                      {TOP_CITIES_LIST.map((c) => (
                        <option key={c.slug} value={c.name}>
                          {c.name}
                        </option>
                      ))}
                      <option value="Other">Other City</option>
                    </select>
                  </div>

                  {/* Vehicle Type (Car / Bike / Both) */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1.5">
                      Vehicle Category <span className="text-red-500">*</span>
                    </label>
                    <div className="grid grid-cols-3 gap-2">
                      {[
                        { id: 'Car', label: 'Car', icon: Car },
                        { id: 'Bike', label: 'Bike', icon: Bike },
                        { id: 'Both', label: 'Both / Fleet', icon: Sparkles },
                      ].map((t) => {
                        const Icon = t.icon
                        const isSel = formData.vehicleType === t.id
                        return (
                          <button
                            key={t.id}
                            type="button"
                            onClick={() => setFormData({ ...formData, vehicleType: t.id })}
                            className={`flex flex-col items-center justify-center p-2.5 rounded-xl border text-xs font-bold transition cursor-pointer ${
                              isSel
                                ? 'bg-blue-50 border-[#2563EB] text-[#2563EB] shadow-2xs'
                                : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300'
                            }`}
                          >
                            <Icon className="w-4 h-4 mb-1" />
                            <span>{t.label}</span>
                          </button>
                        )
                      })}
                    </div>
                  </div>

                  {/* Vehicle Model */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">
                      Vehicle Model &amp; Year <span className="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      required
                      placeholder="e.g. Maruti Suzuki Swift 2023 / Activa 6G"
                      value={formData.vehicleModel}
                      onChange={(e) => setFormData({ ...formData, vehicleModel: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-gray-50/50"
                    />
                  </div>

                  {/* Registration Number */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1">
                      Vehicle Number (Optional)
                    </label>
                    <input
                      type="text"
                      placeholder="e.g. DL 01 AB 1234"
                      value={formData.regNumber}
                      onChange={(e) => setFormData({ ...formData, regNumber: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#2563EB] bg-gray-50/50 uppercase"
                    />
                  </div>

                  {/* Submit Button */}
                  <button
                    type="submit"
                    disabled={loading}
                    className="w-full py-3 bg-[#2563EB] hover:bg-blue-700 active:scale-98 text-white font-black text-xs sm:text-sm rounded-xl transition shadow-md cursor-pointer disabled:opacity-50"
                  >
                    {loading ? 'Submitting Application...' : 'Submit Partner Application'}
                  </button>

                  <p className="text-[10px] text-gray-400 text-center leading-tight">
                    By submitting, you agree to RideRent's platform terms and commercial fleet sharing guidelines.
                  </p>
                </form>
              )}
            </div>
          </div>

        </div>
      </section>

    </div>
  )
}

