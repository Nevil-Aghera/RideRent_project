import React, { useState } from 'react'
import {
  Users,
  Fuel,
  Gauge,
  MapPin,
  CheckCircle2,
  X,
  ShieldCheck,
  Sparkles,
  ChevronLeft,
  ChevronRight,
  ExternalLink,
} from 'lucide-react'
import { getVehicleHourlyPrice, getVehicleDailyPrice } from '../data/vehicleCatalog'

export default function VehicleDetailsModal({ vehicle, onClose, onBookNow }) {
  if (!vehicle) return null

  const [activeImgIdx, setActiveImgIdx] = useState(0)

  const resolveImage = (url) => {
    if (!url) return '/images/vehicles/vehicle-placeholder.svg'
    if (url.startsWith('/storage/')) return `http://127.0.0.1:8000${url}`
    return url
  }

  const rawImages =
    Array.isArray(vehicle.images) && vehicle.images.length > 0
      ? vehicle.images.slice(0, 4)
      : [vehicle.image_url]

  const galleryImages = rawImages.map(resolveImage)
  const currentImg = galleryImages[activeImgIdx] || resolveImage(vehicle.image_url)

  const hourlyPrice = getVehicleHourlyPrice(vehicle.name, vehicle.price_per_hour)
  const dailyPrice = getVehicleDailyPrice(vehicle.name, vehicle.price_per_hour)

  return (
    <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto animate-in fade-in duration-200">
      <div
        className="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-gray-100 relative my-auto max-h-[90vh] overflow-y-auto"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Close Button */}
        <button
          type="button"
          onClick={onClose}
          className="absolute top-4 right-4 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition cursor-pointer z-10"
          title="Close Details"
        >
          <X className="w-5 h-5" />
        </button>

        {/* Modal Header */}
        <div className="mb-4 pr-10">
          <div className="flex items-center gap-2 mb-1">
            <span className="bg-[#FFC21A] text-[#0B1F3A] font-extrabold text-[10px] px-2.5 py-0.5 rounded shadow-xs uppercase tracking-wider">
              {vehicle.type === 'car' ? 'CAR RENTAL' : 'BIKE RENTAL'}
            </span>
            {vehicle.city && (
              <span className="bg-[#0B1F3A] text-white text-[10px] px-2 py-0.5 rounded-full flex items-center gap-1 font-semibold">
                <MapPin className="w-2.5 h-2.5 text-[#FFC21A]" />
                {vehicle.city}
              </span>
            )}
            {vehicle.is_featured && (
              <span className="bg-[#1E6FE0] text-white text-[10px] px-2 py-0.5 rounded-full font-bold flex items-center gap-1">
                <Sparkles className="w-2.5 h-2.5" />
                Featured
              </span>
            )}
          </div>
          <h3 className="text-xl sm:text-2xl font-black text-[#0B1F3A]">
            {vehicle.name}
          </h3>
          <p className="text-xs text-gray-400 mt-0.5 font-medium">
            Brand: <span className="text-gray-700 font-semibold">{vehicle.brand}</span> • Instant Self-Drive &amp; Chauffeur Available
          </p>
        </div>

        {/* Studio Image Gallery (3:2) */}
        <div className="relative h-60 sm:h-72 w-full bg-white rounded-2xl flex items-center justify-center px-4 py-3 overflow-hidden border border-gray-200/80 mb-3 select-none">
          <img
            src={currentImg}
            alt={vehicle.name}
            loading="lazy"
            className="max-h-full max-w-full object-contain"
            onError={(e) => {
              e.currentTarget.onerror = null
              e.currentTarget.src = '/images/vehicles/vehicle-placeholder.svg'
            }}
          />

          {galleryImages.length > 1 && (
            <>
              <button
                type="button"
                onClick={() =>
                  setActiveImgIdx(
                    (prev) => (prev - 1 + galleryImages.length) % galleryImages.length
                  )
                }
                className="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition cursor-pointer"
                title="Previous photo"
              >
                <ChevronLeft className="w-4 h-4" />
              </button>
              <button
                type="button"
                onClick={() =>
                  setActiveImgIdx((prev) => (prev + 1) % galleryImages.length)
                }
                className="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition cursor-pointer"
                title="Next photo"
              >
                <ChevronRight className="w-4 h-4" />
              </button>
            </>
          )}
        </div>

        {/* Thumbnails */}
        {galleryImages.length > 1 && (
          <div className="flex gap-2 mb-4 overflow-x-auto pb-1">
            {galleryImages.map((img, idx) => (
              <button
                key={idx}
                type="button"
                onClick={() => setActiveImgIdx(idx)}
                className={`w-16 h-12 rounded-lg border-2 overflow-hidden shrink-0 bg-white p-0.5 transition cursor-pointer ${
                  activeImgIdx === idx
                    ? 'border-[#FFC21A] ring-2 ring-[#FFC21A]/30'
                    : 'border-gray-200 opacity-60 hover:opacity-100'
                }`}
              >
                <img
                  src={img}
                  alt={`Thumbnail ${idx + 1}`}
                  className="w-full h-full object-contain"
                />
              </button>
            ))}
          </div>
        )}

        {/* Key Vehicle Specifications */}
        <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-4">
          <div className="bg-[#F8FAFC] border border-gray-100 rounded-xl p-2.5 text-center">
            <span className="text-[10px] text-gray-400 font-bold uppercase block">Seats</span>
            <span className="text-xs font-black text-[#0B1F3A] flex items-center justify-center gap-1 mt-0.5">
              <Users className="w-3.5 h-3.5 text-gray-500" />
              {vehicle.seats} {vehicle.seats === 1 ? 'Seat' : 'Seats'}
            </span>
          </div>
          <div className="bg-[#F8FAFC] border border-gray-100 rounded-xl p-2.5 text-center">
            <span className="text-[10px] text-gray-400 font-bold uppercase block">Fuel Type</span>
            <span className="text-xs font-black text-[#0B1F3A] flex items-center justify-center gap-1 mt-0.5">
              <Fuel className="w-3.5 h-3.5 text-gray-500" />
              {vehicle.fuel_type || 'Petrol'}
            </span>
          </div>
          <div className="bg-[#F8FAFC] border border-gray-100 rounded-xl p-2.5 text-center">
            <span className="text-[10px] text-gray-400 font-bold uppercase block">Transmission</span>
            <span className="text-xs font-black text-[#0B1F3A] flex items-center justify-center gap-1 mt-0.5">
              <Gauge className="w-3.5 h-3.5 text-gray-500" />
              {vehicle.transmission || 'Manual'}
            </span>
          </div>
          <div className="bg-[#F8FAFC] border border-gray-100 rounded-xl p-2.5 text-center">
            <span className="text-[10px] text-gray-400 font-bold uppercase block">Free Kilometres</span>
            <span className="text-xs font-black text-[#0B1F3A] mt-0.5 block">
              {vehicle.km_per_hour_included || 10} km / hr
            </span>
          </div>
        </div>

        {/* Description */}
        {vehicle.description && (
          <div className="bg-[#F8FAFC] border border-gray-100 rounded-xl p-3 mb-4 text-xs text-gray-600 leading-relaxed">
            <p className="font-bold text-[#0B1F3A] mb-1">Vehicle Overview:</p>
            {vehicle.description}
          </div>
        )}

        {/* Rental Policies Checklist */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-600 mb-5">
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
            <span>Comprehensive vehicle insurance included</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
            <span>Free cancellation up to 6 hours before pickup</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
            <span>100% refundable security deposit ₹1,000</span>
          </div>
          <div className="flex items-center gap-2">
            <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0" />
            <span>Cleaned, sanitized, and road-tested</span>
          </div>
        </div>

        {/* Pricing & Actions Footer */}
        <div className="pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <div className="flex items-baseline gap-1">
              <span className="text-2xl font-black text-[#0B1F3A]">
                ₹{hourlyPrice.toLocaleString('en-IN')}
              </span>
              <span className="text-xs text-gray-500 font-semibold">/ day</span>
            </div>
            <p className="text-[10px] text-gray-400">Zero hidden costs • Includes free distance allowance</p>
          </div>

          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={onClose}
              className="py-2.5 px-4 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-100 transition cursor-pointer"
            >
              Close
            </button>
            <button
              type="button"
              onClick={() => {
                onClose()
                if (onBookNow) onBookNow(vehicle)
              }}
              className="py-2.5 px-6 rounded-xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs shadow-md transition active:scale-95 cursor-pointer flex items-center gap-1.5"
            >
              <span>Book This Vehicle</span>
              <ExternalLink className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>

      </div>
    </div>
  )
}
