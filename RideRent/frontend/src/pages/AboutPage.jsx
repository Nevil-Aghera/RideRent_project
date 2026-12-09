import { Car, Bike, ShieldCheck, HeartHandshake, Award, Users, MapPin } from 'lucide-react'

export default function AboutPage() {
  return (
    <div className="bg-[#F5F7FA] min-h-screen py-12">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        {/* Hero Banner */}
        <div className="bg-[#0B1F3A] rounded-3xl p-8 sm:p-14 text-white relative overflow-hidden">
          <div className="relative z-10 max-w-2xl">
            <span className="text-xs uppercase font-bold tracking-widest text-[#FFC21A] bg-[#FFC21A]/10 px-3 py-1 rounded-full border border-[#FFC21A]/20">
              OUR MISSION &amp; STORY
            </span>
            <h1 className="text-3xl sm:text-5xl font-black mt-4 mb-4 tracking-tight">
              Driving Freedom Across Gujarat &amp; Mumbai
            </h1>
            <p className="text-gray-300 text-sm sm:text-base leading-relaxed">
              RideRent was built with a singular obsession: to give travelers, commuters, and road-trippers instantaneous, hourly access to verified cars and bikes without restrictive daily lock-ins or hidden deposit traps.
            </p>
          </div>

          <div className="absolute right-0 bottom-0 opacity-10 translate-x-12 translate-y-12">
            <Car className="w-96 h-96 text-white" />
          </div>
        </div>

        {/* Stats Row */}
        <div className="grid grid-cols-2 sm:grid-cols-4 gap-6">
          <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <span className="text-3xl font-black text-[#1E6FE0]">10+</span>
            <p className="text-xs font-semibold text-gray-500 mt-1">Prime Hub Locations</p>
          </div>
          <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <span className="text-3xl font-black text-[#FFC21A]">50,000+</span>
            <p className="text-xs font-semibold text-gray-500 mt-1">Hours Driven</p>
          </div>
          <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <span className="text-3xl font-black text-[#0B1F3A]">99.8%</span>
            <p className="text-xs font-semibold text-gray-500 mt-1">Customer Satisfaction</p>
          </div>
          <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <span className="text-3xl font-black text-green-600">24/7</span>
            <p className="text-xs font-semibold text-gray-500 mt-1">Live Roadside Assistance</p>
          </div>
        </div>

        {/* Core Values */}
        <div className="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-gray-100">
          <h2 className="text-2xl font-black text-[#0B1F3A] mb-8 text-center">
            What Sets RideRent Apart
          </h2>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div className="space-y-3">
              <div className="w-12 h-12 rounded-xl bg-amber-50 text-[#FFC21A] flex items-center justify-center">
                <Award className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-[#0B1F3A]">Hourly Transparency</h3>
              <p className="text-xs text-gray-600 leading-relaxed">
                Why pay for 24 hours when you only need a quick 3-hour city errand? Our transparent hourly meter charges exactly for the duration you ride.
              </p>
            </div>

            <div className="space-y-3">
              <div className="w-12 h-12 rounded-xl bg-blue-50 text-[#1E6FE0] flex items-center justify-center">
                <ShieldCheck className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-[#0B1F3A]">Certified Fleet Safety</h3>
              <p className="text-xs text-gray-600 leading-relaxed">
                Every car and bike undergoes multi-point technical inspections, brake assessments, and interior sanitization between bookings.
              </p>
            </div>

            <div className="space-y-3">
              <div className="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                <HeartHandshake className="w-6 h-6" />
              </div>
              <h3 className="text-lg font-bold text-[#0B1F3A]">Zero Deposit Hassles</h3>
              <p className="text-xs text-gray-600 leading-relaxed">
                We believe in mutual trust. With verified digital identity, you can rent and drive without locking massive security funds.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  )
}
