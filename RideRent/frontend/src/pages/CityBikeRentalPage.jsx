import React, { useState, useMemo, useRef } from 'react'
import { useParams, useLocation, useNavigate, Link } from 'react-router-dom'
import {
  Car,
  Bike,
  Layers,
  MapPin,
  Calendar,
  Clock,
  ChevronRight,
  ChevronLeft,
  ChevronDown,
  ShoppingCart,
  Headphones,
  User,
  Globe,
  Sparkles,
  ShieldCheck,
  Star,
  ArrowLeft,
} from 'lucide-react'
import { TOP_CITIES_LIST } from '../components/TopIndianCities'
import PhoneAuthModal from '../components/PhoneAuthModal'
import { useAuth } from '../context/AuthContext'
import api, { resolveImageUrl } from '../api'
import toast from 'react-hot-toast'

export default function CityBikeRentalPage() {
  const { citySlug } = useParams()
  const location = useLocation()
  const navigate = useNavigate()
  const { user, isAuthenticated, logout } = useAuth()

  // Clean slug: works from :citySlug param OR pathname (e.g. "/bike-rental-delhi")
  const cleanSlug = useMemo(() => {
    if (citySlug) {
      return citySlug.replace(/^bike-rental-/, '').toLowerCase().trim()
    }
    const path = location.pathname.toLowerCase()
    const match = path.match(/bike-rental-([a-zA-Z0-9_-]+)/)
    if (match && match[1]) {
      return match[1].replace(/\/.*$/, '').trim()
    }
    return 'gurgaon'
  }, [citySlug, location.pathname])

  // Resolve current city info
  const currentCity = useMemo(() => {
    const found = TOP_CITIES_LIST.find((c) => c.slug === cleanSlug)
    if (found) return found
    const capitalized = cleanSlug.charAt(0).toUpperCase() + cleanSlug.slice(1)
    return {
      name: capitalized,
      slug: cleanSlug,
      tagline: `Scooty, Bikes & Superbikes in ${capitalized}`,
      image: `/images/cities/${cleanSlug}.jpg`,
      fallback: '/images/cities/delhi.jpg',
    }
  }, [cleanSlug])

  // Active vehicle type tab in hero: "all" | "bike" | "car"
  const [activeTab, setActiveTab] = useState('all')

  // Keep persistent city in sync with current city
  React.useEffect(() => {
    if (currentCity?.name) {
      localStorage.setItem('selected_city', currentCity.name)
    }
  }, [currentCity])

  // Date formatting helpers matching Reference Image 2: e.g. "03 Nov 26, 11:09"
  const formatDatetimeLocal = (date) => {
    const pad = (n) => String(n).padStart(2, '0')
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(
      date.getHours()
    )}:${pad(date.getMinutes())}`
  }

  const [pickupDate, setPickupDate] = useState(() => {
    const d = new Date()
    d.setHours(d.getHours() + 2, 0, 0, 0)
    return formatDatetimeLocal(d)
  })

  const [returnDate, setReturnDate] = useState(() => {
    const d = new Date()
    d.setDate(d.getDate() + 1)
    d.setHours(d.getHours() + 1, 0, 0, 0)
    return formatDatetimeLocal(d)
  })

  // Calculate duration string matching Reference Screenshot: "0day, 23hrs"
  const durationLabel = useMemo(() => {
    try {
      const p = new Date(pickupDate)
      const r = new Date(returnDate)
      const diffMs = r - p
      if (diffMs <= 0) return '0day, 1hr'
      const totalHours = Math.max(1, Math.round(diffMs / (1000 * 60 * 60)))
      const days = Math.floor(totalHours / 24)
      const hours = totalHours % 24
      return `${days}day, ${hours}hrs`
    } catch {
      return '0day, 23hrs'
    }
  }, [pickupDate, returnDate])

  // Login popup state
  const [authModalOpen, setAuthModalOpen] = useState(false)
  const [pendingVehicle, setPendingVehicle] = useState(null)
  const [activeCarouselDot, setActiveCarouselDot] = useState(0)
  const [cityVehicles, setCityVehicles] = useState([])
  const [loadingFleet, setLoadingFleet] = useState(false)

  // Fetch real city vehicles from backend API / database
  React.useEffect(() => {
    let isMounted = true
    setLoadingFleet(true)
    api
      .get(`/vehicles?city=${encodeURIComponent(currentCity.name)}&all=1`)
      .then((res) => {
        if (!isMounted) return
        const list = Array.isArray(res.data?.data)
          ? res.data.data
          : Array.isArray(res.data)
          ? res.data
          : []
        setCityVehicles(list)
      })
      .catch(() => {})
      .finally(() => {
        if (isMounted) setLoadingFleet(false)
      })
    return () => {
      isMounted = false
    }
  }, [currentCity.name])

  // 3 Category Cards for Our Fleet: Car, Bike, Activa (Scooter)
  const categoryCards = useMemo(() => {
    // 1. Car: Find first available car in this city from API, or fallback to Baleno
    const cityCars = cityVehicles.filter((v) => v.type === 'car')
    const sampleCar = cityCars[0]
    const carImage = sampleCar
      ? resolveImageUrl(sampleCar.main_image || sampleCar.front_image || sampleCar.image_url)
      : '/images/vehicles/maruti-baleno/1-front.jpg'

    // 2. Bike: Find first geared/sports bike in this city from API, or fallback to MT-15
    const cityBikes = cityVehicles.filter(
      (v) =>
        v.type === 'bike' &&
        !v.name?.toLowerCase().includes('activa') &&
        !v.name?.toLowerCase().includes('jupiter') &&
        !v.name?.toLowerCase().includes('access') &&
        !v.name?.toLowerCase().includes('scoot')
    )
    const sampleBike = cityBikes[0]
    const bikeImage = sampleBike
      ? resolveImageUrl(sampleBike.side_image || sampleBike.main_image || sampleBike.image_url)
      : '/images/vehicles/yamaha-mt-15/1-side.jpg'

    // 3. Activa (Scooter): Find first scooter in this city from API, or fallback to Activa
    const cityScooters = cityVehicles.filter(
      (v) =>
        v.name?.toLowerCase().includes('activa') ||
        v.name?.toLowerCase().includes('jupiter') ||
        v.name?.toLowerCase().includes('access') ||
        v.name?.toLowerCase().includes('scoot')
    )
    const sampleScooter = cityScooters[0]
    const scooterImage = sampleScooter
      ? resolveImageUrl(sampleScooter.side_image || sampleScooter.main_image || sampleScooter.image_url)
      : '/images/vehicles/honda-activa/1-side.jpg'

    return [
      {
        id: 'car',
        name: 'Car',
        type: 'car',
        image: carImage || '/images/vehicles/maruti-baleno/1-front.jpg',
        fallback: '/images/vehicles/maruti-baleno/1-front.jpg',
        count: cityCars.length,
      },
      {
        id: 'bike',
        name: 'Bike',
        type: 'bike',
        image: bikeImage || '/images/vehicles/yamaha-mt-15/1-side.jpg',
        fallback: '/images/vehicles/yamaha-mt-15/1-side.jpg',
        count: cityBikes.length,
      },
      {
        id: 'activa',
        name: 'Activa',
        type: 'activa',
        image: scooterImage || '/images/vehicles/honda-activa/1-side.jpg',
        fallback: '/images/vehicles/honda-activa/1-side.jpg',
        count: cityScooters.length,
      },
    ]
  }, [cityVehicles])

  // Display category cards matching the selected hero tab:
  // In 'all' mode: exactly 3 cards (Car, Bike, Activa)
  // In 'car' mode: Car card
  // In 'bike' mode: Bike & Activa cards
  const displayedFleet = useMemo(() => {
    if (activeTab === 'car') {
      return categoryCards.filter((c) => c.type === 'car')
    }
    if (activeTab === 'bike') {
      return categoryCards.filter((c) => c.type === 'bike' || c.type === 'activa')
    }
    return categoryCards
  }, [activeTab, categoryCards])

  // Handle Search All button click
  const handleSearchAll = (e) => {
    e.preventDefault()
    localStorage.setItem('selected_city', currentCity.name)
    const cat = activeTab === 'all' ? 'all' : activeTab === 'scooter' ? 'activa' : activeTab
    navigate(
      `/vehicles?city=${encodeURIComponent(currentCity.name)}&category=${encodeURIComponent(
        cat
      )}&type=${encodeURIComponent(cat)}&pickup=${encodeURIComponent(pickupDate)}&return=${encodeURIComponent(returnDate)}`
    )
  }

  // Handle Show Now from category cards:
  // Car click -> /vehicles?city={city}&category=car&pickup={pickup}&return={return}
  // Bike click -> /vehicles?city={city}&category=bike&pickup={pickup}&return={return}
  // Activa click -> /vehicles?city={city}&category=activa&pickup={pickup}&return={return}
  const handleFleetCategoryShowNow = (categoryType) => {
    localStorage.setItem('selected_city', currentCity.name)
    const normCategory = categoryType === 'scooter' ? 'activa' : categoryType
    navigate(
      `/vehicles?city=${encodeURIComponent(currentCity.name)}&category=${encodeURIComponent(
        normCategory
      )}&type=${encodeURIComponent(normCategory)}&pickup=${encodeURIComponent(pickupDate)}&return=${encodeURIComponent(returnDate)}`
    )
  }

  const handleAuthSuccess = (loggedUser) => {
    if (pendingVehicle) {
      navigate(
        `/vehicles?city=${encodeURIComponent(currentCity.name)}&search=${encodeURIComponent(
          pendingVehicle.name
        )}&pickup=${encodeURIComponent(pickupDate)}&dropoff=${encodeURIComponent(returnDate)}`
      )
      setPendingVehicle(null)
    }
  }

  return (
    <div className="min-h-screen bg-white text-[#0B1F3A] flex flex-col font-sans">
      
      {/* ========================================================
          CITY HERO SECTION (Reference Image 2)
         ======================================================== */}
      <section className="relative pt-6 sm:pt-10 pb-12 sm:pb-16 bg-white overflow-hidden">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            
            {/* Left Side: Breadcrumb, Heading, Subtitle & Booking Form */}
            <div className="lg:col-span-5 flex flex-col justify-center space-y-4 sm:space-y-5">
              
              {/* Back to Home & Breadcrumb */}
              <div className="flex items-center gap-2.5">
                <Link
                  to="/"
                  className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200/90 text-xs font-bold text-gray-700 hover:text-[#0B1F3A] transition shadow-2xs"
                  title="Back to Home"
                >
                  <ArrowLeft className="w-3.5 h-3.5 text-gray-600" />
                  <span>Back</span>
                </Link>

                <nav className="flex items-center gap-2 text-xs font-semibold text-gray-400">
                  <Link to="/" className="hover:text-[#2563EB] transition-colors">
                    Home
                  </Link>
                  <span>&gt;</span>
                  <span className="text-gray-600 font-medium">
                    Bike Rental in {currentCity.name}
                  </span>
                </nav>
              </div>

              {/* Headings */}
              <div>
                <h1 className="text-3xl sm:text-4xl lg:text-[42px] font-black text-[#0B1F3A] tracking-tight leading-tight">
                  Explore with RideRent
                </h1>
                <p className="text-xs sm:text-sm text-gray-600 font-medium mt-1.5">
                  {activeTab === 'car'
                    ? `Cars on Rent in ${currentCity.name} - Hatchbacks, Sedans & SUVs.`
                    : activeTab === 'bike'
                    ? `Bikes on Rent in ${currentCity.name} - Scooty, Bikes & Superbikes.`
                    : `Cars & Bikes on Rent in ${currentCity.name} - Scooty, Bikes, Sedans & SUVs.`}
                </p>
              </div>

              {/* Segmented Control Tabs: All / Bike / Car */}
              <div className="inline-flex items-center gap-2 pt-1">
                {[
                  { id: 'all', label: 'All', icon: Globe },
                  { id: 'bike', label: 'Bike', icon: Bike },
                  { id: 'car', label: 'Car', icon: Car },
                ].map((tab) => {
                  const Icon = tab.icon
                  const isActive = activeTab === tab.id
                  return (
                    <button
                      key={tab.id}
                      type="button"
                      onClick={() => setActiveTab(tab.id)}
                      className={`flex items-center gap-1.5 px-4 py-1.5 rounded-lg text-xs font-bold transition-all border cursor-pointer ${
                        isActive
                          ? 'border-[#2563EB] text-[#2563EB] bg-blue-50/50 shadow-2xs font-extrabold'
                          : 'border-gray-200 text-gray-600 hover:border-gray-300 bg-white'
                      }`}
                    >
                      <Icon className="w-3.5 h-3.5" />
                      <span>{tab.label}</span>
                    </button>
                  )
                })}
              </div>

              {/* Booking Inputs Box */}
              <div className="space-y-3.5 pt-1">
                
                {/* Select City Input */}
                <div>
                  <label className="text-xs font-semibold text-gray-500 mb-1 block">
                    Select City
                  </label>
                  <div className="relative flex items-center bg-[#F1F3F5] rounded-lg px-3.5 py-2.5 border border-gray-200/80">
                    <MapPin className="w-4 h-4 text-gray-500 mr-2 shrink-0" />
                    <select
                      value={currentCity.slug}
                      onChange={(e) => {
                        const targetSlug = e.target.value
                        const targetCity = TOP_CITIES_LIST.find((c) => c.slug === targetSlug)
                        if (targetCity) {
                          localStorage.setItem('selected_city', targetCity.name)
                        }
                        navigate(`/bike-rental-${targetSlug}`)
                      }}
                      className="w-full bg-transparent text-xs sm:text-sm font-semibold text-gray-800 focus:outline-none cursor-pointer"
                    >
                      {TOP_CITIES_LIST.map((c) => (
                        <option key={c.slug} value={c.slug}>
                          {c.name}
                        </option>
                      ))}
                    </select>
                  </div>
                </div>

                {/* Pickup and Return Date Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  
                  {/* Pickup Date */}
                  <div>
                    <label className="text-xs font-semibold text-gray-500 mb-1 block">
                      Pickup Date
                    </label>
                    <div className="relative flex items-center bg-[#F1F3F5] rounded-lg px-3 py-2.5 border border-gray-200/80">
                      <Calendar className="w-3.5 h-3.5 text-gray-500 mr-2 shrink-0" />
                      <input
                        type="datetime-local"
                        value={pickupDate}
                        onChange={(e) => setPickupDate(e.target.value)}
                        className="w-full bg-transparent text-xs font-semibold text-gray-800 focus:outline-none cursor-pointer"
                      />
                    </div>
                  </div>

                  {/* Return Date with Duration Label Top Right */}
                  <div>
                    <div className="flex items-center justify-between mb-1">
                      <label className="text-xs font-semibold text-gray-500">
                        Return Date
                      </label>
                      <span className="text-[11px] font-semibold text-gray-400">
                        {durationLabel}
                      </span>
                    </div>
                    <div className="relative flex items-center bg-[#F1F3F5] rounded-lg px-3 py-2.5 border border-gray-200/80">
                      <Calendar className="w-3.5 h-3.5 text-gray-500 mr-2 shrink-0" />
                      <input
                        type="datetime-local"
                        value={returnDate}
                        onChange={(e) => setReturnDate(e.target.value)}
                        className="w-full bg-transparent text-xs font-semibold text-gray-800 focus:outline-none cursor-pointer"
                      />
                    </div>
                  </div>

                </div>

                {/* Full-width Rounded Blue Search All Button (Exact style from Image 2) */}
                <button
                  type="button"
                  onClick={handleSearchAll}
                  className="w-full py-3 sm:py-3.5 bg-[#2563EB] hover:bg-blue-700 active:scale-[0.99] text-white font-bold text-sm sm:text-base rounded-full shadow-md shadow-blue-500/20 transition-all cursor-pointer flex items-center justify-center gap-2 mt-2"
                >
                  <span>Search {activeTab === 'all' ? 'All' : activeTab === 'bike' ? 'Bikes' : 'Cars'}</span>
                </button>

              </div>

            </div>

            {/* Right Side: Full-Height Hero Image of the City (Image 2 Architecture & Light Trails) */}
            <div className="lg:col-span-7 h-[360px] sm:h-[420px] lg:h-[480px] rounded-3xl overflow-hidden shadow-lg relative bg-gray-100 group">
              <img
                src={currentCity.image}
                alt={`${currentCity.name} Skyline`}
                onError={(e) => {
                  if (currentCity.fallback && e.target.src !== currentCity.fallback) {
                    e.target.src = currentCity.fallback
                  }
                }}
                className="w-full h-full object-cover group-hover:scale-104 transition-transform duration-700 ease-out"
              />
            </div>

          </div>
        </div>
      </section>

      {/* ========================================================
          3. "OUR FLEET" SECTION (Exact match to Reference Image 2)
         ======================================================== */}
      <section className="py-12 sm:py-16 bg-white border-t border-gray-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          
          {/* Centered Eyebrow & Title (Dynamic per City) */}
          <div className="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <span className="text-xs font-black text-[#2563EB] uppercase tracking-wider block mb-1">
              Our Fleet
            </span>
            <h2 className="text-2xl sm:text-3xl lg:text-4xl font-black text-[#0B1F3A] tracking-tight">
              {activeTab === 'car'
                ? `Explore our most rented cars in ${currentCity.name}`
                : activeTab === 'bike'
                ? `Explore our most rented bikes in ${currentCity.name}`
                : `Explore our most rented cars & bikes in ${currentCity.name}`}
            </h2>
          </div>

          {/* 3 Category Cards Grid: Car, Bike, Activa (Scooter) */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
            {displayedFleet.map((cat) => (
              <div
                key={cat.id}
                onClick={() => handleFleetCategoryShowNow(cat.type)}
                className="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col items-center justify-between group hover:-translate-y-1 cursor-pointer min-h-[300px]"
              >
                {/* Vehicle Cutout Image on Clean White Canvas (Seamless Blend) */}
                <div className="h-44 w-full flex items-center justify-center p-2 mb-2 overflow-hidden select-none">
                  <img
                    src={cat.image}
                    alt={cat.name}
                    onError={(e) => {
                      if (cat.fallback && e.target.src !== cat.fallback) {
                        e.target.src = cat.fallback
                      }
                    }}
                    className="max-h-full max-w-full object-contain mix-blend-multiply contrast-[1.03] brightness-[1.01] group-hover:scale-108 transition-transform duration-500 ease-out"
                  />
                </div>

                {/* Category Name (Bold Centered) */}
                <div className="text-center mb-5">
                  <h3 className="font-black text-xl sm:text-2xl text-[#0B1F3A]">
                    {cat.name}
                  </h3>
                </div>

                {/* Black Pill "Show Now" Button */}
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation()
                    handleFleetCategoryShowNow(cat.type)
                  }}
                  className="w-full max-w-[170px] py-2.5 px-6 bg-black hover:bg-gray-800 active:scale-95 text-white font-black text-xs rounded-full transition-all shadow-xs cursor-pointer text-center"
                >
                  Show Now
                </button>
              </div>
            ))}
          </div>

          {/* Pagination Dots Below (3 dots matching 3 category cards) */}
          <div className="flex items-center justify-center gap-1.5 mt-10">
            <div className="w-6 h-2 rounded-full bg-[#2563EB]" />
            <div className="w-2 h-2 rounded-full bg-blue-200" />
            <div className="w-2 h-2 rounded-full bg-blue-200" />
          </div>

        </div>
      </section>

      {/* Floating Support (Headset) Button */}
      <button
        type="button"
        onClick={() => {
          window.open('https://wa.me/919726579997?text=Hello%20RideRent%20Support', '_blank')
        }}
        className="fixed bottom-6 right-6 z-50 w-13 h-13 rounded-full bg-[#2563EB] hover:bg-blue-700 active:scale-90 text-white shadow-2xl flex items-center justify-center transition-all duration-200 cursor-pointer"
        title="24/7 Customer Support"
      >
        <Headphones className="w-6 h-6" />
      </button>

      {/* Login Popup Modal (Reference Image 6) */}
      <PhoneAuthModal
        isOpen={authModalOpen}
        onClose={() => setAuthModalOpen(false)}
        onSuccess={handleAuthSuccess}
      />

    </div>
  )
}
