import { useState, useEffect, useMemo, useCallback, useRef } from 'react'
import { useSearchParams } from 'react-router-dom'

/**
 * Standard Coordinates for Gujarat & Mumbai Service Cities
 */
export const CITY_COORDINATES = {
  Ahmedabad: { lat: 23.0225, lng: 72.5714 },
  Surat: { lat: 21.1702, lng: 72.8311 },
  Vadodara: { lat: 22.3072, lng: 73.1812 },
  Rajkot: { lat: 22.3039, lng: 70.8022 },
  Mumbai: { lat: 19.0760, lng: 72.8777 },
  Morbi: { lat: 22.8173, lng: 70.8370 },
  Gandhinagar: { lat: 23.2156, lng: 72.6369 },
}

/**
 * Haversine formula to compute great-circle distance between two points in km
 */
export function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
  if (lat1 == null || lon1 == null || lat2 == null || lon2 == null) return null
  const R = 6371 // Earth radius in km
  const dLat = ((lat2 - lat1) * Math.PI) / 180
  const dLon = ((lon2 - lon1) * Math.PI) / 180
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos((lat1 * Math.PI) / 180) *
      Math.cos((lat2 * Math.PI) / 180) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2)
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))
  return Math.round(R * c * 10) / 10 // Rounded to 1 decimal
}

/**
 * Custom hook to manage comprehensive fleet filters, price range, distance, geolocation, and URL sync
 */
export function useVehicleFilters(rawVehicles = [], defaultType = '') {
  const [searchParams, setSearchParams] = useSearchParams()

  // 1. Initial State from URL params
  const initialCity = searchParams.get('city') || ''
  const initialSearch = searchParams.get('search') || ''
  const initialType = searchParams.get('type') || searchParams.get('vehicle_type') || defaultType || ''
  const initialMin = searchParams.get('min') || searchParams.get('min_price') || ''
  const initialMax = searchParams.get('max') || searchParams.get('max_price') || ''
  const initialDistance = searchParams.get('distance') || ''
  const initialSort = searchParams.get('sort') || 'popularity'

  const [city, setCity] = useState(initialCity)
  const [search, setSearch] = useState(initialSearch)
  const [vehicleType, setVehicleType] = useState(initialType)
  const [minPrice, setMinPrice] = useState(initialMin)
  const [maxPrice, setMaxPrice] = useState(initialMax)
  const [distance, setDistance] = useState(initialDistance)
  const [sortBy, setSortBy] = useState(initialSort)

  // Debounced values for performance (300ms)
  const [debouncedMin, setDebouncedMin] = useState(minPrice)
  const [debouncedMax, setDebouncedMax] = useState(maxPrice)
  const [debouncedDistance, setDebouncedDistance] = useState(distance)

  // 2. Geolocation State
  const [userLocation, setUserLocation] = useState(null)
  const [isGeolocationActive, setIsGeolocationActive] = useState(false)
  const [locationNote, setLocationNote] = useState(null)

  // Automatic Min / Max from vehicles data
  const { dbMinPrice, dbMaxPrice } = useMemo(() => {
    if (!rawVehicles || rawVehicles.length === 0) {
      return { dbMinPrice: 100, dbMaxPrice: 3000 }
    }
    const prices = rawVehicles
      .map((v) => Number(v.price_per_hour))
      .filter((p) => !isNaN(p) && p > 0)
    if (prices.length === 0) return { dbMinPrice: 100, dbMaxPrice: 3000 }
    return {
      dbMinPrice: Math.floor(Math.min(...prices)),
      dbMaxPrice: Math.ceil(Math.max(...prices)),
    }
  }, [rawVehicles])

  // Debounce price and distance updates by 300ms
  useEffect(() => {
    const timer = setTimeout(() => {
      setDebouncedMin(minPrice)
      setDebouncedMax(maxPrice)
      setDebouncedDistance(distance)
    }, 300)
    return () => clearTimeout(timer)
  }, [minPrice, maxPrice, distance])

  // Update effective user location when city changes or geolocation resolves
  useEffect(() => {
    const selectedCityKey = city && CITY_COORDINATES[city] ? city : 'Ahmedabad'
    const fallbackCoord = CITY_COORDINATES[selectedCityKey] || CITY_COORDINATES.Ahmedabad

    if (!navigator.geolocation) {
      setUserLocation({ ...fallbackCoord, isUserGeo: false })
      setLocationNote('Location off che, city center mujab distance batavi rahya chhe')
      return
    }

    navigator.geolocation.getCurrentPosition(
      (pos) => {
        setUserLocation({
          lat: pos.coords.latitude,
          lng: pos.coords.longitude,
          isUserGeo: true,
        })
        setIsGeolocationActive(true)
        setLocationNote(null)
      },
      (err) => {
        // Fallback to city center
        setUserLocation({ ...fallbackCoord, isUserGeo: false })
        setIsGeolocationActive(false)
        setLocationNote('Location off che, city center mujab distance batavi rahya chhe')
      },
      { timeout: 5000, maximumAge: 60000 }
    )
  }, [city])

  // 3. Sync State to URL Query Parameters
  const isInitialMount = useRef(true)
  useEffect(() => {
    if (isInitialMount.current) {
      isInitialMount.current = false
      return
    }

    const params = new URLSearchParams()
    if (city && city !== 'all') params.set('city', city)
    if (search.trim()) params.set('search', search.trim())
    if (vehicleType && vehicleType !== 'all') params.set('type', vehicleType)
    if (debouncedMin !== '' && Number(debouncedMin) > dbMinPrice) params.set('min', debouncedMin)
    if (debouncedMax !== '' && Number(debouncedMax) < dbMaxPrice) params.set('max', debouncedMax)
    if (debouncedDistance) params.set('distance', debouncedDistance)
    if (sortBy && sortBy !== 'popularity') params.set('sort', sortBy)

    setSearchParams(params, { replace: true })
  }, [city, search, vehicleType, debouncedMin, debouncedMax, debouncedDistance, sortBy, dbMinPrice, dbMaxPrice, setSearchParams])

  // 4. Derive vehicle distances & Filtered List
  const { filteredVehicles, totalCount, filteredCount } = useMemo(() => {
    const total = rawVehicles.length

    // Step A: Calculate distances for each vehicle
    const withDistance = rawVehicles.map((v) => {
      let lat = v.latitude
      let lng = v.longitude

      // Fallback coordinate mapping if DB doesn't have lat/lng
      if (lat == null || lng == null) {
        const cityCoord = CITY_COORDINATES[v.city] || CITY_COORDINATES.Ahmedabad
        if (cityCoord) {
          // Deterministic minor offset per vehicle ID for distinct points
          const offset = ((v.id % 7) - 3) * 0.015
          lat = cityCoord.lat + offset
          lng = cityCoord.lng + offset
        }
      }

      let dist = null
      if (userLocation && lat != null && lng != null) {
        dist = calculateHaversineDistance(userLocation.lat, userLocation.lng, lat, lng)
      }

      return {
        ...v,
        computedLatitude: lat,
        computedLongitude: lng,
        distanceKm: dist,
        showDistanceStatus: true,
      }
    })

    // Step B: Filter
    let list = withDistance.filter((v) => {
      // 1. Vehicle Type
      if (vehicleType && vehicleType !== 'all') {
        const vt = vehicleType.toLowerCase()
        if (vt === 'car' || vt === 'bike') {
          if ((v.type || '').toLowerCase() !== vt) return false
        } else if (['suv', 'hatchback', 'sedan'].includes(vt)) {
          const name = (v.name || '').toLowerCase()
          const brand = (v.brand || '').toLowerCase()
          const desc = (v.description || '').toLowerCase()
          const text = `${name} ${brand} ${desc}`

          if (vt === 'suv' && !(text.includes('suv') || text.includes('creta') || text.includes('xuv') || text.includes('nexon') || text.includes('punch') || text.includes('thar') || text.includes('seltos') || text.includes('innova'))) {
            return false
          }
          if (vt === 'hatchback' && !(text.includes('hatchback') || text.includes('swift') || text.includes('i20'))) {
            return false
          }
          if (vt === 'sedan' && !(text.includes('sedan') || text.includes('corolla') || text.includes('city') || text.includes('ertiga'))) {
            return false
          }
        }
      }

      // 2. City
      if (city && city !== 'all') {
        if ((v.city || '').toLowerCase() !== city.toLowerCase()) return false
      }

      // 3. Search Query
      if (search.trim()) {
        const q = search.trim().toLowerCase()
        const match =
          (v.name || '').toLowerCase().includes(q) ||
          (v.brand || '').toLowerCase().includes(q) ||
          (v.city || '').toLowerCase().includes(q) ||
          (v.description || '').toLowerCase().includes(q)
        if (!match) return false
      }

      // 4. Price Range (Hourly)
      const price = Number(v.price_per_hour) || 0
      if (debouncedMin !== '' && !isNaN(Number(debouncedMin))) {
        if (price < Number(debouncedMin)) return false
      }
      if (debouncedMax !== '' && !isNaN(Number(debouncedMax))) {
        if (price > Number(debouncedMax)) return false
      }

      // 5. Distance Filter
      if (debouncedDistance !== '' && !isNaN(Number(debouncedDistance))) {
        const maxDist = Number(debouncedDistance)
        // Rule: If lat/lng unavailable, do NOT exclude (show "Distance unavailable")
        if (v.distanceKm != null && v.distanceKm > maxDist) {
          return false
        }
      }

      return true
    })

    // Step C: Sort
    list.sort((a, b) => {
      if (sortBy === 'price_asc') {
        return (Number(a.price_per_hour) || 0) - (Number(b.price_per_hour) || 0)
      }
      if (sortBy === 'price_desc') {
        return (Number(b.price_per_hour) || 0) - (Number(a.price_per_hour) || 0)
      }
      if (sortBy === 'nearest') {
        const da = a.distanceKm != null ? a.distanceKm : 999999
        const db = b.distanceKm != null ? b.distanceKm : 999999
        return da - db
      }
      // Default: popularity (featured first, then ID)
      if (b.is_featured !== a.is_featured) {
        return b.is_featured ? 1 : -1
      }
      return (a.id || 0) - (b.id || 0)
    })

    return {
      filteredVehicles: list,
      totalCount: total,
      filteredCount: list.length,
    }
  }, [rawVehicles, vehicleType, city, search, debouncedMin, debouncedMax, debouncedDistance, sortBy, userLocation])

  // Reset all filters to default
  const resetFilters = useCallback(() => {
    setCity('')
    setSearch('')
    setVehicleType(defaultType || 'all')
    setMinPrice('')
    setMaxPrice('')
    setDistance('')
    setSortBy('popularity')
    setSearchParams({}, { replace: true })
  }, [defaultType, setSearchParams])

  return {
    // Current filter states
    city,
    setCity,
    search,
    setSearch,
    vehicleType,
    setVehicleType,
    minPrice,
    setMinPrice,
    maxPrice,
    setMaxPrice,
    distance,
    setDistance,
    sortBy,
    setSortBy,
    // Automatic bounds
    dbMinPrice,
    dbMaxPrice,
    // Geolocation info
    userLocation,
    isGeolocationActive,
    locationNote,
    // Result
    filteredVehicles,
    totalCount,
    filteredCount,
    resetFilters,
  }
}

