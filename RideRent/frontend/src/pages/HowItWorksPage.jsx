import React from 'react'
import { Link } from 'react-router-dom'
import {
  Search,
  MapPin,
  FileCheck2,
  KeyRound,
  ShieldCheck,
  CheckCircle2,
  Clock,
  Car,
  Bike,
  Sparkles,
  ArrowRight,
  Headphones,
} from 'lucide-react'

export default function HowItWorksPage() {
  const steps = [
    {
      num: '01',
      title: 'Find Your Perfect Ride',
      subtitle: 'Browse Cars, Bikes & Activas',
      desc: 'Choose from verified hatchbacks, sedans, SUVs, motorcycles, or electric Activas across Rajkot, Ahmedabad, Surat, Vadodara, and more.',
      icon: Search,
    },
    {
      num: '02',
      title: 'Pick Location & Schedule',
      subtitle: 'Prime Hubs or Doorstep Handover',
      desc: 'Select from major airport bays, central railway stations, or ring road branches. Need ultimate convenience? We deliver right to your doorstep.',
      icon: MapPin,
    },
    {
      num: '03',
      title: 'Instant Verification',
      subtitle: 'Zero Hassle Digital KYC',
      desc: 'Upload your valid Driving Licence and Aadhaar card for Self-Drive rentals. Prefer chauffeur service? Zero licence or deposit required!',
      icon: FileCheck2,
    },
    {
      num: '04',
      title: 'Drive Your Freedom',
      subtitle: 'Sanitized & Fully Inspected',
      desc: 'Receive the sanitized vehicle key with transparent hourly fuel levels. Enjoy 24/7 roadside support and instant automated security refund on return.',
      icon: KeyRound,
    },
  ]

  const benefits = [
    {
      title: 'Transparent Hourly Billing',
      desc: 'Pay strictly for the hours you need without mandatory full-day locks.',
    },
    {
      title: '25-Point Sanitized Safety',
      desc: 'Every vehicle undergoes multi-point maintenance check before handover.',
    },
    {
      title: 'Zero Deposit Options',
      desc: 'Chauffeur bookings require ₹0 security deposit. Self-drive deposit is 100% refundable.',
    },
    {
      title: 'Free Cancellation',
      desc: 'Cancel up to 6 hours before pickup for an instant 100% full refund.',
    },
  ]

  return (
    <div className="bg-[#F5F7FA] min-h-screen py-12 sm:py-16 text-[#0B1F3A]">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        {/* Hero Banner */}
        <div className="bg-[#0B1F3A] rounded-3xl p-8 sm:p-14 text-white relative overflow-hidden shadow-xl">
          <div className="relative z-10 max-w-2xl">
            <span className="text-xs uppercase font-extrabold tracking-widest text-[#FFC21A] bg-[#FFC21A]/10 px-3.5 py-1.5 rounded-full border border-[#FFC21A]/30">
              SIMPLE &amp; TRANSPARENT
            </span>
            <h1 className="text-3xl sm:text-5xl font-black mt-4 mb-4 tracking-tight leading-tight">
              How RideRent <span className="text-[#FFC21A]">Works</span>
            </h1>
            <p className="text-gray-300 text-sm sm:text-base leading-relaxed">
              Renting a car, motorcycle, or scooty should take minutes, not hours. Follow our 4 easy steps to get behind the wheel.
            </p>
          </div>

          <div className="absolute right-0 bottom-0 opacity-10 translate-x-12 translate-y-12 pointer-events-none">
            <Car className="w-96 h-96 text-white" />
          </div>
        </div>

        {/* 4 Steps Grid */}
        <div>
          <div className="text-center max-w-2xl mx-auto mb-10">
            <span className="text-xs font-black uppercase tracking-wider text-[#FFC21A]">Step-by-step Guide</span>
            <h2 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] mt-1">
              Your Journey in 4 Simple Steps
            </h2>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {steps.map((step) => {
              const StepIcon = step.icon
              return (
                <div
                  key={step.num}
                  className="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative group"
                >
                  <div>
                    <div className="flex items-center justify-between mb-5">
                      <span className="text-3xl font-black text-gray-200 group-hover:text-[#FFC21A] transition-colors">
                        {step.num}
                      </span>
                      <div className="w-12 h-12 rounded-xl bg-amber-50 text-[#FFC21A] flex items-center justify-center">
                        <StepIcon className="w-6 h-6" />
                      </div>
                    </div>

                    <h3 className="text-lg font-bold text-[#0B1F3A] mb-1">
                      {step.title}
                    </h3>
                    <p className="text-xs font-semibold text-[#1E6FE0] mb-2.5">
                      {step.subtitle}
                    </p>
                    <p className="text-xs text-gray-500 leading-relaxed">
                      {step.desc}
                    </p>
                  </div>
                </div>
              )
            })}
          </div>
        </div>

        {/* Benefits Grid */}
        <div className="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-gray-100">
          <div className="text-center max-w-xl mx-auto mb-10">
            <h2 className="text-2xl sm:text-3xl font-black text-[#0B1F3A]">
              Why RideRent is Different
            </h2>
            <p className="text-xs sm:text-sm text-gray-500 mt-2">
              Enjoy complete peace of mind with our core guarantees on every rental.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {benefits.map((b, idx) => (
              <div key={idx} className="flex items-start gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                <div className="w-8 h-8 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 mt-0.5 font-bold">
                  <CheckCircle2 className="w-4 h-4" />
                </div>
                <div>
                  <h4 className="text-sm font-bold text-[#0B1F3A] mb-1">{b.title}</h4>
                  <p className="text-xs text-gray-500 leading-relaxed">{b.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Bottom CTA */}
        <div className="bg-gradient-to-r from-[#0B1F3A] to-[#142B4E] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div>
            <h3 className="text-2xl font-black">Ready to hit the road?</h3>
            <p className="text-xs sm:text-sm text-gray-300 mt-1">
              Select your city and find the best ride waiting for you today.
            </p>
          </div>

          <div className="flex items-center gap-3 shrink-0">
            <Link
              to="/"
              className="px-6 py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-sm rounded-xl transition shadow active:scale-95 flex items-center gap-2"
            >
              <span>Book Your Ride</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
            <Link
              to="/vehicles"
              className="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-sm rounded-xl transition"
            >
              Explore Fleet
            </Link>
          </div>
        </div>

      </div>
    </div>
  )
}
