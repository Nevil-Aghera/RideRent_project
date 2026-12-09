import React, { useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { X, Heart, Trash2, MapPin, Users, Fuel, Gauge, ArrowRight } from 'lucide-react'
import { useWishlist } from '../context/WishlistContext'
import { resolveImageUrl } from '../api'
import { getVehicleHourlyPrice } from '../data/vehicleCatalog'

export default function WishlistDrawer() {
  const { wishlistItems, wishlistCount, isWishlistOpen, closeWishlist, removeFromWishlist } = useWishlist()
  const navigate = useNavigate()

  // Close drawer on ESC key
  useEffect(() => {
    const handleKeyDown = (e) => {
      if (e.key === 'Escape') closeWishlist()
    }
    if (isWishlistOpen) {
      window.addEventListener('keydown', handleKeyDown)
      document.body.style.overflow = 'hidden'
    } else {
      document.body.style.overflow = ''
    }
    return () => {
      window.removeEventListener('keydown', handleKeyDown)
      document.body.style.overflow = ''
    }
  }, [isWishlistOpen, closeWishlist])

  if (!isWishlistOpen) return null

  const handleBookNow = (vehicle) => {
    closeWishlist()
    const targetType = vehicle.type === 'bike' ? 'bike' : 'car'
    const city = vehicle.city ? `?city=${encodeURIComponent(vehicle.city)}` : ''
    navigate(`/${targetType}/${vehicle.id}${city}`)
  }

  const handleExploreFleet = () => {
    closeWishlist()
    navigate('/vehicles')
  }

  return (
    <div className="fixed inset-0 z-50 overflow-hidden animate-fadeIn">
      {/* Dark backdrop */}
      <div
        onClick={closeWishlist}
        className="absolute inset-0 bg-[#0B1F3A]/60 backdrop-blur-xs transition-opacity duration-300"
        aria-hidden="true"
      />

      <div className="fixed inset-y-0 right-0 max-w-full flex pl-10">
        <div className="w-screen max-w-md bg-white shadow-2xl flex flex-col transform transition-transform duration-300 ease-in-out border-l border-gray-100">
          
          {/* Header */}
          <div className="bg-[#0B1F3A] text-white px-5 py-4 flex items-center justify-between shadow-md">
            <div className="flex items-center gap-2.5">
              <div className="w-9 h-9 rounded-full bg-[#142B4E] flex items-center justify-center">
                <Heart className="w-5 h-5 text-red-500 fill-red-500" />
              </div>
              <div>
                <div className="flex items-center gap-2">
                  <h2 className="text-base font-bold text-white tracking-wide">My Wishlist</h2>
                  <span className="px-2 py-0.5 text-xs font-bold bg-[#FFC21A] text-[#0B1F3A] rounded-full">
                    {wishlistCount}
                  </span>
                </div>
                <p className="text-[11px] text-gray-300">Saved cars and bikes</p>
              </div>
            </div>

            <button
              type="button"
              onClick={closeWishlist}
              className="p-1.5 rounded-full text-gray-300 hover:text-white hover:bg-[#142B4E] transition cursor-pointer"
              aria-label="Close wishlist"
            >
              <X className="w-5 h-5" />
            </button>
          </div>

          {/* Body */}
          <div className="flex-1 overflow-y-auto p-4 space-y-3.5 bg-[#FAFBFD]">
            {wishlistItems.length === 0 ? (
              <div className="h-full flex flex-col items-center justify-center text-center p-6 space-y-4">
                <div className="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center mb-1">
                  <Heart className="w-10 h-10 text-red-300" strokeWidth={1.5} />
                </div>
                <div>
                  <h3 className="text-lg font-bold text-[#0B1F3A]">No favourites yet</h3>
                  <p className="text-xs text-gray-500 mt-1 max-w-[240px]">
                    Tap the heart icon on any car or bike to save it to your wishlist.
                  </p>
                </div>
                <button
                  type="button"
                  onClick={handleExploreFleet}
                  className="mt-2 inline-flex items-center gap-2 px-5 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-xs rounded-full shadow-sm transition active:scale-95 cursor-pointer"
                >
                  <span>Explore Fleet</span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </button>
              </div>
            ) : (
              wishlistItems.map((vehicle) => {
                const img = resolveImageUrl(
                  vehicle.front_image ||
                  vehicle.side_image ||
                  vehicle.main_image ||
                  vehicle.image_url ||
                  '/images/vehicles/vehicle-placeholder.svg'
                )
                const price = getVehicleHourlyPrice(vehicle.name, vehicle.price_per_hour)
                const isBike = vehicle.type === 'bike'

                return (
                  <div
                    key={`wishlist-item-${vehicle.id}`}
                    className="bg-white rounded-2xl border border-gray-200/80 shadow-xs hover:shadow-md transition p-3.5 flex flex-col justify-between space-y-3"
                  >
                    <div className="flex items-center gap-3">
                      {/* Thumbnail with type badge */}
                      <div className="relative w-24 h-20 bg-[#F4F6F9] rounded-xl flex items-center justify-center p-1.5 shrink-0 overflow-hidden border border-gray-100">
                        <img
                          src={img}
                          alt={vehicle.name}
                          className="max-h-full max-w-full object-contain"
                          onError={(e) => {
                            e.target.onerror = null
                            e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                          }}
                        />
                        <span className="absolute top-1 left-1 bg-[#FFC21A] text-[#0B1F3A] font-extrabold text-[8px] px-1.5 py-0.2 rounded uppercase">
                          {isBike ? 'BIKE' : 'CAR'}
                        </span>
                      </div>

                      {/* Info */}
                      <div className="flex-1 min-w-0">
                        <div className="flex items-start justify-between gap-1">
                          <h4 className="text-sm font-bold text-[#0B1F3A] truncate">
                            {vehicle.name}
                          </h4>
                          <button
                            type="button"
                            onClick={() => removeFromWishlist(vehicle.id)}
                            className="text-gray-400 hover:text-red-500 p-1 rounded transition cursor-pointer"
                            title="Remove"
                            aria-label={`Remove ${vehicle.name}`}
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>

                        {vehicle.city && (
                          <div className="flex items-center gap-1 text-[11px] text-gray-500 mt-0.5">
                            <MapPin className="w-3 h-3 text-[#FFC21A] shrink-0" />
                            <span className="truncate">{vehicle.city}</span>
                          </div>
                        )}

                        <div className="flex items-center gap-2 text-[10px] text-gray-400 mt-1.5">
                          <span className="flex items-center gap-0.5">
                            <Users className="w-3 h-3" />
                            {vehicle.seats || 2}
                          </span>
                          <span>•</span>
                          <span className="truncate max-w-[60px]">{vehicle.fuel_type || 'Petrol'}</span>
                          <span>•</span>
                          <span className="truncate max-w-[60px]">{vehicle.transmission || 'Manual'}</span>
                        </div>
                      </div>
                    </div>

                    {/* Price and Book Action */}
                    <div className="flex items-center justify-between pt-2 border-t border-gray-100">
                      <div>
                        <div className="flex items-baseline gap-1">
                          <span className="text-base font-black text-[#0B1F3A]">
                            ₹{price.toLocaleString('en-IN')}
                          </span>
                          <span className="text-[10px] text-gray-400 font-medium">/ day</span>
                        </div>
                        <span className="text-[9px] text-gray-400 block">100 km/day included</span>
                      </div>

                      <div className="flex items-center gap-2">
                        <button
                          type="button"
                          onClick={() => removeFromWishlist(vehicle.id)}
                          className="px-2.5 py-1.5 text-[11px] font-semibold text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition cursor-pointer"
                        >
                          Remove
                        </button>
                        <button
                          type="button"
                          onClick={() => handleBookNow(vehicle)}
                          className="px-4 py-1.5 text-xs font-bold bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] rounded-lg shadow-xs transition active:scale-95 cursor-pointer"
                        >
                          Book now
                        </button>
                      </div>
                    </div>
                  </div>
                )
              })
            )}
          </div>

          {/* Footer */}
          {wishlistItems.length > 0 && (
            <div className="p-4 bg-white border-t border-gray-100 flex items-center justify-between gap-3">
              <span className="text-xs text-gray-500 font-medium">
                {wishlistCount} {wishlistCount === 1 ? 'vehicle' : 'vehicles'} saved
              </span>
              <button
                type="button"
                onClick={handleExploreFleet}
                className="text-xs font-bold text-[#1E6FE0] hover:underline cursor-pointer"
              >
                Browse more vehicles →
              </button>
            </div>
          )}
        </div>
      </div>
    </div>
  )
}
