import React, { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import {
  Car,
  Bike,
  MapPin,
  Calendar,
  Clock,
  Search,
} from 'lucide-react'
import toast from 'react-hot-toast'
import { ALL_INDIAN_CITIES } from '../data/citiesData'

export default function FloatingSearchWidget({ onSearch }) {
  const navigate = useNavigate()

  // Tab 1 & 2: Vehicle Type ('car' | 'bike')
  const [vehicleType, setVehicleType] = useState('car')
  // Tab 3 & 4: Driver Mode ('with_driver' | 'without_driver')
  const [driverMode, setDriverMode] = useState('with_driver')

  // Search Fields - Empty by default ("Select city")
  const [pickupCity, setPickupCity] = useState('')
  const [dropCity, setDropCity] = useState('')

  const todayStr = () => {
    const d = new Date()
    const y = d.getFullYear()
    const m = String(d.getMonth() + 1).padStart(2, '0')
    const day = String(d.getDate()).padStart(2, '0')
    return `${y}-${m}-${day}`
  }

  const [pickupDate, setPickupDate] = useState(() => {
    const d = new Date()
    d.setDate(d.getDate() + 1)
    const y = d.getFullYear()
    const m = String(d.getMonth() + 1).padStart(2, '0')
    const day = String(d.getDate()).padStart(2, '0')
    return `${y}-${m}-${day}`
  })
  const [pickupTime, setPickupTime] = useState('10:00 AM')

  const timeOptions = [
    '06:00 AM',
    '07:00 AM',
    '08:00 AM',
    '09:00 AM',
    '10:00 AM',
    '11:00 AM',
    '12:00 PM',
    '01:00 PM',
    '02:00 PM',
    '03:00 PM',
    '04:00 PM',
    '05:00 PM',
    '06:00 PM',
    '07:00 PM',
    '08:00 PM',
    '09:00 PM',
    '10:00 PM',
  ]

  const handleSearch = (e) => {
    e.preventDefault()

    if (!pickupCity) {
      toast.error('Please select a pickup city')
      return
    }

    const cityMatch = pickupCity
    localStorage.setItem('selected_city', cityMatch)

    const searchData = {
      vehicleType,
      driverMode,
      pickupCity,
      dropCity: dropCity || pickupCity,
      pickupLocation: pickupCity,
      dropLocation: dropCity || pickupCity,
      pickupDate,
      pickupTime,
      city: cityMatch,
    }

    if (onSearch) {
      onSearch(searchData)
    } else {
      const params = new URLSearchParams({
        type: vehicleType,
        driver: driverMode,
        city: cityMatch,
        pickup: pickupCity,
        drop: dropCity || pickupCity,
        date: pickupDate,
        time: pickupTime,
      }).toString()
      navigate(`/vehicles?${params}`)
    }
  }

  return (
    <div className="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 select-none">
      {/* Floating Card Container */}
      <div className="bg-white rounded-[24px] sm:rounded-[28px] shadow-2xl border border-gray-100 overflow-hidden">

        {/* ========================================================
            TOP TABS ROW (Cars | Bikes)
           ======================================================== */}
        <div className="flex items-center bg-[#F8FAFC] border-b border-gray-100">
          {/* Tab 1: Cars */}
          <button
            type="button"
            onClick={() => setVehicleType('car')}
            className={`flex items-center gap-2 px-6 sm:px-8 py-3.5 sm:py-4 font-black text-xs sm:text-sm transition-all cursor-pointer ${vehicleType === 'car'
              ? 'bg-[#FF5E00] text-white shadow-md'
              : 'text-gray-600 hover:text-[#0B1F3A] hover:bg-gray-100'
              }`}
          >
            <Car className="w-4 h-4" />
            <span>Cars</span>
          </button>

          {/* Tab 2: Bikes */}
          <button
            type="button"
            onClick={() => setVehicleType('bike')}
            className={`flex items-center gap-2 px-6 sm:px-8 py-3.5 sm:py-4 font-black text-xs sm:text-sm transition-all cursor-pointer ${vehicleType === 'bike'
              ? 'bg-[#FF5E00] text-white shadow-md'
              : 'text-gray-600 hover:text-[#0B1F3A] hover:bg-gray-100'
              }`}
          >
            <Bike className="w-4 h-4" />
            <span>Bikes</span>
          </button>
        </div>

        {/* ========================================================
            SEARCH INPUTS ROW (Pickup | Drop | Date | Time | Search)
           ======================================================== */}
        <form onSubmit={handleSearch} className="p-4 sm:p-6 lg:p-7">
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 sm:gap-4 items-end">

            {/* Field 1: Pickup City */}
            <div className="lg:col-span-3">
              <label className="block text-[11px] sm:text-xs font-black text-gray-700 mb-1.5 uppercase tracking-wider">
                Pickup City
              </label>
              <div className="relative flex items-center border border-gray-200 rounded-xl px-3 py-2.5 bg-white hover:border-gray-300 focus-within:border-[#FF5E00] focus-within:ring-2 focus-within:ring-[#FF5E00]/20 transition">
                <MapPin className="w-4 h-4 text-[#FF5E00] shrink-0 mr-2" />
                <select
                  value={pickupCity}
                  onChange={(e) => setPickupCity(e.target.value)}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent cursor-pointer"
                >
                  <option value="">Select city</option>
                  {ALL_INDIAN_CITIES.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            {/* Field 2: Drop City */}
            <div className="lg:col-span-3">
              <label className="block text-[11px] sm:text-xs font-black text-gray-700 mb-1.5 uppercase tracking-wider">
                Drop City
              </label>
              <div className="relative flex items-center border border-gray-200 rounded-xl px-3 py-2.5 bg-white hover:border-gray-300 focus-within:border-[#FF5E00] focus-within:ring-2 focus-within:ring-[#FF5E00]/20 transition">
                <MapPin className="w-4 h-4 text-[#FF5E00] shrink-0 mr-2" />
                <select
                  value={dropCity}
                  onChange={(e) => setDropCity(e.target.value)}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent cursor-pointer"
                >
                  <option value="">Select city</option>
                  {ALL_INDIAN_CITIES.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            {/* Field 3: Pickup Date */}
            <div className="lg:col-span-2">
              <label className="block text-[11px] sm:text-xs font-black text-gray-700 mb-1.5 uppercase tracking-wider">
                Pickup Date
              </label>
              <div className="relative flex items-center border border-gray-200 rounded-xl px-3 py-2.5 bg-white hover:border-gray-300 focus-within:border-[#FF5E00] focus-within:ring-2 focus-within:ring-[#FF5E00]/20 transition">
                <Calendar className="w-4 h-4 text-[#FF5E00] shrink-0 mr-2" />
                <input
                  type="date"
                  value={pickupDate}
                  onChange={(e) => setPickupDate(e.target.value)}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent cursor-pointer"
                />
              </div>
            </div>

            {/* Field 4: Pickup Time */}
            <div className="lg:col-span-2">
              <label className="block text-[11px] sm:text-xs font-black text-gray-700 mb-1.5 uppercase tracking-wider">
                Pickup Time
              </label>
              <div className="relative flex items-center border border-gray-200 rounded-xl px-3 py-2.5 bg-white hover:border-gray-300 focus-within:border-[#FF5E00] focus-within:ring-2 focus-within:ring-[#FF5E00]/20 transition">
                <Clock className="w-4 h-4 text-[#FF5E00] shrink-0 mr-2" />
                <select
                  value={pickupTime}
                  onChange={(e) => setPickupTime(e.target.value)}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent cursor-pointer"
                >
                  {timeOptions.map((t) => (
                    <option key={t} value={t}>
                      {t}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            {/* Field 5: Search Button */}
            <div className="lg:col-span-2">
              <button
                type="submit"
                className="w-full h-[45px] bg-[#FF5E00] hover:bg-[#E05300] text-white font-black text-sm rounded-xl shadow-md hover:shadow-lg transition-all active:scale-[0.98] flex items-center justify-center gap-2 cursor-pointer"
              >
                <Search className="w-4 h-4 stroke-[3]" />
                <span>Search</span>
              </button>
            </div>

          </div>
        </form>

      </div>
    </div>
  )
}

