import React, { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { Users, Fuel, Gauge, MapPin, Heart, ChevronLeft, ChevronRight } from 'lucide-react'
import { getVehicleHourlyPrice, getVehicleDailyPrice } from '../data/vehicleCatalog'
import { resolveImageUrl } from '../api'
import { useWishlist } from '../context/WishlistContext'
import { useActiveBookedVehicles } from '../services/bookingService'
import { getVehicleAvailabilityInfo } from '../utils/availabilityStatus'

export default function VehicleCard({
  vehicle,
  onBookNow,
  onViewDetails,
  bookingType = 'self_drive',
  variant = 'standard',
  actionLabel = 'Book Now',
}) {
  const navigate = useNavigate()
  const { isWishlisted, toggleWishlist } = useWishlist()
  const [currentImgIndex, setCurrentImgIndex] = useState(0)

  if (!vehicle) return null

  const isBike = vehicle.type === 'bike'
  const wishlisted = isWishlisted(vehicle.id)

  const handleHeartClick = (e) => {
    e.preventDefault()
    e.stopPropagation()
    toggleWishlist(vehicle)
  }

  const resolveImage = (url) => resolveImageUrl(url)

  // Multi-angle studio images resolution:
  // Cars: Front, Side, Rear, Interior
  // Bikes: Side, Front, Rear, Close-Up/Detail
  const getStudioImagesList = () => {
    // 1. HIGHEST PRIORITY: Admin uploaded images or database images
    // For cars, front_image is the primary front view matching the detail page!
    const primaryImg = isBike
      ? (vehicle.side_image || vehicle.front_image || vehicle.main_image || vehicle.image_url)
      : (vehicle.front_image || vehicle.main_image || vehicle.image_url)

    if (Array.isArray(vehicle.images) && vehicle.images.length > 0) {
      const valid = vehicle.images.filter(Boolean)
      if (valid.length > 0) {
        if (primaryImg && valid[0] !== primaryImg) {
          return [primaryImg, ...valid.filter((img) => img !== primaryImg)].slice(0, 4)
        }
        return valid.slice(0, 4)
      }
    }

    if (primaryImg) {
      const slotList = [
        primaryImg,
        vehicle.front_image,
        vehicle.side_image,
        vehicle.rear_image,
        vehicle.interior_image,
      ].filter(Boolean)
      if (slotList.length > 0) {
        return Array.from(new Set(slotList)).slice(0, 4)
      }
      return [primaryImg]
    }

    // 2. FALLBACK ONLY: When vehicle has no images in DB
    const n = (vehicle.name || '').toLowerCase()
    let folder = null
    if (n.includes('electric activa standard')) folder = 'electric-activa-standard'
    else if (n.includes('electric activa smart')) folder = 'electric-activa-smart'
    else if (n.includes('electric activa premium')) folder = 'electric-activa-premium'
    else if (n.includes('electric activa long range')) folder = 'electric-activa-long-range'
    else if (n.includes('electric activa')) folder = 'electric-activa-standard'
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
  }

  // In mockup mode: use the single studio cutout photo (NO slider, NO dots)
  const isMockup = variant === 'mockup'

  const rawImages = getStudioImagesList()
  const imagesList = rawImages.map(resolveImage)
  const currentImg = imagesList[0] || resolveImage(vehicle.main_image || vehicle.image_url || vehicle.front_image) || '/images/vehicles/vehicle-placeholder.svg'

  const detailRoute = `/vehicle/${vehicle.id}?city=${encodeURIComponent(vehicle.city || '')}`
  const bookRoute = `/booking?vehicle_id=${vehicle.id}&type=${bookingType}&city=${encodeURIComponent(vehicle.city || '')}`

  const handleDetailsClick = (e) => {
    e.preventDefault()
    e.stopPropagation()
    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
    localStorage.setItem('selected_vehicle_name', vehicle.name)
    if (onViewDetails) {
      onViewDetails(vehicle)
    } else {
      navigate(detailRoute)
    }
  }

  const handleBookClick = (e) => {
    e.preventDefault()
    e.stopPropagation()
    localStorage.setItem('selected_vehicle_id', String(vehicle.id))
    localStorage.setItem('selected_vehicle_name', vehicle.name)
    if (vehicle.city) {
      localStorage.setItem('selected_city', vehicle.city)
    }
    if (onBookNow) {
      onBookNow(vehicle)
    } else {
      navigate(bookRoute)
    }
  }

  const rawHourly = getVehicleHourlyPrice(vehicle.name, vehicle.price_per_hour)
  // For Photo 1 mockup exact match: Yamaha R15 is 400
  const hourlyPrice =
    isMockup && (vehicle.name || '').toLowerCase().includes('r15') ? 400 : rawHourly

  const dailyPrice = getVehicleDailyPrice(vehicle.name, vehicle.price_per_hour)

  // Included km/hr (15 for XUV700, 8 for Activa, 10 default)
  const kmIncluded = (vehicle.name || '').toLowerCase().includes('xuv')
    ? 15
    : (vehicle.name || '').toLowerCase().includes('activa')
      ? 8
      : vehicle.km_per_hour_included || 10

  const { isVehicleBooked } = useActiveBookedVehicles()
  const { isNotAvail, badge: availBadge } = getVehicleAvailabilityInfo(vehicle, isVehicleBooked)

  return (
    <div className="bg-white rounded-2xl border border-gray-200/90 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group h-full relative">
      {/* Vehicle Image Container -> Click directly opens 3-Step Booking Page (Image 2) */}
      <div
        onClick={isNotAvail ? undefined : handleBookClick}
        className={`relative h-48 w-full bg-[#FAFBFD] flex items-center justify-center px-4 py-3 overflow-hidden border-b border-gray-100 select-none ${isNotAvail ? 'cursor-not-allowed opacity-90' : 'cursor-pointer'}`}
        title={isNotAvail ? `${vehicle.name} is currently not available` : `Book ${vehicle.name} now`}
      >
        <img
          src={currentImg}
          alt={vehicle.name}
          loading="lazy"
          className="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300 pointer-events-none mix-blend-multiply"
          onError={(e) => {
            e.target.onerror = null
            e.target.src = '/images/vehicles/vehicle-placeholder.svg'
          }}
        />

        {/* Top-Left: CAR / BIKE Tag */}
        <div className="absolute top-2.5 left-2.5 flex items-center gap-1.5 z-10 pointer-events-none">
          <span className="bg-[#FFC21A] text-[#0B1F3A] font-extrabold text-[10px] px-2.5 py-0.5 rounded shadow-xs uppercase tracking-wider">
            {vehicle.type === 'car' ? 'CAR' : 'BIKE'}
          </span>
          {(vehicle.fuel_type === 'Electric' || vehicle.category === 'Electric Scooter') && (
            <span className="bg-[#E0F2FE] text-[#0284C7] font-black text-[10px] px-2 py-0.5 rounded shadow-xs uppercase tracking-wider">
              ⚡ EV
            </span>
          )}
        </div>

        {/* Top-Right: Availability Badge matching Admin status */}
        <span className={`absolute top-2.5 right-2.5 ${availBadge.wrap} border text-[10px] font-extrabold px-2.5 py-0.5 rounded-full flex items-center gap-1 shadow-2xs z-10 pointer-events-none`}>
          <span className={`w-1.5 h-1.5 rounded-full ${availBadge.dot}`} />
          <span>{availBadge.label}</span>
        </span>

        {/* Bottom-Right: Heart Icon Button (Favourites / Wishlist) */}
        <button
          type="button"
          onClick={handleHeartClick}
          className="absolute bottom-2.5 right-2.5 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 hover:bg-white shadow-xs border border-gray-100 flex items-center justify-center transition-all duration-200 active:scale-75 hover:scale-110 cursor-pointer z-10"
          title={wishlisted ? 'Remove from favourites' : 'Save to favourites'}
          aria-label={wishlisted ? 'Remove from favourites' : 'Save to favourites'}
        >
          <Heart
            className={`w-3.5 h-3.5 transition-colors duration-200 ${wishlisted ? 'text-red-500 fill-red-500' : 'text-gray-400 hover:text-red-500'
              }`}
          />
        </button>
      </div>

      {/* Content */}
      <div className="p-4 flex-1 flex flex-col justify-between">
        <div>
          {/* Name -> Click directly opens 3-Step Booking Page (Image 2) */}
          <h3
            onClick={handleBookClick}
            className="text-base font-black text-[#0B1F3A] hover:text-[#FF5E00] transition line-clamp-1 cursor-pointer tracking-tight"
            title={`Book ${vehicle.name} now`}
          >
            {vehicle.name}
          </h3>

          <p className="text-xs font-semibold text-gray-400 mb-2">
            {vehicle.brand || (vehicle.name ? vehicle.name.split(' ')[0] : 'RideRent')} • {vehicle.year || '2023'}
          </p>

          {/* Specs Row with Icons: Seats | Fuel | Transmission */}
          <div className="flex items-center gap-3 text-[11px] font-bold text-gray-500 mb-3 pb-3 border-b border-gray-100">
            <span className="flex items-center gap-1">
              <Users className="w-3.5 h-3.5 text-gray-400" />
              <span>{vehicle.seats || (vehicle.type === 'bike' ? 2 : 5)} {vehicle.seats === 1 ? 'Seat' : 'Seats'}</span>
            </span>
            <span>•</span>
            <span className="flex items-center gap-1">
              <Fuel className="w-3.5 h-3.5 text-gray-400" />
              <span>{vehicle.fuel_type || 'Petrol'}</span>
            </span>
            <span>•</span>
            <span className="flex items-center gap-1">
              <Gauge className="w-3.5 h-3.5 text-gray-400" />
              <span>{vehicle.transmission || (vehicle.type === 'bike' ? 'Manual' : 'Auto')}</span>
            </span>
          </div>
        </div>

        {/* Pricing & Actions */}
        <div className="pt-2 border-t border-gray-100 space-y-2.5">
          <div className="flex items-baseline justify-between pt-1">
            <div className="flex items-baseline gap-1">
              <span className="text-xl font-black text-[#0B1F3A]">
                ₹{Number(dailyPrice || hourlyPrice || 1600).toLocaleString('en-IN')}
              </span>
              <span className="text-xs text-gray-500 font-medium">/ day</span>
            </div>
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
                onClick={handleBookClick}
                className="w-full py-2.5 px-4 rounded-xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs text-center transition shadow-xs active:scale-95 cursor-pointer"
              >
                {actionLabel || 'Book Now'}
              </button>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}