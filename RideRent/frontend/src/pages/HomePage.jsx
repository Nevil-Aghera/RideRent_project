import React, { useState, useEffect, useMemo, useRef } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import {
  Car,
  Bike,
  Search,
  MapPin,
  Calendar,
  Clock,
  Shield,
  ShieldCheck,
  Percent,
  Zap,
  Headphones,
  CheckCircle2,
  UserCheck,
  ChevronDown,
  ChevronUp,
  KeyRound,
  SlidersHorizontal,
  Sparkles,
  Info,
  ArrowRight,
} from 'lucide-react'
import api from '../api'
import { useAuth } from '../context/AuthContext'
import VehicleCard from '../components/VehicleCard'
import VehicleStrip from '../components/VehicleStrip'
import { VehicleCardSkeleton } from '../components/LoadingSkeleton'
import BookingModal from '../components/BookingModal'
import VehicleDetailsModal from '../components/VehicleDetailsModal'
import toast from 'react-hot-toast'
import { VEHICLES_CATALOG } from '../data/vehicleCatalog'
import { ALL_INDIAN_CITIES, ALL_POPULAR_CITIES, getSortedCities } from '../data/citiesData'

export default function HomePage() {
  const navigate = useNavigate()
  const { user } = useAuth()
  const fleetSectionRef = useRef(null)

  const [cities, setCities] = useState(ALL_INDIAN_CITIES)
  const [cityData, setCityData] = useState([])
  const [heroSelectedCity, setHeroSelectedCity] = useState('')

  // Vehicles state seeded from single source of truth catalog
  const [vehicles, setVehicles] = useState(VEHICLES_CATALOG)
  const [loadingVehicles, setLoadingVehicles] = useState(false)

  // Booking Modal State (quick modal fallback if needed)
  const [bookingVehicle, setBookingVehicle] = useState(null)
  // Vehicle Details Modal State (shows ONLY car/bike specs, photos & policies)
  const [detailsVehicle, setDetailsVehicle] = useState(null)

  // Requirement 1: Booking Type Selection ("self_drive" | "with_driver")
  const [bookingType, setBookingType] = useState('self_drive')
  // Requirement 1: Vehicle Type Selection ("all" | "car" | "bike")
  const [vehicleType, setVehicleType] = useState('all')
  // Vehicle selector modal trigger
  const [showVehicleTypeModal, setShowVehicleTypeModal] = useState(false)

  // Floating search state
  const defaultPickup = () => {
    const d = new Date()
    d.setHours(d.getHours() + 2, 0, 0, 0)
    return d.toISOString().slice(0, 16)
  }
  const defaultDropoff = () => {
    const d = new Date()
    d.setDate(d.getDate() + 1)
    d.setHours(d.getHours() + 2, 0, 0, 0)
    return d.toISOString().slice(0, 16)
  }

  const [searchCity, setSearchCity] = useState('all')
  const [searchPickup, setSearchPickup] = useState(defaultPickup)
  const [searchDropoff, setSearchDropoff] = useState(defaultDropoff)

  // Fleet Section Filters
  const [fleetTab, setFleetTab] = useState('all') // 'all', 'car', 'bike', 'suv', 'hatchback', 'sedan'
  const [fleetCity, setFleetCity] = useState('all')
  const [fleetFuel, setFleetFuel] = useState('all')
  const [fleetTransmission, setFleetTransmission] = useState('all')
  const [fleetSort, setFleetSort] = useState('popularity')

  // FAQ Accordion State
  const [openFaq, setOpenFaq] = useState(0)

  // Fetch cities and vehicle catalogue from backend API
  const fetchData = React.useCallback(async () => {
    try {
      const [citiesRes, vehiclesRes] = await Promise.all([
        api.get('/cities').catch(() => ({
          data: {
            cities: ALL_POPULAR_CITIES,
          },
        })),
        api.get('/vehicles?all=1').catch(() => ({ data: { data: [] } })),
      ])

      // Parse cities & ensure all popular cities are always present
      const list = Array.isArray(citiesRes.data)
        ? citiesRes.data
        : Array.isArray(citiesRes.data?.cities)
          ? citiesRes.data.cities
          : Array.isArray(citiesRes.data?.data)
            ? citiesRes.data.data.map((c) => (typeof c === 'object' ? c.name : c))
            : []

      const fullCities = Array.isArray(citiesRes.data?.data)
        ? citiesRes.data.data
        : []

      const mergedCities = getSortedCities(list)
      setCities(mergedCities)
      if (fullCities.length > 0) {
        setCityData(fullCities)
      }

      // Parse vehicles with strict deduplication
      const fetchedVehicles = Array.isArray(vehiclesRes.data?.data)
        ? vehiclesRes.data.data
        : Array.isArray(vehiclesRes.data)
          ? vehiclesRes.data
          : []

      if (fetchedVehicles.length > 0) {
        const unique = []
        const seen = new Set()
        for (const v of fetchedVehicles) {
          const norm = (v.name || '').trim().toLowerCase()
          if (!norm || seen.has(norm)) continue
          seen.add(norm)
          unique.push(v)
        }
        setVehicles(unique)
      }
    } catch (err) {
      console.error('Failed to load homepage data', err)
    } finally {
      setLoadingVehicles(false)
    }
  }, [])

  useEffect(() => {
    fetchData()

    const handleSync = () => {
      fetchData()
    }

    window.addEventListener('riderent-booking-updated', handleSync)
    window.addEventListener('storage', handleSync)
    window.addEventListener('focus', handleSync)

    const pollInterval = setInterval(() => {
      if (!document.hidden) {
        fetchData()
      }
    }, 20000)

    return () => {
      window.removeEventListener('riderent-booking-updated', handleSync)
      window.removeEventListener('storage', handleSync)
      window.removeEventListener('focus', handleSync)
      clearInterval(pollInterval)
    }
  }, [fetchData])

  // Floating search submit handler - filters right on the Home Page and scrolls down smoothly
  const handleFloatingSearchSubmit = (e) => {
    e.preventDefault()
    setFleetCity(searchCity)
    if (vehicleType === 'car' || vehicleType === 'bike') {
      setFleetTab(vehicleType)
    } else {
      setFleetTab('all')
    }
    fleetSectionRef.current?.scrollIntoView({ behavior: 'smooth' })
  }
  const handleSearchSubmit = handleFloatingSearchSubmit

  // When clicking With Driver or Self Drive, optionally open vehicle type selector
  const handleSelectBookingType = (mode) => {
    setBookingType(mode)
    setShowVehicleTypeModal(true)
  }

  const handleSelectVehicleType = (type) => {
    setVehicleType(type)
    setShowVehicleTypeModal(false)
    toast.success(`${type === 'car' ? 'Car' : 'Bike'} selected for ${bookingType === 'with_driver' ? 'Chauffeur' : 'Self-Drive'}`)
  }


  // Filtered & Sorted Vehicles for Fleet Section
  const filteredVehicles = useMemo(() => {
    return vehicles.filter((v) => {
      const name = (v.name || '').toLowerCase()
      const desc = (v.description || '').toLowerCase()

      if (fleetTab === 'car' && v.type !== 'car') return false
      if (fleetTab === 'bike' && v.type !== 'bike') return false

      // Car Categories
      if (fleetTab === 'suv') {
        const isSuv =
          v.type === 'car' &&
          (name.includes('xuv') ||
            name.includes('creta') ||
            name.includes('nexon') ||
            name.includes('seltos') ||
            name.includes('thar') ||
            name.includes('innova') ||
            name.includes('ertiga') ||
            name.includes('punch') ||
            name.includes('suv'))
        if (!isSuv) return false
      }
      if (fleetTab === 'hatchback') {
        const isHatch =
          v.type === 'car' &&
          (name.includes('swift') || name.includes('i20') || name.includes('hatchback'))
        if (!isHatch) return false
      }
      if (fleetTab === 'sedan') {
        const isSedan =
          v.type === 'car' &&
          (name.includes('corolla') ||
            name.includes('bmw') ||
            name.includes('series') ||
            name.includes('city') ||
            name.includes('sedan'))
        if (!isSedan) return false
      }
      if (fleetTab === 'luxury') {
        const isLuxury =
          v.type === 'car' &&
          (name.includes('bmw') ||
            name.includes('innova') ||
            name.includes('xuv') ||
            name.includes('thar') ||
            Number(v.price_per_hour) >= 1500)
        if (!isLuxury) return false
      }

      // Bike Categories
      if (fleetTab === 'sports') {
        const isSports =
          v.type === 'bike' &&
          (name.includes('r15') ||
            name.includes('mt-15') ||
            name.includes('mt 15') ||
            name.includes('duke') ||
            name.includes('ktm') ||
            name.includes('ns200') ||
            name.includes('apache') ||
            name.includes('dominar'))
        if (!isSports) return false
      }
      if (fleetTab === 'cruiser') {
        const isCruiser =
          v.type === 'bike' &&
          (name.includes('classic') ||
            name.includes('hunter') ||
            name.includes('enfield') ||
            name.includes('bullet') ||
            name.includes('dominar'))
        if (!isCruiser) return false
      }
      if (fleetTab === 'commuter') {
        const isCommuter =
          v.type === 'bike' &&
          (name.includes('pulsar 150') ||
            name.includes('shine') ||
            name.includes('splendor'))
        if (!isCommuter) return false
      }
      if (fleetTab === 'scooter') {
        const isScooter =
          v.type === 'bike' &&
          (name.includes('activa') ||
            name.includes('jupiter') ||
            name.includes('access') ||
            v.transmission?.toLowerCase() === 'auto')
        if (!isScooter) return false
      }

      if (fleetCity !== 'all' && v.city && v.city.toLowerCase() !== fleetCity.toLowerCase()) {
        return false
      }

      if (fleetFuel !== 'all' && v.fuel_type && v.fuel_type.toLowerCase() !== fleetFuel.toLowerCase()) {
        return false
      }

      if (fleetTransmission !== 'all' && v.transmission && v.transmission.toLowerCase() !== fleetTransmission.toLowerCase()) {
        return false
      }

      return true
    }).sort((a, b) => {
      if (fleetSort === 'price_asc') {
        return Number(a.price_per_hour) - Number(b.price_per_hour)
      }
      if (fleetSort === 'price_desc') {
        return Number(b.price_per_hour) - Number(a.price_per_hour)
      }
      // Sort newest first (highest ID first) so admin-added vehicles appear at the very top!
      return Number(b.id || 0) - Number(a.id || 0)
    })
  }, [vehicles, fleetTab, fleetCity, fleetFuel, fleetTransmission, fleetSort])

  // Featured showcase vehicles matching User Image 1 & Image 2 (Exactly 3 Cars & 3 Bikes)
  const FEATURED_CARS_LIST = [
    'Toyota Innova Crysta',
    'Mahindra Thar',
    'Kia Seltos',
  ]

  const FEATURED_BIKES_LIST = [
    'Yamaha MT-15',
    'Honda Activa 6G',
    'Royal Enfield Classic 350',
  ]

  // Dynamic Fleet Counts: Matches clean deduplicated vehicles from Database / Admin Panel (17 Cars, 18 Bikes)
  const totalCarsCount = useMemo(() => {
    return vehicles.filter((v) => (v.type || '').toLowerCase() === 'car').length || 17
  }, [vehicles])

  const totalBikesCount = useMemo(() => {
    return vehicles.filter((v) => {
      const t = (v.type || '').toLowerCase()
      return t === 'bike' || t === 'activa' || t === 'scooter'
    }).length || 18
  }, [vehicles])

  // Full Cars list: Shows ALL Cars from the Fleet
  const displayCars = useMemo(() => {
    const allCars = vehicles.filter((v) => (v.type || '').toLowerCase() === 'car')
    if (fleetCity && fleetCity !== 'all') {
      const cityCars = allCars.filter(
        (v) => (v.city || '').toLowerCase() === fleetCity.toLowerCase()
      )
      if (cityCars.length > 0) {
        return cityCars
      }
    }
    const list = []
    FEATURED_CARS_LIST.forEach((name) => {
      const found = allCars.find((v) => (v.name || '').toLowerCase() === name.toLowerCase())
      if (found && !list.some((c) => c.id === found.id)) {
        list.push(found)
      }
    })
    allCars.forEach((c) => {
      if (!list.some((x) => x.id === c.id)) list.push(c)
    })
    return list.slice(0, 3)
  }, [vehicles, fleetCity])

  // Full Bikes list: Shows ALL Bikes from the Fleet
  const displayBikes = useMemo(() => {
    const allBikes = vehicles.filter((v) => {
      const t = (v.type || '').toLowerCase()
      return t === 'bike' || t === 'activa' || t === 'scooter'
    })
    if (fleetCity && fleetCity !== 'all') {
      const cityBikes = allBikes.filter(
        (v) => (v.city || '').toLowerCase() === fleetCity.toLowerCase()
      )
      if (cityBikes.length > 0) {
        return cityBikes
      }
    }
    const list = []
    FEATURED_BIKES_LIST.forEach((name) => {
      const found = allBikes.find((v) => (v.name || '').toLowerCase() === name.toLowerCase())
      if (found && !list.some((b) => b.id === found.id)) {
        list.push(found)
      }
    })
    allBikes.forEach((b) => {
      if (!list.some((x) => x.id === b.id)) list.push(b)
    })
    return list.slice(0, 3)
  }, [vehicles, fleetCity])


  // FAQ data
  const faqs = [
    {
      q: 'What documents are required for Self-Drive rentals?',
      a: 'For self-drive rentals, you need a valid Original Driving Licence (minimum 1 year old for cars), a Government-issued Photo ID (Aadhaar Card or Passport), and a local address proof. All documents are verified securely before vehicle handover.',
    },
    {
      q: 'How does the "With Driver" (Chauffeur) rental work?',
      a: 'When you choose "With Driver", an experienced, verified professional driver is assigned to your trip. You do not need to submit a driving licence. Chauffeur hourly charges (₹60/hr) are shown transparently before booking.',
    },
    {
      q: 'Is there a security deposit?',
      a: 'For Self-Drive rentals, a refundable security deposit of ₹1,000 is pre-authorized and refunded immediately upon safe return of the vehicle. For "With Driver" bookings, NO security deposit is required.',
    },
    {
      q: 'What is the fuel and kilometre policy?',
      a: 'Each rental comes with included kilometres (e.g. 10 km per hour). If you exceed the included distance, minimal extra kilometre charges apply (₹12/km for cars, ₹6/km for bikes). Fuel is given on a level-to-level basis.',
    },
    {
      q: 'Can I cancel or modify my booking?',
      a: 'Yes! Free cancellation is available up to 6 hours before your scheduled pickup time with a 100% instant refund. Within 6 hours, a nominal convenience fee applies.',
    },
    {
      q: 'What safety standards and sanitization are followed?',
      a: 'Every RideRent car and bike undergoes a 25-point safety inspection, professional interior sanitization, and tire-pressure check prior to every booking handover.',
    },
  ]

  return (
    <div className="bg-white min-h-screen text-[#0B1F3A]">

      {/* ========================================================
          1. HERO SECTION WITH EXACT DESIGN 1 MATCH
         ======================================================== */}
      <section className="relative min-h-[500px] lg:min-h-[560px] flex items-center bg-[#0B1F3A] overflow-hidden">

        {/* Hero Background image with White Car + Sports Bike */}
        <div
          className="absolute inset-0 bg-cover bg-center lg:bg-[right_center] bg-no-repeat transition-all duration-700"
          style={{
            backgroundImage: `url('/images/hero-banner.jpg')`,
          }}
        />

        {/* Gradient Overlay for high readability of left text */}
        <div className="absolute inset-0 bg-gradient-to-r from-[#0B1F3A] via-[#0B1F3A]/90 to-transparent lg:w-[65%]" />
        <div className="absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/70 via-transparent to-transparent" />

        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 z-10 w-full">
          <div className="max-w-2xl">

            {/* Spaced Yellow Overline */}
            <p className="text-[#FFC21A] font-extrabold text-xs sm:text-sm tracking-[0.22em] uppercase mb-4">
              TRUSTED BY RIDERS
            </p>

            {/* Main Headline */}
            <h1 className="text-4xl sm:text-5xl lg:text-[56px] font-black text-white tracking-tight leading-[1.12] mb-3">
              Rent smart.<br />
              <span className="text-[#FFC21A]">Ride safe.</span>
            </h1>

            {/* Subtitle */}
            <p className="text-sm sm:text-base text-gray-300 font-normal mb-8 max-w-lg">
              Inspected vehicles and 24/7 support.
            </p>

            {/* Modern Action CTA Buttons */}
            <div className="flex flex-wrap items-center gap-3 sm:gap-4 mb-7">
              <button
                type="button"
                onClick={() => navigate('/vehicles?type=car')}
                className="inline-flex items-center gap-2.5 px-6 sm:px-7 py-3.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-sm sm:text-base rounded-xl transition-all shadow-xl hover:shadow-2xl active:scale-95 cursor-pointer group"
              >
                <Car className="w-5 h-5 text-[#0B1F3A] group-hover:scale-110 transition-transform" />
                <span>Book a Car</span>
              </button>

              <button
                type="button"
                onClick={() => navigate('/vehicles?type=bike')}
                className="inline-flex items-center gap-2.5 px-6 sm:px-7 py-3.5 bg-white/10 hover:bg-white/20 text-white border border-white/25 backdrop-blur-md font-black text-sm sm:text-base rounded-xl transition-all shadow-xl hover:shadow-2xl active:scale-95 cursor-pointer group"
              >
                <Bike className="w-5 h-5 text-[#FFC21A] group-hover:scale-110 transition-transform" />
                <span>Book a Bike</span>
              </button>
            </div>

            {/* Quick Stats Highlights */}
            <div className="grid grid-cols-3 gap-3 sm:gap-4 py-4 px-5 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl max-w-lg mb-6 shadow-xl">
              <div>
                <div className="text-xl sm:text-2xl font-black text-white">500+</div>
                <div className="text-[11px] sm:text-xs text-gray-300 font-semibold mt-0.5">Verified Fleet</div>
              </div>
              <div className="border-x border-white/15 px-3 sm:px-4">
                <div className="text-xl sm:text-2xl font-black text-[#FFC21A]">₹0</div>
                <div className="text-[11px] sm:text-xs text-gray-300 font-semibold mt-0.5">Zero Deposit</div>
              </div>
              <div className="pl-1 sm:pl-2">
                <div className="text-xl sm:text-2xl font-black text-white">100%</div>
                <div className="text-[11px] sm:text-xs text-gray-300 font-semibold mt-0.5">Instant Booking</div>
              </div>
            </div>

            {/* Trust Badges Below */}
            <div className="flex flex-wrap items-center gap-4 sm:gap-6 text-xs sm:text-sm text-gray-300 font-medium select-none">
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-[#FFC21A]" />
                Verified vehicles
              </span>
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-[#FFC21A]" />
                24/7 support
              </span>
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="w-4 h-4 text-[#FFC21A]" />
                Transparent pricing
              </span>
            </div>

          </div>
        </div>

      </section>

      {/* ========================================================
          3. CHOOSE YOUR DRIVING EXPERIENCE (Cards)
         ======================================================== */}
      <section className="py-14 sm:py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

          <div className="text-center mb-10">
            <h2 className="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0B1F3A] tracking-tight">
              Choose Your Driving Experience
            </h2>
            <p className="text-xs sm:text-sm text-gray-500 mt-2">
              Chauffeur-driven luxury or independent self-drive freedom.
            </p>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {/* OPTION A: With Driver Card */}
            <div className="bg-white rounded-2xl border border-gray-200/90 shadow-sm hover:shadow-xl transition-all duration-300 p-5 flex flex-col md:flex-row gap-5 overflow-hidden group">
              <div className="md:w-5/12 h-56 md:h-auto rounded-xl overflow-hidden bg-gray-100 relative">
                <img
                  src="/images/with-driver.jpg"
                  alt="Chauffeur Driven Rental"
                  className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                />
              </div>

              <div className="md:w-7/12 flex flex-col justify-between">
                <div>
                  <div className="flex items-center gap-2.5 mb-3">
                    <div className="w-8 h-8 rounded-full bg-[#FFC21A]/20 flex items-center justify-center text-[#FFC21A]">
                      <UserCheck className="w-5 h-5 text-amber-500" />
                    </div>
                    <h3 className="text-lg font-extrabold text-[#0B1F3A]">With Driver (Chauffeur)</h3>
                  </div>

                  <ul className="space-y-2 text-xs text-gray-600 mb-5">
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Professional verified driver included</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Comfortable &amp; stress-free city/highway travel</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Zero driving licence requirements</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Transparent driver allowance of ₹60/hr</span>
                    </li>
                  </ul>
                </div>

                <button
                  onClick={() => {
                    setBookingType('with_driver')
                    toast.success('Chauffeur Service activated. Driver fee included.')
                    window.scrollTo({ top: 380, behavior: 'smooth' })
                  }}
                  className="w-full py-2.5 px-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-xs rounded-xl shadow-xs hover:shadow transition flex items-center justify-center gap-2 active:scale-95"
                >
                  <UserCheck className="w-4 h-4" />
                  <span>Choose With Driver</span>
                </button>
              </div>
            </div>

            {/* OPTION B: Without Driver Card */}
            <div className="bg-white rounded-2xl border border-gray-200/90 shadow-sm hover:shadow-xl transition-all duration-300 p-5 flex flex-col md:flex-row gap-5 overflow-hidden group">
              <div className="md:w-5/12 h-56 md:h-auto rounded-xl overflow-hidden bg-gray-100 relative">
                <img
                  src="/images/without-driver.jpg"
                  alt="Self-Drive Rental"
                  className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                />
              </div>

              <div className="md:w-7/12 flex flex-col justify-between">
                <div>
                  <div className="flex items-center gap-2.5 mb-3">
                    <div className="w-8 h-8 rounded-full bg-[#FFC21A]/20 flex items-center justify-center text-[#FFC21A]">
                      <KeyRound className="w-5 h-5 text-amber-500" />
                    </div>
                    <h3 className="text-lg font-extrabold text-[#0B1F3A]">Self Drive (Without Driver)</h3>
                  </div>

                  <ul className="space-y-2 text-xs text-gray-600 mb-5">
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Independent driving with unlimited privacy</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Flexible hourly, daily &amp; multi-day rates</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Valid driving licence &amp; ID required</span>
                    </li>
                    <li className="flex items-start gap-2">
                      <CheckCircle2 className="w-4 h-4 text-[#FFC21A] shrink-0 mt-0.5" />
                      <span>Refundable ₹1,000 security deposit</span>
                    </li>
                  </ul>
                </div>

                <button
                  onClick={() => {
                    setBookingType('self_drive')
                    toast.success('Self-Drive activated. Driving licence verification required.')
                    window.scrollTo({ top: 380, behavior: 'smooth' })
                  }}
                  className="w-full py-2.5 px-4 bg-[#0B1F3A] hover:bg-[#142B4E] text-[#FFC21A] font-bold text-xs rounded-xl shadow-xs hover:shadow transition flex items-center justify-center gap-2 active:scale-95"
                >
                  <KeyRound className="w-4 h-4" />
                  <span>Choose Self-Drive</span>
                </button>
              </div>
            </div>

          </div>

        </div>
      </section>

      {/* ========================================================
          7. AVAILABLE VERIFIED FLEET (3 Cars & 3 Bikes Directly Below)
         ======================================================== */}
      <section ref={fleetSectionRef} className="py-16 bg-[#F8FAFC]">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
              <span className="text-[11px] font-black uppercase tracking-wider text-[#FF5E00] block mb-1">
                AVAILABLE VERIFIED FLEET
              </span>
              <h2 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
                Featured Fleet
              </h2>
              <p className="text-xs sm:text-sm text-gray-500 mt-1">
                Inspected, sanitized and ready for pickup with transparent daily rates.
              </p>
            </div>
          </div>

          {/* Group 1: 3 CARS (Matching User Reference Image 1) */}
          <div className="mb-12">
            <div className="flex items-center justify-between mb-5">
              <div className="flex items-center gap-2.5">
                <span className="text-sm font-black uppercase tracking-wider text-[#FF5E00]">
                  CAR RENTAL
                </span>
                <span className="text-sm font-black text-[#0B1F3A]">
                  {totalCarsCount} Cars
                </span>
              </div>

              <Link
                to="/vehicles?type=car"
                className="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B1F3A] hover:bg-[#142B4E] text-white rounded-xl text-xs font-black transition shadow-sm"
              >
                <span>View All</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {displayCars.map((vehicle) => (
                <VehicleCard
                  key={vehicle.id}
                  vehicle={vehicle}
                  bookingType={bookingType}
                  onBookNow={() => {
                    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                    localStorage.setItem('selected_vehicle_name', vehicle.name)
                    if (vehicle.city) localStorage.setItem('selected_city', vehicle.city)
                    navigate(`/booking?vehicle_id=${vehicle.id}&type=${bookingType}`)
                  }}
                  onViewDetails={() => {
                    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                    localStorage.setItem('selected_vehicle_name', vehicle.name)
                    navigate(`/vehicle/${vehicle.id}`)
                  }}
                />
              ))}
            </div>
          </div>

          {/* Group 2: 3 BIKES (Matching User Reference Image 2) */}
          <div className="mb-10">
            <div className="flex items-center justify-between mb-5">
              <div className="flex items-center gap-2.5">
                <span className="text-sm font-black uppercase tracking-wider text-[#FF5E00]">
                  BIKE RENTAL
                </span>
                <span className="text-sm font-black text-[#0B1F3A]">
                  {totalBikesCount} Bikes
                </span>
              </div>

              <Link
                to="/vehicles?type=bike"
                className="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B1F3A] hover:bg-[#142B4E] text-white rounded-xl text-xs font-black transition shadow-sm"
              >
                <span>View All</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {displayBikes.map((vehicle) => (
                <VehicleCard
                  key={vehicle.id}
                  vehicle={vehicle}
                  bookingType={bookingType}
                  onBookNow={() => {
                    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                    localStorage.setItem('selected_vehicle_name', vehicle.name)
                    if (vehicle.city) localStorage.setItem('selected_city', vehicle.city)
                    navigate(`/booking?vehicle_id=${vehicle.id}&type=${bookingType}`)
                  }}
                  onViewDetails={() => {
                    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                    localStorage.setItem('selected_vehicle_name', vehicle.name)
                    navigate(`/vehicle/${vehicle.id}`)
                  }}
                />
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* ========================================================
          8. SIX-ITEM FEATURE HIGHLIGHT STRIP
         ======================================================== */}
      <section className="bg-[#0B1F3A] border-t border-[#142B4E] py-8 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center font-black shrink-0 shadow-md">
                <Percent className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">Affordable Pricing</h4>
                <p className="text-[11px] text-gray-400">Best rates in the market</p>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 shadow-md">
                <ShieldCheck className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">Verified Vehicles</h4>
                <p className="text-[11px] text-gray-400">Safe &amp; inspected rides</p>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 shadow-md">
                <Zap className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">Easy Booking</h4>
                <p className="text-[11px] text-gray-400">In just a few clicks</p>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 shadow-md">
                <Calendar className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">Flexible Rentals</h4>
                <p className="text-[11px] text-gray-400">Hourly &amp; daily options</p>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 shadow-md">
                <Headphones className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">24/7 Support</h4>
                <p className="text-[11px] text-gray-400">We're always here</p>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-[#FFC21A] text-[#0B1F3A] flex items-center justify-center shrink-0 shadow-md">
                <Shield className="w-5 h-5" />
              </div>
              <div>
                <h4 className="text-xs font-bold text-white">Transparent Pricing</h4>
                <p className="text-[11px] text-gray-400">No hidden charges</p>
              </div>
            </div>

          </div>
        </div>
      </section>


      {/* ========================================================
          9. HOW RIDERENT WORKS (6 Clear Steps)
         ======================================================== */}
      <section id="how-it-works" className="py-16 bg-[#F8FAFC] scroll-mt-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

          <div className="text-center max-w-2xl mx-auto mb-12">
            <span className="text-[11px] font-extrabold text-[#1E6FE0] uppercase tracking-wider">
              SIMPLE 6-STEP PROCESS
            </span>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">
              How RideRent Works
            </h2>
            <p className="text-xs sm:text-sm text-gray-500 mt-1">
              Quick, transparent, and completely digital rental experience.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#0B1F3A] text-[#FFC21A] font-black text-sm flex items-center justify-center mb-4">
                1
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">Select a Car or Bike</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                Choose from hatchbacks, luxury sedans, family SUVs, or sport &amp; city bikes across Gujarat.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#0B1F3A] text-[#FFC21A] font-black text-sm flex items-center justify-center mb-4">
                2
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">Choose Pickup &amp; Drop-off</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                Select your convenient hub location, flexible date, and hourly or multi-day duration.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#FFC21A] text-[#0B1F3A] font-black text-sm flex items-center justify-center mb-4">
                3
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">With or Without Driver</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                Enjoy chauffeur-driven comfort or independent self-drive freedom at transparent rates.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#0B1F3A] text-[#FFC21A] font-black text-sm flex items-center justify-center mb-4">
                4
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">Upload &amp; Verify Details</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                Securely upload driving licence and ID for self-drive, verified instantly by our team.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#0B1F3A] text-[#FFC21A] font-black text-sm flex items-center justify-center mb-4">
                5
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">Review Transparent Price</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                See complete itemized breakdown of base rental, included kilometres, and zero hidden costs.
              </p>
            </div>

            <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition">
              <div className="w-10 h-10 rounded-xl bg-[#FFC21A] text-[#0B1F3A] font-black text-sm flex items-center justify-center mb-4">
                6
              </div>
              <h3 className="text-sm font-bold text-[#0B1F3A] mb-1">Receive Confirmation</h3>
              <p className="text-xs text-gray-500 leading-relaxed">
                Get your unique Booking ID, SMS verification OTP, and direct key handover details.
              </p>
            </div>
          </div>

        </div>
      </section>

      {/* ========================================================
          VEHICLE TYPE SELECTION MODAL (Requirement 1)
         ======================================================== */}
      {showVehicleTypeModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 animate-in fade-in zoom-in-95 duration-200">
            <div className="text-center mb-6">
              <span className="text-[11px] font-extrabold text-[#1E6FE0] uppercase tracking-wider">
                {bookingType === 'with_driver' ? 'CHAUFFEUR SERVICE' : 'SELF-DRIVE RENTAL'}
              </span>
              <h3 className="text-xl font-black text-[#0B1F3A] mt-1">
                Select Vehicle Category
              </h3>
              <p className="text-xs text-gray-500 mt-1">
                What type of vehicle would you like to reserve?
              </p>
            </div>

            <div className="grid grid-cols-2 gap-4">
              {/* Car Choice */}
              <button
                type="button"
                onClick={() => handleSelectVehicleType('car')}
                className={`p-5 rounded-2xl border-2 flex flex-col items-center text-center transition-all group ${vehicleType === 'car'
                  ? 'border-[#FFC21A] bg-amber-50/70 shadow-md'
                  : 'border-gray-200 hover:border-[#0B1F3A] bg-white'
                  }`}
              >
                <div className="w-14 h-14 rounded-full bg-[#0B1F3A] text-[#FFC21A] flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                  <Car className="w-7 h-7" />
                </div>
                <h4 className="text-sm font-extrabold text-[#0B1F3A]">Cars</h4>
                <p className="text-[10px] text-gray-500 mt-1">
                  Sedans, SUVs, &amp; Hatchbacks
                </p>
              </button>

              {/* Bike Choice */}
              <button
                type="button"
                onClick={() => handleSelectVehicleType('bike')}
                className={`p-5 rounded-2xl border-2 flex flex-col items-center text-center transition-all group ${vehicleType === 'bike'
                  ? 'border-[#FFC21A] bg-amber-50/70 shadow-md'
                  : 'border-gray-200 hover:border-[#0B1F3A] bg-white'
                  }`}
              >
                <div className="w-14 h-14 rounded-full bg-[#0B1F3A] text-[#FFC21A] flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                  <Bike className="w-7 h-7" />
                </div>
                <h4 className="text-sm font-extrabold text-[#0B1F3A]">Bikes</h4>
                <p className="text-[10px] text-gray-500 mt-1">
                  Cruisers, Sports &amp; Scooters
                </p>
              </button>
            </div>

            <div className="mt-6 flex justify-end">
              <button
                type="button"
                onClick={() => setShowVehicleTypeModal(false)}
                className="w-full py-2.5 text-xs font-bold text-gray-500 hover:text-gray-800"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Vehicle Details Modal (Pure specs, photos, features & policies) */}
      {detailsVehicle && (
        <VehicleDetailsModal
          vehicle={detailsVehicle}
          onClose={() => setDetailsVehicle(null)}
          onBookNow={(v) => {
            setDetailsVehicle(null)
            navigate(`/booking/${v.id}?type=${bookingType}&vehicle_type=${v.type}&city=${encodeURIComponent(v.city || 'Ahmedabad')}`)
          }}
        />
      )}

      {/* Fallback quick modal */}
      {bookingVehicle && (
        <BookingModal
          vehicle={bookingVehicle}
          onClose={() => setBookingVehicle(null)}
          currentUser={user}
          selectedCity={bookingVehicle.city || 'Ahmedabad'}
          pickupLocation={`${bookingVehicle.city || 'Ahmedabad'} Hub`}
          pickupDateTime={searchPickup}
          returnDateTime={searchDropoff}
          driverOption={bookingType}
          onBookingSuccess={(b) => {
            toast.success(`Booking created successfully! Reservation ID: #${b.id || ''}`)
            setBookingVehicle(null)
            navigate('/my-bookings')
          }}
        />
      )}

    </div>
  )
}
