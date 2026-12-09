import React from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { Heart, ArrowLeft, ArrowRight, Trash2, MapPin } from 'lucide-react'
import { useWishlist } from '../context/WishlistContext'
import VehicleCard from '../components/VehicleCard'

export default function WishlistPage() {
  const { wishlistItems, wishlistCount, removeFromWishlist } = useWishlist()
  const navigate = useNavigate()

  return (
    <div className="min-h-screen bg-[#F8FAFC] py-10 px-4 sm:px-6 lg:px-8">
      <div className="max-w-7xl mx-auto">
        {/* Header Breadcrumbs / Title */}
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
          <div>
            <div className="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-1">
              <Link to="/" className="hover:text-[#0B1F3A] transition">Home</Link>
              <span>/</span>
              <span className="text-[#0B1F3A]">Favourites</span>
            </div>
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center">
                <Heart className="w-5 h-5 text-red-500 fill-red-500" />
              </div>
              <div>
                <h1 className="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">
                  My Wishlist
                </h1>
                <p className="text-xs sm:text-sm text-gray-500">
                  {wishlistCount} {wishlistCount === 1 ? 'vehicle' : 'vehicles'} saved to your favourites
                </p>
              </div>
            </div>
          </div>

          <Link
            to="/vehicles"
            className="inline-flex items-center gap-2 self-start sm:self-auto px-4 py-2 bg-white hover:bg-gray-50 text-[#0B1F3A] border border-gray-200 font-semibold text-xs rounded-xl shadow-xs transition"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to all vehicles</span>
          </Link>
        </div>

        {/* Content */}
        {wishlistItems.length === 0 ? (
          <div className="bg-white rounded-3xl border border-gray-200/80 shadow-xs p-12 text-center max-w-lg mx-auto my-12 space-y-4">
            <div className="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-2">
              <Heart className="w-10 h-10 text-red-300" strokeWidth={1.5} />
            </div>
            <h2 className="text-xl font-bold text-[#0B1F3A]">No favourites yet</h2>
            <p className="text-xs sm:text-sm text-gray-500 max-w-xs mx-auto">
              Save your favourite cars and bikes while exploring our fleet to easily review and book them later.
            </p>
            <Link
              to="/vehicles"
              className="inline-flex items-center gap-2 px-6 py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-xs rounded-full shadow-sm transition active:scale-95"
            >
              <span>Explore Fleet</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {wishlistItems.map((vehicle) => (
              <VehicleCard
                key={`wishlist-page-${vehicle.id}`}
                vehicle={vehicle}
                variant="mockup"
                actionLabel="Book Now"
                onViewDetails={(v) => {
                  const targetType = v.type === 'bike' ? 'bike' : 'car'
                  const cityParam = v.city ? `?city=${encodeURIComponent(v.city)}` : ''
                  navigate(`/${targetType}/${v.id}${cityParam}`)
                }}
                onBookNow={(v) => {
                  const targetType = v.type === 'bike' ? 'bike' : 'car'
                  const cityParam = v.city ? `?city=${encodeURIComponent(v.city)}` : ''
                  navigate(`/${targetType}/${v.id}${cityParam}`)
                }}
              />
            ))}
          </div>
        )}
      </div>
    </div>
  )
}
