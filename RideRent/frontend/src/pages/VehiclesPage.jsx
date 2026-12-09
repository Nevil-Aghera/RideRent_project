import { useState, useEffect, useMemo, useCallback } from 'react'
import { useSearchParams, useNavigate, Link } from 'react-router-dom'
import {
  Car,
  Bike,
  Search,
  Users,
  Fuel,
  Gauge,
  Heart,
  ArrowRight,
  ArrowLeft,
  Sparkles,
  MapPin,
} from 'lucide-react'
import api, { resolveImageUrl } from '../api'
import { VEHICLES_CATALOG, getVehicleDailyPrice } from '../data/vehicleCatalog'
import { useWishlist } from '../context/WishlistContext'
import { useActiveBookedVehicles } from '../services/bookingService'
import { getVehicleAvailabilityInfo } from '../utils/availabilityStatus'

// Helper to get studio image for vehicle
function getVehiclePhoto(vehicle) {
  if (vehicle.main_image) return resolveImageUrl(vehicle.main_image)
  if (vehicle.image_url) return resolveImageUrl(vehicle.image_url)
  if (vehicle.front_image) return resolveImageUrl(vehicle.front_image)
  if (vehicle.side_image) return resolveImageUrl(vehicle.side_image)

  const name = (vehicle.name || '').toLowerCase()
  if (name.includes('bmw')) return '/images/vehicles/bmw-3-series/1-front.jpg'
  if (name.includes('corolla')) return '/images/vehicles/toyota-corolla/1-front.jpg'
  if (name.includes('creta')) return '/images/vehicles/hyundai-creta/1-front.jpg'
  if (name.includes('swift')) return '/images/vehicles/maruti-suzuki-swift/1-front.jpg'
  if (name.includes('ertiga')) return '/images/vehicles/maruti-ertiga/1-front.jpg'
  if (name.includes('baleno')) return '/images/vehicles/maruti-baleno/1-front.jpg'
  if (name.includes('thar')) return '/images/vehicles/mahindra-thar/1-front.jpg'
  if (name.includes('scorpio')) return '/images/vehicles/mahindra-scorpio-n/1-front.jpg'
  if (name.includes('innova')) return '/images/vehicles/toyota-innova-crysta/1-front.jpg'
  if (name.includes('fortuner')) return '/images/vehicles/toyota-fortuner/1-front.jpg'
  if (name.includes('nexon')) return '/images/vehicles/tata-nexon/1-front.jpg'
  if (name.includes('punch')) return '/images/vehicles/tata-punch/1-front.jpg'
  if (name.includes('r15')) return '/images/vehicles/yamaha-r15/1-side.jpg'
  if (name.includes('mt-15') || name.includes('mt 15')) return '/images/vehicles/yamaha-mt-15/1-side.jpg'
  if (name.includes('pulsar 150')) return '/images/vehicles/bajaj-pulsar-150/1-side.jpg'
  if (name.includes('pulsar') || name.includes('ns200')) return '/images/vehicles/bajaj-pulsar-ns200/1-side.jpg'
  if (name.includes('classic 350') || name.includes('classic')) return '/images/vehicles/royal-enfield-classic-350/1-side.jpg'
  if (name.includes('hunter')) return '/images/vehicles/royal-enfield-hunter-350/1-side.jpg'
  if (name.includes('himalayan')) return '/images/vehicles/royal-enfield-himalayan/1-side.jpg'
  if (name.includes('activa')) return '/images/vehicles/honda-activa/1-side.jpg'
  if (name.includes('jupiter')) return '/images/vehicles/tvs-jupiter/1-side.jpg'
  if (name.includes('dominar')) return '/images/vehicles/bajaj-dominar-400/1-side.jpg'
  if (name.includes('duke')) return '/images/vehicles/ktm-duke-200/1-side.jpg'

  return '/images/vehicles/vehicle-placeholder.svg'
}

export default function VehiclesPage({ defaultType = null }) {
  const [searchParams, setSearchParams] = useSearchParams()
  const navigate = useNavigate()
  const { isWishlisted, toggleWishlist } = useWishlist()
  const { isVehicleBooked } = useActiveBookedVehicles()

  // 1. Two Main Categories: Car Rental & Bike Rental
  const urlCategory = searchParams.get('category') || searchParams.get('type') || defaultType || 'car'
  const [selectedCategory, setSelectedCategory] = useState(
    urlCategory.toLowerCase().includes('bike') ? 'bike' : 'car'
  )

  // 2. Search query inside current category
  const [searchQuery, setSearchQuery] = useState('')

  // 3. Vehicles Data - Start immediately with catalog for 0ms instant display (no skeleton delay)
  const [apiVehicles, setApiVehicles] = useState(VEHICLES_CATALOG)
  const [loading, setLoading] = useState(false)

  // Sync category with URL searchParams
  useEffect(() => {
    const cat = searchParams.get('category') || searchParams.get('type') || defaultType
    if (cat) {
      setSelectedCategory(cat.toLowerCase().includes('bike') ? 'bike' : 'car')
    }
  }, [searchParams, defaultType])

  // Fetch live vehicles from Laravel backend in background and merge
  const fetchLiveVehicles = useCallback(() => {
    api
      .get('/vehicles', { params: { all: 1 } })
      .then((res) => {
        const list = Array.isArray(res.data?.data) ? res.data.data : []
        if (list.length > 0) {
          // Merge API vehicles with VEHICLES_CATALOG without duplicates
          const merged = [...list]
          VEHICLES_CATALOG.forEach((catItem) => {
            if (!merged.some((m) => m.id === catItem.id || m.name?.toLowerCase() === catItem.name?.toLowerCase())) {
              merged.push(catItem)
            }
          })
          setApiVehicles(merged)
        }
      })
      .catch(() => {
        // Keep VEHICLES_CATALOG on any error
      })
  }, [])

  useEffect(() => {
    fetchLiveVehicles()

    const handleSync = () => {
      fetchLiveVehicles()
    }

    window.addEventListener('riderent-booking-updated', handleSync)
    window.addEventListener('storage', handleSync)
    window.addEventListener('focus', handleSync)

    // Auto-poll every 20 seconds only when tab is visible so server is never overloaded
    const pollInterval = setInterval(() => {
      if (!document.hidden) {
        fetchLiveVehicles()
      }
    }, 20000)

    return () => {
      window.removeEventListener('riderent-booking-updated', handleSync)
      window.removeEventListener('storage', handleSync)
      window.removeEventListener('focus', handleSync)
      clearInterval(pollInterval)
    }
  }, [fetchLiveVehicles])

  // Source list - strictly deduplicated so every vehicle model appears strictly ONCE
  const allVehicles = useMemo(() => {
    const list = apiVehicles && apiVehicles.length > 0 ? apiVehicles : VEHICLES_CATALOG
    const unique = []
    const seen = new Set()
    for (const v of list) {
      const norm = (v.name || '').trim().toLowerCase()
      if (!norm || seen.has(norm)) continue
      seen.add(norm)
      unique.push(v)
    }
    return unique
  }, [apiVehicles])

  // Filter by category (Car or Bike) and search query - shows ALL cars / ALL bikes
  const filteredVehicles = useMemo(() => {
    return allVehicles.filter((v) => {
      const vType = (v.type || v.category || 'car').toLowerCase()
      const isCar = vType === 'car'
      const isBike = vType === 'bike' || vType === 'activa' || vType === 'scooter'

      if (selectedCategory === 'car' && !isCar) return false
      if (selectedCategory === 'bike' && !isBike) return false

      if (searchQuery.trim()) {
        const q = searchQuery.toLowerCase().trim()
        const nameMatch = (v.name || '').toLowerCase().includes(q)
        const brandMatch = (v.brand || '').toLowerCase().includes(q)
        const modelMatch = (v.model || '').toLowerCase().includes(q)
        if (!nameMatch && !brandMatch && !modelMatch) return false
      }

      return true
    })
  }, [allVehicles, selectedCategory, searchQuery])

  const handleCategoryChange = (cat) => {
    setSelectedCategory(cat)
    setSearchParams((prev) => {
      const next = new URLSearchParams(prev)
      next.set('type', cat)
      return next
    })
  }

  const isCarActive = selectedCategory === 'car'

  // Count ALL available cars & bikes across entire fleet
  const carsCount = useMemo(() => {
    return allVehicles.filter((v) => (v.type || v.category || 'car').toLowerCase() === 'car').length
  }, [allVehicles])

  const bikesCount = useMemo(() => {
    return allVehicles.filter((v) => {
      const vType = (v.type || v.category || '').toLowerCase()
      return vType === 'bike' || vType === 'activa' || vType === 'scooter'
    }).length
  }, [allVehicles])

  return (
    <div className="bg-[#F8FAFC] min-h-screen py-8 sm:py-12 text-[#0B1F3A]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {/* Back Navigation Button */}
        <div>
          <button
            type="button"
            onClick={() => {
              if (window.history.length > 2) {
                navigate(-1)
              } else {
                navigate('/')
              }
            }}
            className="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-gray-600 hover:text-[#0B1F3A] bg-white px-4 py-2 rounded-2xl border border-gray-200/90 shadow-2xs hover:border-gray-300 transition cursor-pointer active:scale-95"
          >
            <ArrowLeft className="w-4 h-4 text-[#FF5E00]" />
            <span>Back to Home</span>
          </button>
        </div>

        {/* ========================================================
            TOP HEADER BAR (Replaces sidebar: Category Switcher + Search)
           ======================================================== */}
        <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

          <div>
            <span className="text-[11px] font-black uppercase tracking-wider text-[#FF5E00] block mb-1">
              {isCarActive ? 'CARS FLEET' : 'BIKES & SCOOTERS'}
            </span>
            <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
              {isCarActive ? 'Car Rental' : 'Bike Rental'}
            </h1>
            <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
              {isCarActive
                ? 'Premium inspected cars for comfortable city commutes and highway journeys'
                : 'High-performance motorcycles and fuel-efficient gearless scooters for swift travel'}
            </p>
          </div>

          <div className="flex items-center gap-3">
            {/* Search Input */}
            <div className="relative w-full sm:w-72">
              <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder={isCarActive ? 'Search cars (Ertiga, BMW...)' : 'Search bikes (Pulsar, MT-15...)'}
                className="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-gray-200 rounded-2xl text-xs font-semibold text-[#0B1F3A] placeholder-gray-400 focus:outline-none focus:border-[#FFC21A] focus:ring-1 focus:ring-[#FFC21A] transition"
              />
            </div>
          </div>

        </div>

        {/* ========================================================
            FULL-WIDTH VEHICLES GRID (3 columns on desktop, responsive)
           ======================================================== */}
        {loading ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {Array.from({ length: 6 }).map((_, i) => (
              <div key={i} className="h-80 bg-white rounded-3xl animate-pulse border border-gray-100" />
            ))}
          </div>
        ) : filteredVehicles.length === 0 ? (
          <div className="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm max-w-lg mx-auto">
            <div className="w-16 h-16 rounded-full bg-amber-50 text-[#FFC21A] flex items-center justify-center mx-auto mb-4">
              {isCarActive ? <Car className="w-8 h-8" /> : <Bike className="w-8 h-8" />}
            </div>
            <h3 className="text-lg font-black text-[#0B1F3A]">No vehicles found</h3>
            <p className="text-xs text-gray-500 mt-1 mb-4">
              No matching {isCarActive ? 'cars' : 'bikes'} found for &quot;{searchQuery}&quot;.
            </p>
            <button
              type="button"
              onClick={() => setSearchQuery('')}
              className="py-2.5 px-5 bg-[#FFC21A] text-[#0B1F3A] font-bold text-xs rounded-xl shadow-xs cursor-pointer"
            >
              Clear Search Filter
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {filteredVehicles.map((vehicle) => {
              const photo = getVehiclePhoto(vehicle)
              // Accurate daily price without multiplication multiplier
              const dailyPrice = getVehicleDailyPrice(
                vehicle.name,
                vehicle.price_per_day || vehicle.price_per_hour || (isCarActive ? 1800 : 500)
              )
              const seats = vehicle.seats || (isCarActive ? 5 : 2)
              const fuel = vehicle.fuel_type || 'Petrol'
              const transmission = vehicle.transmission || (isCarActive ? 'AT' : 'Manual')
              const brand = vehicle.brand || (vehicle.name ? vehicle.name.split(' ')[0] : 'RideRent')
              const year = vehicle.year || '2023'
              const { isNotAvail, badge: availBadge } = getVehicleAvailabilityInfo(vehicle, isVehicleBooked)

              return (
                <div
                  key={vehicle.id}
                  className="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 p-5 flex flex-col group overflow-hidden"
                >
                  {/* Vehicle Photo Container (Fixed height h-48) */}
                  <div
                    onClick={
                      isNotAvail
                        ? undefined
                        : () => {
                            localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                            localStorage.setItem('selected_vehicle_name', vehicle.name)
                            if (vehicle.city) localStorage.setItem('selected_city', vehicle.city)
                            navigate(`/booking?vehicle_id=${vehicle.id}`)
                          }
                    }
                    className={`h-48 w-full bg-[#FAFBFD] rounded-2xl flex items-center justify-center p-3 relative overflow-hidden mb-3 transition-transform shrink-0 ${
                      isNotAvail ? 'cursor-not-allowed opacity-90' : 'cursor-pointer group-hover:scale-[1.02]'
                    }`}
                    title={isNotAvail ? `${vehicle.name} is currently not available` : `Book ${vehicle.name} now`}
                  >
                    <img
                      src={photo}
                      alt={vehicle.name}
                      className="h-36 max-w-full object-contain pointer-events-none mix-blend-multiply"
                      onError={(e) => {
                        e.target.onerror = null
                        e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                      }}
                    />

                    {/* Tag: Car / Bike */}
                    <span className="absolute top-3 left-3 bg-[#FFC21A] text-[#0B1F3A] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full shadow-2xs uppercase tracking-wider">
                      {isCarActive ? 'CAR' : 'BIKE'}
                    </span>

                    {/* Availability Badge */}
                    <span className={`absolute top-3 right-3 ${availBadge.wrap} border text-[10px] font-extrabold px-2.5 py-0.5 rounded-full flex items-center gap-1 shadow-2xs pointer-events-none`}>
                      <span className={`w-1.5 h-1.5 rounded-full ${availBadge.dot}`} />
                      <span>{availBadge.label}</span>
                    </span>

                    {/* Wishlist Heart */}
                    <button
                      type="button"
                      onClick={(e) => {
                        e.stopPropagation()
                        toggleWishlist(vehicle)
                      }}
                      className="absolute bottom-3 right-3 w-8 h-8 rounded-full bg-white/95 hover:bg-white shadow-xs border border-gray-100 flex items-center justify-center cursor-pointer transition active:scale-90"
                      title="Save to Wishlist"
                    >
                      <Heart
                        className={`w-4 h-4 ${isWishlisted(vehicle.id) ? 'text-red-500 fill-red-500' : 'text-gray-400'
                          }`}
                      />
                    </button>
                  </div>

                  {/* Title */}
                  <h3
                    onClick={() => {
                      localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                      localStorage.setItem('selected_vehicle_name', vehicle.name)
                      if (vehicle.city) localStorage.setItem('selected_city', vehicle.city)
                      navigate(`/booking?vehicle_id=${vehicle.id}`)
                    }}
                    className="text-base font-black text-[#0B1F3A] truncate tracking-tight cursor-pointer hover:text-[#FF5E00] transition h-6 block"
                    title={`Book ${vehicle.name} now`}
                  >
                    {vehicle.name}
                  </h3>

                  {/* Subtitle / Model Year */}
                  <p className="text-xs font-semibold text-gray-400 mb-3 h-4 truncate">
                    {brand} • {year}
                  </p>

                  {/* Specs Row with Icons */}
                  <div className="flex items-center gap-3 text-[11px] font-bold text-gray-500 mb-3 pb-3 border-b border-gray-100 h-8 shrink-0">
                    <span className="flex items-center gap-1">
                      <Users className="w-3.5 h-3.5 text-gray-400" />
                      <span>{seats} Seats</span>
                    </span>
                    <span>•</span>
                    <span className="flex items-center gap-1">
                      <Fuel className="w-3.5 h-3.5 text-gray-400" />
                      <span>{fuel}</span>
                    </span>
                    <span>•</span>
                    <span className="flex items-center gap-1">
                      <Gauge className="w-3.5 h-3.5 text-gray-400" />
                      <span>{transmission}</span>
                    </span>
                  </div>

                  {/* Pricing Row & Action Buttons */}
                  <div className="space-y-3">
                    {/* Price */}
                    <div className="flex items-baseline gap-1">
                      <span className="text-xl font-black text-[#0B1F3A]">
                        ₹{Number(dailyPrice).toLocaleString('en-IN')}
                      </span>
                      <span className="text-xs font-semibold text-gray-400">/ day</span>
                    </div>

                    {/* Action Button: Book Now */}
                    <div>
                      {isNotAvail ? (
                        <button
                          type="button"
                          disabled
                          className="w-full py-2.5 px-4 rounded-xl bg-gray-100 text-gray-400 font-black text-xs text-center cursor-not-allowed border border-gray-200"
                        >
                          Book Now (Disabled)
                        </button>
                      ) : (
                        <button
                          type="button"
                          onClick={() => {
                            localStorage.setItem('selected_vehicle_id', String(vehicle.id))
                            localStorage.setItem('selected_vehicle_name', vehicle.name)
                            if (vehicle.city) localStorage.setItem('selected_city', vehicle.city)
                            navigate(`/booking?vehicle_id=${vehicle.id}&type=${isCarActive ? 'without_driver' : 'without_driver'}`)
                          }}
                          className="w-full py-2.5 px-4 rounded-xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs text-center transition shadow-xs active:scale-95 cursor-pointer"
                        >
                          Book Now
                        </button>
                      )}
                    </div>
                  </div>

                </div>
              )
            })}
          </div>
        )}

      </div>
    </div>
  )
}
