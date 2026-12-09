import React, { useState, useEffect, useMemo, useRef } from 'react'
import { useNavigate } from 'react-router-dom'
import {
  MapPin,
  Calendar,
  Clock,
  Search,
  Car,
  Bike,
  Zap,
  Users,
  Fuel,
  Gauge,
  Check,
  ChevronDown,
  AlertCircle,
  Sparkles,
  Heart,
  Navigation,
  ArrowRight,
} from 'lucide-react'
import api, { resolveImageUrl } from '../api'
import {
  CITY_PICKUP_HUBS,
  getCityHubs,
  getVehicleHourlyPrice,
  getVehicleDailyPrice,
} from '../data/vehicleCatalog'
import { useWishlist } from '../context/WishlistContext'
import toast from 'react-hot-toast'
import { getSortedCities, ALL_INDIAN_CITIES } from '../data/citiesData'

export default function BookYourRideSection({
  cities: propCities = [],
  cityData: propCityData = [],
  initialCity = '',
  onViewDetails,
}) {
  const navigate = useNavigate()
  const { isWishlisted, toggleWishlist } = useWishlist()
  const resultsRef = useRef(null)

  // Local helper to format Date to YYYY-MM-DD
  const formatToday = () => {
    const d = new Date()
    const year = d.getFullYear()
    const month = String(d.getMonth() + 1).padStart(2, '0')
    const day = String(d.getDate()).padStart(2, '0')
    return `${year}-${month}-${day}`
  }

  // Local helper to format next hour HH:mm
  const formatNextHour = () => {
    const d = new Date()
    d.setHours(d.getHours() + 1, 0, 0, 0)
    const hours = String(d.getHours()).padStart(2, '0')
    const minutes = String(d.getMinutes()).padStart(2, '0')
    return `${hours}:${minutes}`
  }

  const todayStr = useMemo(() => formatToday(), [])

  // Booking Form State
  const [selectedCity, setSelectedCity] = useState(() => {
    const saved = typeof window !== 'undefined' ? localStorage.getItem('selected_city') : null
    return initialCity || saved || 'Rajkot'
  })
  const [pickupPoint, setPickupPoint] = useState('')
  const [dropPoint, setDropPoint] = useState('')
  const [pickupDate, setPickupDate] = useState(() => formatToday())
  const [pickupTime, setPickupTime] = useState(() => formatNextHour())

  // Validation errors
  const [errors, setErrors] = useState({})

  // 3 Selectable Categories: 'car' | 'bike' | 'activa'
  const [selectedCategory, setSelectedCategory] = useState('car')

  // Search execution and loading states
  const [isSearching, setIsSearching] = useState(false)
  const [searchPerformed, setSearchPerformed] = useState(false)

  // Vehicles state for this section
  const [categoryVehicles, setCategoryVehicles] = useState([])
  const [loadingVehicles, setLoadingVehicles] = useState(true)

  // Cities list from props or fallback (Sorted A to Z)
  const [citiesList, setCitiesList] = useState(propCities.length > 0 ? getSortedCities(propCities) : ALL_INDIAN_CITIES)
  const [cityDataList, setCityDataList] = useState(propCityData)

  // Sync cities if provided (Strictly A to Z)
  useEffect(() => {
    if (propCities.length > 0) {
      setCitiesList(getSortedCities(propCities))
    }
    if (propCityData.length > 0) {
      setCityDataList(propCityData)
    }
  }, [propCities, propCityData])

  // Sync selectedCity with initialCity if changed from Hero banner
  useEffect(() => {
    if (initialCity && initialCity !== selectedCity) {
      setSelectedCity(initialCity)
    }
  }, [initialCity])

  // Compute available pickup points for the currently selected city
  const pickupOptions = useMemo(() => {
    const dynamicCity = cityDataList.find(
      (c) => c.name?.toLowerCase() === selectedCity?.toLowerCase()
    )
    let list = []
    if (dynamicCity && Array.isArray(dynamicCity.areas) && dynamicCity.areas.length > 0) {
      list = dynamicCity.areas.map(
        (a) => (a.pickup_point ? `${a.name} (${a.pickup_point})` : a.name)
      )
    } else {
      list = getCityHubs(selectedCity)
    }

    if (!list.some((item) => item.toLowerCase().includes('doorstep'))) {
      list = [...list, 'Doorstep Delivery / Handover (+₹150)']
    }
    return list
  }, [selectedCity, cityDataList])

  // Compute available drop points for the city
  const dropOptions = useMemo(() => {
    return [
      'Same as Pickup Location',
      ...pickupOptions.filter((opt) => !opt.toLowerCase().includes('doorstep')),
      'Doorstep / Custom Address Drop (+₹150)',
    ]
  }, [pickupOptions])

  // Whenever city changes, update default pickup and drop points
  useEffect(() => {
    if (pickupOptions.length > 0) {
      setPickupPoint(pickupOptions[0])
      setDropPoint('Same as Pickup Location')
    }
    setErrors((prev) => ({ ...prev, city: '', pickupPoint: '', dropPoint: '' }))
  }, [selectedCity, pickupOptions])

  // Helper to fetch vehicles for the selected city and category from Laravel API
  const fetchVehicles = async (city, category, pickupDt = null) => {
    setLoadingVehicles(true)
    try {
      const params = {
        city: city || selectedCity,
        category: category || selectedCategory,
        all: 1,
      }
      if (pickupDt) {
        params.pickup_datetime = pickupDt
      }

      const res = await api.get('/vehicles', { params })
      const list = Array.isArray(res.data?.data)
        ? res.data.data
        : Array.isArray(res.data)
          ? res.data
          : []

      setCategoryVehicles(list)
    } catch (err) {
      console.error('Failed to fetch vehicles for Book Your Ride section:', err)
      toast.error('Unable to refresh live vehicle availability.')
    } finally {
      setLoadingVehicles(false)
      setIsSearching(false)
    }
  }

  // Initial and reactive fetch when selectedCity or selectedCategory changes
  useEffect(() => {
    fetchVehicles(selectedCity, selectedCategory)
  }, [selectedCity, selectedCategory])

  // Category card metadata definitions with verified photos & descriptions
  const categories = [
    {
      id: 'car',
      title: 'Cars',
      badge: 'Self-Drive & Chauffeur',
      image: '/images/vehicles/hyundai-creta.jpg',
      icon: Car,
      description: 'Hatchbacks, Sedans & SUVs for family trips, outstation tours and luxury travel.',
      tag: '5-7 Seater • AC',
    },
    {
      id: 'bike',
      title: 'Bikes',
      badge: 'Geared Motorcycles',
      image: '/images/vehicles/yamaha-mt-15.jpg',
      icon: Bike,
      description: 'Cruisers, street bikes & sports motorcycles for swift commuting & highway rides.',
      tag: '150cc - 400cc',
    },
    {
      id: 'activa',
      title: 'Activa / Scooty',
      badge: 'Gearless & EV Scooters',
      image: '/images/vehicles/honda-activa.jpg',
      icon: Zap,
      description: 'Fuel-efficient & electric gearless scooters for effortless city rides & errands.',
      tag: 'Automatic • EV / Petrol',
    },
  ]

  // Form Validation logic
  const validateForm = () => {
    const newErrors = {}

    if (!selectedCity || selectedCity.trim() === '') {
      newErrors.city = 'Please select a city'
    }
    if (!pickupPoint || pickupPoint.trim() === '') {
      newErrors.pickupPoint = 'Please enter or select pickup location'
    }
    if (!dropPoint || dropPoint.trim() === '') {
      newErrors.dropPoint = 'Please enter or select destination'
    }
    if (!pickupDate || pickupDate.trim() === '') {
      newErrors.pickupDate = 'Please select a pickup date'
    }
    if (!pickupTime || pickupTime.trim() === '') {
      newErrors.pickupTime = 'Please select a pickup time'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  // Handle Search Ride button click
  const handleSearchRide = (e) => {
    e.preventDefault()

    if (!validateForm()) {
      toast.error('Please fill in all booking fields before searching.')
      return
    }

    setIsSearching(true)
    setSearchPerformed(true)
    localStorage.setItem('selected_city', selectedCity)

    const fullPickupIso = `${pickupDate}T${pickupTime}:00`

    // Fetch matching available vehicles from backend API
    fetchVehicles(selectedCity, selectedCategory, fullPickupIso)

    // Smooth scroll down to results
    setTimeout(() => {
      resultsRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' })
    }, 150)
  }

  // Handle Category selection
  const handleSelectCategory = (catId) => {
    setSelectedCategory(catId)
    setErrors((prev) => ({ ...prev, category: '' }))
  }

  // Handle Book Now click on a vehicle card
  const handleBookVehicle = (v) => {
    const finalDrop = dropPoint === 'Same as Pickup Location' ? pickupPoint : dropPoint
    const fullPickup = `${pickupDate}T${pickupTime}`

    const dropD = new Date(`${pickupDate}T${pickupTime}`)
    dropD.setDate(dropD.getDate() + 1)
    const pad = (n) => String(n).padStart(2, '0')
    const fullDropoff = `${dropD.getFullYear()}-${pad(dropD.getMonth() + 1)}-${pad(dropD.getDate())}T${pad(dropD.getHours())}:${pad(dropD.getMinutes())}`

    localStorage.setItem('selected_city', selectedCity)

    const queryParams = new URLSearchParams({
      city: selectedCity,
      hub: pickupPoint,
      location: pickupPoint,
      drop: finalDrop,
      date: pickupDate,
      time: pickupTime,
      pickup: fullPickup,
      dropoff: fullDropoff,
    })

    navigate(`/book/${v.id}?${queryParams.toString()}`)
  }

  // Active category object
  const activeCategoryObj = categories.find((c) => c.id === selectedCategory) || categories[0]

  return (
    <section className="py-16 sm:py-20 bg-[#F5F7FA] relative overflow-hidden" id="book-your-ride-section">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {/* ========================================================
            1. SECTION TITLE & HEADER
           ======================================================== */}
        <div className="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
          <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFC21A]/20 border border-[#FFC21A]/40 text-[#0B1F3A] font-extrabold text-xs uppercase tracking-wider mb-3">
            <Sparkles className="w-3.5 h-3.5 text-[#FFC21A]" />
            <span>Fast &amp; Easy Booking</span>
          </div>

          <h2 className="text-3xl sm:text-4xl lg:text-5xl font-black text-[#0B1F3A] tracking-tight leading-tight mb-3">
            Book Your <span className="text-[#1E6FE0]">Ride</span>
          </h2>

          <p className="text-sm sm:text-base text-gray-600 font-medium">
            Select your city, pickup point, destination, and schedule to discover available verified cars, bikes, and scooties in real time.
          </p>
        </div>

        {/* ========================================================
            2. "BOOK YOUR RIDE" FORM CARD (6 Fields)
           ======================================================== */}
        <div className="bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-gray-100 p-6 sm:p-8 lg:p-10 mb-14 transition-all">
          <form onSubmit={handleSearchRide} noValidate>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 sm:gap-5 items-start">

              {/* 1. City Dropdown */}
              <div className="flex flex-col">
                <label className="flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                  <MapPin className="w-4 h-4 text-[#FFC21A] shrink-0" />
                  <span>City</span>
                </label>
                <div className="relative">
                  <select
                    value={selectedCity}
                    onChange={(e) => {
                      const val = e.target.value
                      setSelectedCity(val)
                      localStorage.setItem('selected_city', val)
                    }}
                    className={`w-full h-12 bg-gray-50/80 hover:bg-gray-50 font-semibold text-sm text-[#0B1F3A] px-3.5 pr-8 rounded-xl border ${errors.city ? 'border-red-500 ring-1 ring-red-400' : 'border-gray-200 hover:border-gray-300'
                      } focus:border-[#1E6FE0] focus:ring-2 focus:ring-[#1E6FE0]/20 focus:bg-white outline-none transition cursor-pointer appearance-none`}
                  >
                    {citiesList.map((cityName) => (
                      <option key={cityName} value={cityName}>
                        {cityName}
                      </option>
                    ))}
                  </select>
                  <ChevronDown className="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                </div>
                {errors.city && (
                  <span className="text-[11px] text-red-500 font-semibold mt-1 flex items-center gap-1">
                    <AlertCircle className="w-3 h-3" /> {errors.city}
                  </span>
                )}
              </div>

              {/* 2. Pickup Point (Select / Custom Entry with Datalist) */}
              <div className="flex flex-col">
                <label className="flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                  <MapPin className="w-4 h-4 text-[#1E6FE0] shrink-0" />
                  <span>Pickup Point</span>
                </label>
                <div className="relative">
                  <input
                    type="text"
                    list="pickup-points-datalist"
                    value={pickupPoint}
                    onChange={(e) => {
                      setPickupPoint(e.target.value)
                      if (errors.pickupPoint) setErrors((prev) => ({ ...prev, pickupPoint: '' }))
                    }}
                    placeholder="Enter or select pickup"
                    className={`w-full h-12 bg-gray-50/80 hover:bg-gray-50 font-semibold text-sm text-[#0B1F3A] px-3.5 pr-8 rounded-xl border ${errors.pickupPoint ? 'border-red-500 ring-1 ring-red-400' : 'border-gray-200 hover:border-gray-300'
                      } focus:border-[#1E6FE0] focus:ring-2 focus:ring-[#1E6FE0]/20 focus:bg-white outline-none transition`}
                  />
                  <ChevronDown className="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <datalist id="pickup-points-datalist">
                    {pickupOptions.map((opt, i) => (
                      <option key={`pick-${i}`} value={opt} />
                    ))}
                  </datalist>
                </div>
                {errors.pickupPoint && (
                  <span className="text-[11px] text-red-500 font-semibold mt-1 flex items-center gap-1">
                    <AlertCircle className="w-3 h-3" /> {errors.pickupPoint}
                  </span>
                )}
              </div>

              {/* 3. Drop Point (Select / Custom Entry with Datalist) */}
              <div className="flex flex-col">
                <label className="flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                  <Navigation className="w-4 h-4 text-[#10B981] shrink-0" />
                  <span>Drop Point</span>
                </label>
                <div className="relative">
                  <input
                    type="text"
                    list="drop-points-datalist"
                    value={dropPoint}
                    onChange={(e) => {
                      setDropPoint(e.target.value)
                      if (errors.dropPoint) setErrors((prev) => ({ ...prev, dropPoint: '' }))
                    }}
                    placeholder="Enter destination"
                    className={`w-full h-12 bg-gray-50/80 hover:bg-gray-50 font-semibold text-sm text-[#0B1F3A] px-3.5 pr-8 rounded-xl border ${errors.dropPoint ? 'border-red-500 ring-1 ring-red-400' : 'border-gray-200 hover:border-gray-300'
                      } focus:border-[#1E6FE0] focus:ring-2 focus:ring-[#1E6FE0]/20 focus:bg-white outline-none transition`}
                  />
                  <ChevronDown className="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <datalist id="drop-points-datalist">
                    {dropOptions.map((opt, i) => (
                      <option key={`drop-${i}`} value={opt} />
                    ))}
                  </datalist>
                </div>
                {errors.dropPoint && (
                  <span className="text-[11px] text-red-500 font-semibold mt-1 flex items-center gap-1">
                    <AlertCircle className="w-3 h-3" /> {errors.dropPoint}
                  </span>
                )}
              </div>

              {/* 4. Pickup Date */}
              <div className="flex flex-col">
                <label className="flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                  <Calendar className="w-4 h-4 text-[#FFC21A] shrink-0" />
                  <span>Pickup Date</span>
                </label>
                <div className="relative">
                  <input
                    type="date"
                    min={todayStr}
                    value={pickupDate}
                    onChange={(e) => {
                      setPickupDate(e.target.value)
                      if (errors.pickupDate) setErrors((prev) => ({ ...prev, pickupDate: '' }))
                    }}
                    className={`w-full h-12 bg-gray-50/80 hover:bg-gray-50 font-semibold text-sm text-[#0B1F3A] px-3.5 rounded-xl border ${errors.pickupDate ? 'border-red-500 ring-1 ring-red-400' : 'border-gray-200 hover:border-gray-300'
                      } focus:border-[#1E6FE0] focus:ring-2 focus:ring-[#1E6FE0]/20 focus:bg-white outline-none transition cursor-pointer`}
                  />
                </div>
                {errors.pickupDate && (
                  <span className="text-[11px] text-red-500 font-semibold mt-1 flex items-center gap-1">
                    <AlertCircle className="w-3 h-3" /> {errors.pickupDate}
                  </span>
                )}
              </div>

              {/* 5. Pickup Time */}
              <div className="flex flex-col">
                <label className="flex items-center gap-1.5 text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-2">
                  <Clock className="w-4 h-4 text-[#FFC21A] shrink-0" />
                  <span>Pickup Time</span>
                </label>
                <div className="relative">
                  <input
                    type="time"
                    value={pickupTime}
                    onChange={(e) => {
                      setPickupTime(e.target.value)
                      if (errors.pickupTime) setErrors((prev) => ({ ...prev, pickupTime: '' }))
                    }}
                    className={`w-full h-12 bg-gray-50/80 hover:bg-gray-50 font-semibold text-sm text-[#0B1F3A] px-3.5 rounded-xl border ${errors.pickupTime ? 'border-red-500 ring-1 ring-red-400' : 'border-gray-200 hover:border-gray-300'
                      } focus:border-[#1E6FE0] focus:ring-2 focus:ring-[#1E6FE0]/20 focus:bg-white outline-none transition cursor-pointer`}
                  />
                </div>
                {errors.pickupTime && (
                  <span className="text-[11px] text-red-500 font-semibold mt-1 flex items-center gap-1">
                    <AlertCircle className="w-3 h-3" /> {errors.pickupTime}
                  </span>
                )}
              </div>

              {/* 6. Search Ride Button */}
              <div className="flex flex-col justify-end">
                <div className="hidden xl:block h-6 mb-2" />
                <button
                  type="submit"
                  disabled={isSearching}
                  className="w-full h-12 bg-[#FFC21A] hover:bg-[#E5AC0F] active:scale-[0.98] text-[#0B1F3A] font-black text-sm uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
                >
                  {isSearching ? (
                    <>
                      <div className="w-4 h-4 border-2 border-[#0B1F3A] border-t-transparent rounded-full animate-spin" />
                      <span>Searching...</span>
                    </>
                  ) : (
                    <>
                      <Search className="w-4.5 h-4.5 stroke-[2.5]" />
                      <span>Search Ride</span>
                    </>
                  )}
                </button>
              </div>

            </div>
          </form>
        </div>

        {/* ========================================================
            3. VEHICLE CATEGORIES (3 Selectable Cards)
           ======================================================== */}
        <div className="mb-12">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
              <p className="text-xs font-black uppercase tracking-wider text-[#FFC21A] mb-1">
                Select Vehicle Category
              </p>
              <h3 className="text-2xl font-black text-[#0B1F3A] tracking-tight">
                Choose Your Category
              </h3>
            </div>
            <p className="text-xs sm:text-sm text-gray-500 font-medium">
              Click any category below to instantly filter available rides in {selectedCity}
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {categories.map((cat) => {
              const isSelected = selectedCategory === cat.id
              const IconComponent = cat.icon

              return (
                <div
                  key={cat.id}
                  onClick={() => handleSelectCategory(cat.id)}
                  className={`relative bg-white rounded-2xl overflow-hidden cursor-pointer transition-all duration-300 border-2 ${isSelected
                    ? 'border-[#FFC21A] ring-4 ring-[#FFC21A]/25 shadow-xl -translate-y-1 bg-amber-50/15'
                    : 'border-gray-200/80 hover:border-gray-300 shadow-sm hover:shadow-md'
                    }`}
                >
                  {/* Category Image */}
                  <div className="h-44 sm:h-48 w-full bg-gray-100 overflow-hidden relative group">
                    <img
                      src={cat.image}
                      alt={cat.title}
                      className={`w-full h-full object-cover transition-transform duration-500 ${isSelected ? 'scale-105' : 'group-hover:scale-105'
                        }`}
                      onError={(e) => {
                        e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                      }}
                    />

                    {/* Gradient overlay for contrast */}
                    <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent" />

                    {/* Top Right: Selected Checkmark badge */}
                    {isSelected ? (
                      <div className="absolute top-3 right-3 bg-[#FFC21A] text-[#0B1F3A] px-2.5 py-1 rounded-full text-xs font-black flex items-center gap-1 shadow-md">
                        <Check className="w-3.5 h-3.5 stroke-[3]" />
                        <span>Selected</span>
                      </div>
                    ) : (
                      <div className="absolute top-3 right-3 bg-white/90 backdrop-blur-xs text-gray-600 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-xs">
                        Select
                      </div>
                    )}

                    {/* Bottom Left on Image: Category Badge */}
                    <div className="absolute bottom-3 left-3 text-white">
                      <span className="bg-[#0B1F3A]/80 backdrop-blur-xs text-[#FFC21A] text-[10px] font-black uppercase px-2 py-0.5 rounded tracking-wider">
                        {cat.badge}
                      </span>
                    </div>
                  </div>

                  {/* Category Body */}
                  <div className="p-5 flex flex-col justify-between">
                    <div>
                      <div className="flex items-center justify-between mb-2">
                        <div className="flex items-center gap-2">
                          <div
                            className={`w-8 h-8 rounded-lg flex items-center justify-center transition-colors ${isSelected ? 'bg-[#FFC21A] text-[#0B1F3A]' : 'bg-gray-100 text-gray-700'
                              }`}
                          >
                            <IconComponent className="w-4.5 h-4.5" />
                          </div>
                          <h4 className="text-xl font-black text-[#0B1F3A]">
                            {cat.title}
                          </h4>
                        </div>
                        <span className="text-xs text-gray-400 font-bold">
                          {cat.tag}
                        </span>
                      </div>

                      <p className="text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        {cat.description}
                      </p>
                    </div>

                    <div className="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between">
                      <span className={`text-xs font-bold ${isSelected ? 'text-[#1E6FE0]' : 'text-gray-500'}`}>
                        {isSelected ? `Showing ${cat.title}` : `Explore ${cat.title}`}
                      </span>
                      <span
                        className={`w-7 h-7 rounded-full flex items-center justify-center transition-all ${isSelected
                          ? 'bg-[#FFC21A] text-[#0B1F3A]'
                          : 'bg-gray-100 text-gray-400 group-hover:translate-x-1'
                          }`}
                      >
                        <ArrowRight className="w-3.5 h-3.5" />
                      </span>
                    </div>
                  </div>
                </div>
              )
            })}
          </div>
        </div>

        {/* ========================================================
            4. MATCHING VEHICLES DISPLAY GRID
           ======================================================== */}
        <div ref={resultsRef} className="scroll-mt-24">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8 pb-4 border-b border-gray-200">
            <div>
              <div className="flex items-center gap-2 mb-1">
                <span className="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#FFC21A] text-[#0B1F3A]">
                  Available in {selectedCity}
                </span>
                {searchPerformed && (
                  <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1E6FE0]">
                    Date: {pickupDate}
                  </span>
                )}
              </div>
              <h3 className="text-2xl sm:text-3xl font-black text-[#0B1F3A]">
                Available {activeCategoryObj.title}
              </h3>
            </div>

            <p className="text-sm font-bold text-gray-500">
              {loadingVehicles ? (
                'Checking fleet availability...'
              ) : (
                <span>
                  Showing <span className="text-[#0B1F3A] font-black">{categoryVehicles.length}</span> verified{' '}
                  {categoryVehicles.length === 1 ? 'ride' : 'rides'}
                </span>
              )}
            </p>
          </div>

          {/* Loading Skeleton */}
          {loadingVehicles ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
              {[1, 2, 3, 4].map((n) => (
                <div
                  key={n}
                  className="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm animate-pulse space-y-4"
                >
                  <div className="h-44 bg-gray-200 rounded-xl w-full" />
                  <div className="h-5 bg-gray-200 rounded w-3/4" />
                  <div className="h-4 bg-gray-100 rounded w-1/2" />
                  <div className="h-10 bg-gray-200 rounded-xl w-full" />
                </div>
              ))}
            </div>
          ) : categoryVehicles.length === 0 ? (
            /* Empty State */
            <div className="bg-white rounded-3xl border border-gray-200/80 p-10 sm:p-14 text-center max-w-2xl mx-auto shadow-sm my-6">
              <div className="w-16 h-16 rounded-full bg-amber-50 text-[#FFC21A] mx-auto flex items-center justify-center mb-4">
                <AlertCircle className="w-8 h-8 text-amber-500" />
              </div>
              <h4 className="text-xl sm:text-2xl font-black text-[#0B1F3A] mb-2">
                No {activeCategoryObj.title} Available
              </h4>
              <p className="text-sm text-gray-600 mb-6 leading-relaxed">
                We couldn't find any {activeCategoryObj.title.toLowerCase()} in{' '}
                <strong className="text-[#0B1F3A]">{selectedCity}</strong> for your chosen schedule.
                Try selecting another vehicle category, changing your pickup date/time, or exploring another city.
              </p>
              <div className="flex flex-wrap items-center justify-center gap-3">
                {categories
                  .filter((c) => c.id !== selectedCategory)
                  .map((otherCat) => (
                    <button
                      key={otherCat.id}
                      onClick={() => handleSelectCategory(otherCat.id)}
                      className="px-5 py-2.5 bg-gray-100 hover:bg-[#FFC21A] hover:text-[#0B1F3A] text-gray-800 text-xs font-black rounded-xl transition cursor-pointer"
                    >
                      Check {otherCat.title}
                    </button>
                  ))}
                <button
                  onClick={() => {
                    setSelectedCategory('car')
                    setPickupDate(formatToday())
                    setPickupTime(formatNextHour())
                    fetchVehicles(selectedCity, 'car')
                  }}
                  className="px-5 py-2.5 bg-[#0B1F3A] text-white hover:bg-[#142B4E] text-xs font-black rounded-xl transition cursor-pointer"
                >
                  Reset Search
                </button>
              </div>
            </div>
          ) : (
            /* Vehicle Cards Grid */
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
              {categoryVehicles.map((vehicle) => {
                const isBike = vehicle.type === 'bike'
                const wishlisted = isWishlisted(vehicle.id)

                const primaryImg =
                  vehicle.front_image ||
                  vehicle.main_image ||
                  vehicle.side_image ||
                  vehicle.image_url ||
                  '/images/vehicles/vehicle-placeholder.svg'

                const hourlyPrice = getVehicleHourlyPrice(vehicle.name, vehicle.price_per_hour)
                const dailyPrice = getVehicleDailyPrice(vehicle.name, vehicle.price_per_hour)

                const isEV =
                  vehicle.fuel_type === 'Electric' ||
                  vehicle.category === 'Electric Scooter' ||
                  vehicle.name?.toLowerCase().includes('electric')

                const kmIncluded = vehicle.km_per_hour_included || 10

                return (
                  <div
                    key={`book-ride-${vehicle.id}`}
                    className="bg-white rounded-2xl border border-gray-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group relative"
                  >
                    {/* Top Image Container */}
                    <div
                      onClick={() => navigate(`/vehicle/${vehicle.id}?city=${encodeURIComponent(selectedCity)}`)}
                      className="relative h-48 sm:h-52 bg-gray-50 flex items-center justify-center p-3 cursor-pointer overflow-hidden"
                    >
                      <img
                        src={resolveImageUrl(primaryImg)}
                        alt={vehicle.name}
                        className="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                        onError={(e) => {
                          e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                        }}
                      />

                      {/* Tag: CAR / BIKE / SCOOTER */}
                      <div className="absolute top-2.5 left-2.5 flex items-center gap-1.5 z-10 pointer-events-none">
                        <span className="bg-[#FFC21A] text-[#0B1F3A] font-extrabold text-[10px] px-2.5 py-0.5 rounded shadow-xs uppercase tracking-wider">
                          {isEV ? '⚡ EV' : vehicle.type === 'car' ? 'CAR' : 'BIKE'}
                        </span>
                      </div>

                      {/* Top Right: Wishlist Heart */}
                      <button
                        type="button"
                        onClick={(e) => {
                          e.preventDefault()
                          e.stopPropagation()
                          toggleWishlist(vehicle)
                        }}
                        className="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow-md border border-gray-100 flex items-center justify-center transition-all duration-200 active:scale-75 cursor-pointer z-10"
                        title={wishlisted ? 'Remove from favourites' : 'Save to favourites'}
                      >
                        <Heart
                          className={`w-4 h-4 transition-colors ${wishlisted ? 'text-red-500 fill-red-500' : 'text-gray-400 hover:text-red-500'
                            }`}
                        />
                      </button>
                    </div>

                    {/* Card Content */}
                    <div className="p-4 flex-1 flex flex-col justify-between">
                      <div>
                        {/* Vehicle Name */}
                        <h4
                          onClick={() => navigate(`/vehicle/${vehicle.id}?city=${encodeURIComponent(selectedCity)}`)}
                          className="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#1E6FE0] transition line-clamp-1 cursor-pointer mb-2"
                        >
                          {vehicle.name}
                        </h4>

                        {/* Specs Row: Seats | Fuel | Transmission */}
                        <div className="grid grid-cols-3 divide-x divide-gray-100 text-[10px] sm:text-[11px] text-gray-500 py-2 border-t border-b border-gray-100 mb-3 text-center">
                          <div className="flex items-center justify-center gap-1 px-1">
                            <Users className="w-3.5 h-3.5 text-gray-400 shrink-0" />
                            <span className="truncate">{vehicle.seats} {vehicle.seats === 1 ? 'Seat' : 'Seats'}</span>
                          </div>
                          <div className="flex items-center justify-center gap-1 px-1">
                            <Fuel className="w-3.5 h-3.5 text-gray-400 shrink-0" />
                            <span className="truncate">{vehicle.fuel_type || 'Petrol'}</span>
                          </div>
                          <div className="flex items-center justify-center gap-1 px-1">
                            <Gauge className="w-3.5 h-3.5 text-gray-400 shrink-0" />
                            <span className="truncate">{vehicle.transmission || 'Manual'}</span>
                          </div>
                        </div>
                      </div>

                      {/* Pricing & Actions */}
                      <div className="pt-2">
                        <div className="flex items-center justify-between mb-3">
                          <div>
                            <div className="flex items-baseline gap-1">
                              <span className="text-xl font-black text-[#0B1F3A]">
                                ₹{(dailyPrice || hourlyPrice).toLocaleString('en-IN')}
                              </span>
                              <span className="text-xs text-gray-500 font-medium">/ day</span>
                            </div>
                            <p className="text-[11px] text-gray-400 font-medium">
                              ₹{hourlyPrice}/hr • ({kmIncluded * 10} km/day)
                            </p>
                          </div>
                        </div>

                        {/* Action Buttons */}
                        <div className="flex items-center gap-2">
                          <button
                            type="button"
                            onClick={() => navigate(`/vehicle/${vehicle.id}?city=${encodeURIComponent(selectedCity)}`)}
                            className="flex-1 py-2.5 px-3 bg-gray-100 hover:bg-gray-200 text-[#0B1F3A] font-bold text-xs rounded-xl transition text-center cursor-pointer"
                          >
                            Details
                          </button>
                          <button
                            type="button"
                            onClick={() => handleBookVehicle(vehicle)}
                            className="flex-1 py-2.5 px-4 bg-[#FFC21A] hover:bg-[#E5AC0F] active:scale-95 text-[#0B1F3A] font-black text-xs rounded-xl shadow-xs hover:shadow transition text-center cursor-pointer"
                          >
                            Book Now
                          </button>
                        </div>
                      </div>

                    </div>
                  </div>
                )
              })}
            </div>
          )}
        </div>

      </div>
    </section>
  )
}

