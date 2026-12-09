import React, { useState, useEffect, useMemo } from 'react'
import { useParams, useNavigate, useLocation, useSearchParams, Link } from 'react-router-dom'
import {
  Users,
  Fuel,
  Gauge,
  MapPin,
  Calendar,
  Clock,
  ShieldCheck,
  AlertCircle,
  ArrowLeft,
  ArrowRight,
  Home,
  ChevronLeft,
  ChevronRight,
  ChevronDown,
  KeyRound,
  UserCheck,
  CheckCircle2,
  Sparkles,
} from 'lucide-react'
import api, { resolveImageUrl } from '../api'
import { useActiveBookedVehicles } from '../services/bookingService'
import { getVehicleAvailabilityInfo } from '../utils/availabilityStatus'
import {
  AVAILABLE_CITIES,
  VEHICLES_CATALOG,
  CITY_PICKUP_HUBS,
  getCityHubs,
  getVehicleHourlyPrice,
  getVehicleDailyPrice,
} from '../data/vehicleCatalog'

export default function VehicleDetailPage({ defaultType }) {
  const { id, type: routeType } = useParams()
  const navigate = useNavigate()
  const location = useLocation()
  const [searchParams] = useSearchParams()

  // Find catalog item immediately for instant 0ms load with robust multi-layer fallback
  const catalogItem = useMemo(() => {
    // 1. Direct ID match from comprehensive catalog
    let found = VEHICLES_CATALOG.find((v) => String(v.id) === String(id))
    if (found) return found

    // 2. Check cached_vehicles in localStorage
    try {
      const cached = localStorage.getItem('cached_vehicles')
      if (cached) {
        const parsed = JSON.parse(cached)
        if (Array.isArray(parsed)) {
          found = parsed.find((v) => String(v.id) === String(id))
          if (found) return found
        }
      }
    } catch { }

    // 3. Fallback by vehicle type from route ('car' or 'bike')
    const isBikeRoute = routeType === 'bike' || location.pathname.includes('/bike')
    const fallbackList = VEHICLES_CATALOG.filter((v) => (isBikeRoute ? v.type === 'bike' : v.type === 'car'))
    return fallbackList[0] || VEHICLES_CATALOG[0]
  }, [id, routeType, location.pathname])

  // Resolve initial city from URL search param (?city=), localStorage, or catalogItem
  const initialCity = useMemo(() => {
    const qCity = searchParams.get('city')
    if (qCity) return qCity
    const saved = localStorage.getItem('selected_city')
    if (saved) return saved
    return 'Rajkot'
  }, [searchParams])

  const [selectedCity, setSelectedCity] = useState(initialCity)

  // Sync city when searchParams changes
  useEffect(() => {
    const qCity = searchParams.get('city')
    if (qCity && qCity !== selectedCity) {
      setSelectedCity(qCity)
      localStorage.setItem('selected_city', qCity)
    } else if (selectedCity) {
      localStorage.setItem('selected_city', selectedCity)
    }
  }, [searchParams, selectedCity])

  const [vehicle, setVehicle] = useState(() => {
    if (!catalogItem) return null
    return { ...catalogItem, city: initialCity }
  })
  const [loading, setLoading] = useState(() => !catalogItem)
  const [error, setError] = useState(null)

  // Gallery active index
  const [activeImgIdx, setActiveImgIdx] = useState(0)

  // Driving experience: 'self_drive' | 'with_driver'
  const [experience, setExperience] = useState('self_drive')
  const { isVehicleBooked } = useActiveBookedVehicles()
  const { isNotAvail, badge: availBadge } = getVehicleAvailabilityInfo(vehicle, isVehicleBooked)

  // Available hubs for the currently selected city
  const cityHubs = useMemo(() => {
    return getCityHubs(selectedCity)
  }, [selectedCity])

  // Selected Hub
  const [selectedHub, setSelectedHub] = useState(() => {
    const hubs = getCityHubs(initialCity)
    const qLoc = searchParams.get('location') || searchParams.get('hub')
    if (qLoc && hubs.includes(qLoc)) return qLoc
    return hubs[0] || ''
  })

  // Keep selectedHub valid whenever cityHubs changes
  useEffect(() => {
    if (cityHubs.length > 0 && !cityHubs.includes(selectedHub)) {
      setSelectedHub(cityHubs[0])
    }
  }, [cityHubs, selectedHub])

  // Sync state if id or catalogItem changes
  useEffect(() => {
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' })
    setActiveImgIdx(0)
    if (catalogItem) {
      setVehicle({ ...catalogItem, city: selectedCity })
      setLoading(false)
    }
  }, [id, catalogItem, selectedCity])

  // Fetch latest vehicle data from database API so all admin-uploaded images are always reflected
  useEffect(() => {
    let isMounted = true

    if (catalogItem && !vehicle) {
      setVehicle({ ...catalogItem, city: selectedCity })
    }

    setLoading(!vehicle && !catalogItem)
    setError(null)

    api
      .get(`/vehicles/${id}`, { timeout: 3500 })
      .then((res) => {
        if (isMounted) {
          const v = res.data?.data || null
          if (v) {
            setVehicle({ ...v, city: selectedCity || v.city })
          }
        }
      })
      .catch(() => {
        // Fallback already active; do not interrupt user with an error screen
      })
      .finally(() => {
        if (isMounted) setLoading(false)
      })

    return () => {
      isMounted = false
    }
  }, [id, selectedCity])

  // Resolve vehicle type (prop, param, or vehicle.type)
  const vehicleType = useMemo(() => {
    if (vehicle?.type) return vehicle.type.toLowerCase()
    if (routeType) return routeType.toLowerCase()
    if (defaultType) return defaultType.toLowerCase()
    return 'car'
  }, [vehicle, routeType, defaultType])

  const isBike = vehicleType === 'bike'

  // Resolve image paths
  const resolveImage = (url) => resolveImageUrl(url)

  // Multi-angle Studio Images list (Front, Side, Rear, Interior / Side, Front, Rear, Close-Up)
  const angleLabels = useMemo(() => {
    return isBike
      ? ['Side', 'Front', 'Rear', 'Close-Up']
      : ['Front', 'Side', 'Rear', 'Interior']
  }, [isBike])

  // Resolve main display image (strictly starts with Front for cars, Side for bikes)
  const mainVehicleImage = useMemo(() => {
    if (!vehicle) return '/images/vehicles/vehicle-placeholder.svg'
    const startingImg = isBike
      ? (vehicle.side_image || vehicle.front_image || vehicle.main_image || vehicle.image_url)
      : (vehicle.front_image || vehicle.main_image || vehicle.image_url)
    return resolveImage(startingImg)
  }, [vehicle, isBike])

  const galleryImages = useMemo(() => {
    if (!vehicle) return []

    // 1. Direct multi-angle slots from DB/Admin: Front, Side, Rear, Interior
    const slotImages = [
      vehicle.front_image,
      vehicle.side_image,
      vehicle.rear_image,
      vehicle.interior_image,
    ].filter(Boolean)

    if (slotImages.length > 0) {
      return slotImages.map(resolveImage)
    }

    // 2. Images array from DB / Admin upload
    let imgList = []
    if (Array.isArray(vehicle.images) && vehicle.images.length > 0) {
      imgList = vehicle.images.filter(Boolean)
    } else if (typeof vehicle.images === 'string' && vehicle.images.trim()) {
      try {
        const parsed = JSON.parse(vehicle.images)
        if (Array.isArray(parsed) && parsed.length > 0) imgList = parsed.filter(Boolean)
      } catch (e) { }
    }

    if (imgList.length > 0) {
      return imgList.map(resolveImage)
    }

    // 3. Main photo
    if (vehicle.main_image || vehicle.image_url) {
      return [resolveImage(vehicle.main_image || vehicle.image_url)]
    }

    // 4. Default mock catalog folders (ONLY fallback if no images exist)
    const n = (vehicle.name || '').toLowerCase()
    let folder = null
    if (n.includes('baleno')) folder = 'maruti-baleno'
    else if (n.includes('scorpio')) folder = 'mahindra-scorpio-n'
    else if (n.includes('himalayan')) folder = 'royal-enfield-himalayan'
    else if (n.includes('bmw') || n.includes('3 series')) folder = 'bmw-3-series'
    else if (n.includes('corolla')) folder = 'toyota-corolla'
    else if (n.includes('xuv')) folder = 'mahindra-xuv700'
    else if (n.includes('creta')) folder = 'hyundai-creta'
    else if (n.includes('swift') && (vehicle.city === 'Morbi' || vehicle.id === 46)) folder = 'maruti-suzuki-swift-blue'
    else if (n.includes('swift')) folder = 'maruti-suzuki-swift'
    else if (n.includes('nexon')) folder = 'tata-nexon'
    else if (n.includes('punch')) folder = 'tata-punch'
    else if (n.includes('innova')) folder = 'toyota-innova-crysta'
    else if (n.includes('city')) folder = 'honda-city'
    else if (n.includes('seltos')) folder = 'kia-seltos'
    else if (n.includes('thar')) folder = 'mahindra-thar'
    else if (n.includes('ertiga')) folder = 'maruti-ertiga'
    else if (n.includes('i20')) folder = 'hyundai-i20'
    else if (n.includes('r15')) folder = 'yamaha-r15'
    else if (n.includes('classic') || n.includes('enfield')) folder = 'royal-enfield-classic-350'
    else if (n.includes('hunter')) folder = 'royal-enfield-hunter-350'
    else if (n.includes('activa')) folder = 'honda-activa'
    else if (n.includes('jupiter')) folder = 'tvs-jupiter'
    else if (n.includes('ns200') || n.includes('ns 200')) folder = 'bajaj-pulsar-ns200'
    else if (n.includes('pulsar')) folder = 'bajaj-pulsar-150'
    else if (n.includes('duke')) folder = 'ktm-duke-200'
    else if (n.includes('shine')) folder = 'honda-shine'
    else if (n.includes('splendor')) folder = 'hero-splendor'
    else if (n.includes('apache')) folder = 'tvs-apache-rtr-160'
    else if (n.includes('dominar')) folder = 'bajaj-dominar-400'
    else if (n.includes('access')) folder = 'suzuki-access-125'
    else if (n.includes('mt-15') || n.includes('mt 15')) folder = 'yamaha-mt-15'

    if (folder) {
      if (isBike) {
        return [
          `/images/vehicles/${folder}/1-side.jpg`,
          `/images/vehicles/${folder}/2-front.jpg`,
          `/images/vehicles/${folder}/3-rear.jpg`,
          `/images/vehicles/${folder}/4-detail.jpg`,
        ]
      } else {
        return [
          `/images/vehicles/${folder}/1-front.jpg`,
          `/images/vehicles/${folder}/2-side.jpg`,
          `/images/vehicles/${folder}/3-rear.jpg`,
          `/images/vehicles/${folder}/4-interior.jpg`,
        ]
      }
    }

    return ['/images/vehicles/vehicle-placeholder.svg']
  }, [vehicle, isBike])

  // Resolve thumbnail cards: Front, Side, Rear, Interior (Hides any missing)
  const thumbnailCards = useMemo(() => {
    if (!vehicle) return []

    // 1. Direct individual slot fields from DB/Admin
    const directSlots = isBike
      ? [
        { label: 'Side', url: vehicle.side_image },
        { label: 'Front', url: vehicle.front_image },
        { label: 'Rear', url: vehicle.rear_image },
        { label: 'Detail', url: vehicle.interior_image },
      ]
      : [
        { label: 'Front', url: vehicle.front_image },
        { label: 'Side', url: vehicle.side_image },
        { label: 'Rear', url: vehicle.rear_image },
        { label: 'Interior', url: vehicle.interior_image },
      ]

    const validSlots = directSlots.filter((s) => Boolean(s.url))
    if (validSlots.length > 0) {
      return validSlots.map((s) => ({
        label: s.label,
        url: resolveImage(s.url),
      }))
    }

    // 2. Structured thumbnails returned by API
    if (Array.isArray(vehicle.thumbnails) && vehicle.thumbnails.length > 0) {
      return vehicle.thumbnails
        .filter((t) => t && t.url)
        .map((t) => ({
          label: t.label,
          url: resolveImage(t.url),
        }))
    }

    // 3. Fallback for catalog vehicle folders
    if (galleryImages.length > 0) {
      const labels = isBike
        ? ['Side', 'Front', 'Rear', 'Detail']
        : ['Front', 'Side', 'Rear', 'Interior']
      return galleryImages.slice(0, 4).map((url, idx) => ({
        label: labels[idx] || `View ${idx + 1}`,
        url: resolveImage(url),
      })).filter((c) => Boolean(c.url))
    }

    return []
  }, [vehicle, galleryImages, isBike])

  // Master slider list: strictly starts with Front photo (thumbnail 0), followed by Side, Rear, Interior
  const sliderImages = useMemo(() => {
    if (thumbnailCards.length > 0) {
      return thumbnailCards.map((c) => c.url)
    }
    return [mainVehicleImage]
  }, [mainVehicleImage, thumbnailCards])

  // Key Features list
  const keyFeatures = useMemo(() => {
    if (isBike) {
      return ['ABS', 'Digital Console', 'LED Lights', 'Slipper Clutch']
    }
    return ['AC', 'Bluetooth', 'Airbags', 'Reverse Camera', 'Cruise Control']
  }, [isBike])

  // Pricing calculations
  const hourlyPrice = useMemo(() => {
    if (!vehicle) return 0
    return getVehicleHourlyPrice(vehicle.name, vehicle.price_per_hour)
  }, [vehicle])

  const dailyPrice = useMemo(() => {
    if (!vehicle) return 0
    return getVehicleDailyPrice(vehicle.name, vehicle.price_per_hour)
  }, [vehicle])

  // Gallery Next/Prev (loops through sliderImages)
  const handleNextPhoto = (e) => {
    if (e) e.stopPropagation()
    setActiveImgIdx((prev) => (prev + 1) % sliderImages.length)
  }

  const handlePrevPhoto = (e) => {
    if (e) e.stopPropagation()
    setActiveImgIdx((prev) => (prev - 1 + sliderImages.length) % sliderImages.length)
  }

  // Handle Book Now Click -> navigates to checkout page
  const handleBookNow = () => {
    if (!vehicle) return
    const cityToUse = selectedCity || localStorage.getItem('selected_city') || 'Rajkot'
    localStorage.setItem('selected_city', cityToUse)
    if (vehicle.id) {
      localStorage.setItem('selected_vehicle_id', String(vehicle.id))
      localStorage.setItem('selected_vehicle_name', vehicle.name)
    }
    const targetType = isBike ? 'bike' : 'car'
    const q = new URLSearchParams({
      type: experience,
      city: cityToUse,
      hub: selectedHub || cityHubs[0] || '',
      vehicle_id: String(vehicle.id || id),
      id: String(vehicle.id || id),
    }).toString()

    const targetId = vehicle?.id || id || (targetType === 'bike' ? 7 : 1)
    navigate(`/booking?vehicle_id=${targetId}&${q}`)
  }

  // Loading State
  if (loading) {
    return (
      <div className="bg-[#F8FAFC] min-h-[75vh] flex items-center justify-center py-16">
        <div className="flex flex-col items-center gap-3">
          <div className="w-12 h-12 border-4 border-[#FFC21A] border-t-[#0B1F3A] rounded-full animate-spin" />
          <p className="text-xs font-bold text-gray-500 uppercase tracking-widest">
            Loading Vehicle Details...
          </p>
        </div>
      </div>
    )
  }

  // Error / Not Found State
  if (error || !vehicle) {
    return (
      <div className="bg-[#F8FAFC] min-h-[70vh] flex flex-col items-center justify-center p-6">
        <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-200 text-center max-w-md w-full">
          <div className="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <AlertCircle className="w-8 h-8" />
          </div>
          <h2 className="text-xl font-black text-[#0B1F3A]">Vehicle Not Found</h2>
          <p className="text-gray-500 text-xs mt-2 mb-6">
            {error || 'The vehicle you are looking for is currently unavailable or has been removed.'}
          </p>
          <div className="flex flex-col sm:flex-row gap-2.5">
            <Link
              to="/"
              className="inline-flex items-center justify-center gap-2 w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-[#0B1F3A] font-extrabold text-xs rounded-xl shadow-xs transition"
            >
              <Home className="w-4 h-4 text-[#FFC21A]" />
              <span>Back to Home</span>
            </Link>
            <Link
              to={isBike ? '/bikes' : '/cars'}
              className="inline-flex items-center justify-center gap-2 w-full py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs rounded-xl shadow transition"
            >
              <ArrowLeft className="w-4 h-4" />
              <span>Back to {isBike ? 'Bikes' : 'Cars'} Fleet</span>
            </Link>
          </div>
        </div>
      </div>
    )
  }

  return (
    <div className="bg-[#F8FAFC] min-h-screen py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* Navigation Breadcrumb / Back Links */}
        <div className="mb-6 flex items-center gap-2.5">
          <button
            type="button"
            onClick={() => {
              if (window.history.length > 1) {
                navigate(-1)
              } else {
                const targetCity = selectedCity || searchParams.get('city') || localStorage.getItem('selected_city') || 'Rajkot'
                navigate(`/vehicles?city=${encodeURIComponent(targetCity)}&type=${isBike ? 'bike' : 'car'}`)
              }
            }}
            className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-gray-200/90 text-xs font-bold text-gray-700 hover:text-[#0B1F3A] hover:bg-gray-50 hover:border-gray-300 transition shadow-2xs cursor-pointer"
          >
            <ArrowLeft className="w-3.5 h-3.5 text-gray-600" />
            <span>Back</span>
          </button>

          <span className="text-gray-300">•</span>

          <Link
            to="/"
            className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-gray-200/90 text-xs font-bold text-gray-700 hover:text-[#0B1F3A] hover:bg-gray-50 hover:border-gray-300 transition shadow-2xs"
          >
            <Home className="w-3.5 h-3.5 text-[#FFC21A]" />
            <span>Home</span>
          </Link>
        </div>

        {/* Two-Column Grid: Image Gallery Left & Details Right */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

          {/* ========================================================
              LEFT COLUMN: LARGE IMAGE GALLERY WITH ARROWS & THUMBNAILS
             ======================================================== */}
          <div className="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 flex flex-col">

            {/* Main Image Container */}
            <div className="relative h-72 sm:h-96 w-full bg-white rounded-2xl flex items-center justify-center px-3 py-3 sm:px-6 sm:py-4 border border-gray-100 overflow-hidden group">

              {/* Type Badge (CAR / BIKE) top-left */}
              <span className="absolute top-4 left-4 bg-[#FFC21A] text-[#0B1F3A] font-black text-[11px] px-3 py-1 rounded shadow-xs uppercase tracking-wider z-10">
                {isBike ? 'BIKE' : 'CAR'}
              </span>

              {/* Availability Status or City Badge top-right */}
              {isNotAvail ? (
                <span className={`absolute top-4 right-4 ${availBadge.wrap} border font-bold text-[11px] px-3.5 py-1 rounded-full shadow-xs uppercase tracking-wider z-10 flex items-center gap-1.5`}>
                  <span className={`w-1.5 h-1.5 rounded-full ${availBadge.dot}`} />
                  <span>{availBadge.label}</span>
                </span>
              ) : (
                <span className="absolute top-4 right-4 bg-[#0B1F3A] text-white font-bold text-[11px] px-3.5 py-1 rounded-full shadow-xs uppercase tracking-wider z-10 flex items-center gap-1.5">
                  <MapPin className="w-3 h-3 text-[#FFC21A]" />
                  <span>{selectedCity}</span>
                </span>
              )}

              {/* Prev / Next navigation arrows */}
              {sliderImages.length > 1 && (
                <>
                  <button
                    type="button"
                    onClick={handlePrevPhoto}
                    aria-label="Previous photo"
                    className="absolute left-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-[#0B1F3A]/70 hover:bg-[#0B1F3A] text-white flex items-center justify-center shadow-md transition z-10 cursor-pointer"
                  >
                    <ChevronLeft className="w-5 h-5" />
                  </button>

                  <button
                    type="button"
                    onClick={handleNextPhoto}
                    aria-label="Next photo"
                    className="absolute right-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-[#0B1F3A]/70 hover:bg-[#0B1F3A] text-white flex items-center justify-center shadow-md transition z-10 cursor-pointer"
                  >
                    <ChevronRight className="w-5 h-5" />
                  </button>
                </>
              )}

              {/* Main Photo Display */}
              <img
                src={sliderImages[activeImgIdx] || mainVehicleImage}
                alt={`${vehicle.name} - View ${activeImgIdx + 1}`}
                className="max-h-full max-w-full object-contain scale-[1.04] transition-all duration-300 pointer-events-none"
                onError={(e) => {
                  e.target.onerror = null
                  e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                }}
              />
            </div>

            {/* Thumbnail Cards: Front, Side, Rear, Interior (Hides any missing photo) */}
            {thumbnailCards.length > 0 && (
              <div
                className={`grid gap-2.5 sm:gap-3 mt-4 pt-3 border-t border-gray-100 ${thumbnailCards.length === 1
                  ? 'grid-cols-1'
                  : thumbnailCards.length === 2
                    ? 'grid-cols-2'
                    : thumbnailCards.length === 3
                      ? 'grid-cols-3'
                      : 'grid-cols-2 sm:grid-cols-4'
                  }`}
              >
                {thumbnailCards.map((card, idx) => {
                  const isActive = activeImgIdx === idx
                  return (
                    <button
                      key={card.label}
                      type="button"
                      onClick={() => setActiveImgIdx(idx)}
                      className={`rounded-2xl border-2 transition-all p-2 flex flex-col items-center justify-center text-center cursor-pointer ${isActive
                        ? 'border-[#FFC21A] ring-2 ring-[#FFC21A]/30 bg-amber-50/50 shadow-xs scale-[1.02]'
                        : 'border-gray-200 bg-white hover:border-gray-300'
                        }`}
                    >
                      <div className="h-14 sm:h-16 w-full flex items-center justify-center overflow-hidden mb-1">
                        <img
                          src={card.url}
                          alt={card.label}
                          className="max-h-full max-w-full object-contain scale-[1.05]"
                          onError={(e) => {
                            e.target.onerror = null
                            e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                          }}
                        />
                      </div>
                      <span
                        className={`text-[11px] font-bold ${isActive ? 'text-[#0B1F3A]' : 'text-gray-500'
                          }`}
                      >
                        [{card.label}]
                      </span>
                    </button>
                  )
                })}
              </div>
            )}

          </div>

          {/* ========================================================
              RIGHT COLUMN: VEHICLE DETAILS & CTA
             ======================================================== */}
          <div className="lg:col-span-6 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 flex flex-col justify-between">
            <div className="space-y-6">

              {/* Brand and Vehicle Name */}
              <div>
                <span className="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">
                  {vehicle.brand || (vehicle.name ? vehicle.name.split(' ')[0] : 'RideRent')}
                </span>
                <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
                  {vehicle.name}
                </h1>

                {/* Price Display: Daily */}
                <div className="flex items-baseline gap-2 mt-2">
                  <span className="text-3xl font-black text-[#0B1F3A]">
                    ₹{Number(hourlyPrice || 0).toLocaleString('en-IN')}
                  </span>
                  <span className="text-sm font-semibold text-gray-500">
                    / day
                  </span>
                </div>
              </div>

              {/* Specs Row with 3 Styled Rounded Boxes */}
              <div className="grid grid-cols-3 gap-3">
                <div className="bg-[#F8FAFC] border border-gray-100 rounded-2xl p-3 text-center">
                  <span className="text-[11px] font-medium text-gray-400 block mb-0.5">
                    Seats
                  </span>
                  <span className="text-sm font-bold text-[#0B1F3A]">
                    {vehicle.seats || (isBike ? 2 : 5)}
                  </span>
                </div>

                <div className="bg-[#F8FAFC] border border-gray-100 rounded-2xl p-3 text-center">
                  <span className="text-[11px] font-medium text-gray-400 block mb-0.5">
                    Fuel
                  </span>
                  <span className="text-sm font-bold text-[#0B1F3A]">
                    {vehicle.fuel_type || 'Petrol'}
                  </span>
                </div>

                <div className="bg-[#F8FAFC] border border-gray-100 rounded-2xl p-3 text-center">
                  <span className="text-[11px] font-medium text-gray-400 block mb-0.5">
                    Transmission
                  </span>
                  <span className="text-sm font-bold text-[#0B1F3A]">
                    {vehicle.transmission || (isBike ? 'Manual' : 'Auto')}
                  </span>
                </div>
              </div>

              {/* Key Features Section */}
              <div>
                <h3 className="text-xs font-black text-[#0B1F3A] uppercase tracking-wider mb-2.5">
                  KEY FEATURES
                </h3>
                <div className="flex flex-wrap gap-2">
                  {keyFeatures.map((feat) => (
                    <span
                      key={feat}
                      className="bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1.5 rounded-full"
                    >
                      {feat}
                    </span>
                  ))}
                </div>
              </div>

              {/* City & Pickup Hub Section */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                {/* Fixed City */}
                <div>
                  <label className="text-xs font-black text-[#0B1F3A] uppercase tracking-wider block mb-2">
                    CITY
                  </label>
                  <div className="w-full bg-[#F1F5F9] border border-gray-200/90 rounded-2xl px-4 py-3 text-xs font-black text-[#0B1F3A] flex items-center justify-between shadow-2xs select-none">
                    <span className="flex items-center gap-2">
                      <span className="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                      <span>{selectedCity}</span>
                    </span>
                    <MapPin className="w-4 h-4 text-[#FFC21A]" />
                  </div>
                </div>

                {/* Pickup Hub Section */}
                <div>
                  <label className="text-xs font-black text-[#0B1F3A] uppercase tracking-wider block mb-2">
                    PICKUP HUB
                  </label>
                  <div className="relative">
                    <select
                      value={selectedHub}
                      onChange={(e) => setSelectedHub(e.target.value)}
                      className="w-full bg-[#F8FAFC] border border-gray-200 rounded-2xl px-4 py-3 text-xs font-bold text-[#0B1F3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] focus:border-[#FFC21A] transition shadow-2xs appearance-none cursor-pointer pr-10"
                    >
                      {cityHubs.map((hub) => (
                        <option key={hub} value={hub}>
                          {hub}
                        </option>
                      ))}
                    </select>
                    <MapPin className="w-4 h-4 text-[#0B1F3A] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                  </div>
                </div>
              </div>

              {/* Driving Experience Options */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                {/* Self-Drive Card */}
                <button
                  type="button"
                  onClick={() => setExperience('self_drive')}
                  className={`p-3.5 rounded-2xl border text-left transition cursor-pointer ${experience === 'self_drive'
                    ? 'bg-[#0B1F3A] text-white border-[#0B1F3A] shadow-md'
                    : 'bg-white text-gray-700 border-gray-200 hover:border-gray-300'
                    }`}
                >
                  <div className="flex items-center gap-2 mb-1">
                    <KeyRound
                      className={`w-4 h-4 ${experience === 'self_drive' ? 'text-[#FFC21A]' : 'text-[#0B1F3A]'
                        }`}
                    />
                    <span className="text-xs font-extrabold">Self-Drive</span>
                  </div>
                  <p
                    className={`text-[11px] leading-snug ${experience === 'self_drive' ? 'text-gray-300' : 'text-gray-400'
                      }`}
                  >
                    Drive yourself, ₹1,000 refundable deposit
                  </p>
                </button>

                {/* With Driver Card */}
                <button
                  type="button"
                  onClick={() => setExperience('with_driver')}
                  className={`p-3.5 rounded-2xl border text-left transition cursor-pointer ${experience === 'with_driver'
                    ? 'bg-[#0B1F3A] text-white border-[#0B1F3A] shadow-md'
                    : 'bg-white text-gray-700 border-gray-200 hover:border-gray-300'
                    }`}
                >
                  <div className="flex items-center gap-2 mb-1">
                    <UserCheck
                      className={`w-4 h-4 ${experience === 'with_driver' ? 'text-[#FFC21A]' : 'text-[#0B1F3A]'
                        }`}
                    />
                    <span className="text-xs font-extrabold">With Driver</span>
                  </div>
                  <p
                    className={`text-[11px] leading-snug ${experience === 'with_driver' ? 'text-gray-300' : 'text-gray-400'
                      }`}
                  >
                    Chauffeur included, zero deposit
                  </p>
                </button>
              </div>

            </div>

            {/* Prominent Yellow Book Now Button */}
            <div className="mt-8 pt-4 border-t border-gray-100">
              {isNotAvail ? (
                <button
                  type="button"
                  disabled
                  className="w-full py-4 bg-gray-100 text-gray-400 font-black text-base rounded-2xl border border-gray-200 flex items-center justify-center gap-2 cursor-not-allowed"
                >
                  <span>Book Now (Disabled)</span>
                </button>
              ) : (
                <button
                  type="button"
                  onClick={handleBookNow}
                  className="w-full py-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-base rounded-2xl shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 active:scale-[0.99] cursor-pointer"
                >
                  <span>Book Now</span>
                  <ArrowRight className="w-5 h-5 stroke-[2.5]" />
                </button>
              )}
            </div>

          </div>

        </div>

      </div>
    </div>
  )
}
