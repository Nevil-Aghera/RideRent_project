import React from 'react'
import { Link, useLocation, Navigate } from 'react-router-dom'
import { Car, Home, ArrowLeft } from 'lucide-react'
import VehicleDetailPage from './VehicleDetailPage'
import BookingPage from './BookingPage'
import HowItWorksPage from './HowItWorksPage'

export default function NotFoundPage() {
  const location = useLocation()
  const path = location.pathname.toLowerCase().replace(/\/+$/, '')

  // 1. Catch any bike-rental or city rental URLs -> redirect to Vehicles Fleet
  if (
    path.startsWith('/bike-rental-') ||
    path.startsWith('/bike-rental/') ||
    path === '/city' ||
    path === '/cities' ||
    path.startsWith('/city/')
  ) {
    return <Navigate to="/vehicles" replace />
  }

  // 2. Catch singular vehicle routes (/car/:id, /bike/:id, /vehicle/:id, /cars/:id, /bikes/:id)
  const vehicleMatch = path.match(/^\/(?:car|cars|bike|bikes|vehicle|vehicles)\/(\w+)/)
  if (vehicleMatch && vehicleMatch[1]) {
    return <VehicleDetailPage />
  }

  // 3. Catch booking and checkout routes (/booking/..., /book/..., /checkout/...)
  const bookingMatch = path.match(/^\/(?:booking|book|checkout)(?:\/(\w+))?(?:\/(\w+))?/)
  if (bookingMatch) {
    return <BookingPage />
  }

  // 4. Catch how it works variations
  if (path === '/how-it-works' || path === '/howitworks' || path === '/how-it-work') {
    return <HowItWorksPage />
  }

  // 5. Catch subfolder root variations (/riderent, /riderent/)
  if (path === '/riderent' || path === '/riderent/index.html' || path === '/index.html' || path === '/home') {
    return <Navigate to="/" replace />
  }

  // 6. Catch fleet variations
  if (path === '/fleet' || path === '/cars' || path === '/bikes' || path === '/scooters' || path === '/activa') {
    return <Navigate to="/vehicles" replace />
  }

  // 7. Catch partner variations
  if (path === '/become-a-partner' || path === '/become-partner' || path === '/partner') {
    return <Navigate to="/become-partner" replace />
  }

  return (
    <div className="min-h-[75vh] bg-[#F5F7FA] flex items-center justify-center py-16 px-4">
      <div className="max-w-md w-full bg-white rounded-3xl p-8 sm:p-10 text-center shadow-xl border border-gray-100">
        <div className="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-6 text-[#FFC21A] border border-amber-100">
          <Car className="w-10 h-10" />
        </div>

        <h1 className="text-6xl font-black text-[#0B1F3A] mb-2 tracking-tight">404</h1>
        <h2 className="text-xl font-bold text-[#0B1F3A] mb-2">Road Closed! Page Not Found</h2>
        <p className="text-xs text-gray-500 mb-8 leading-relaxed">
          The page or route you requested does not exist or may have been moved. Let's get you back on track.
        </p>

        <div className="flex flex-col sm:flex-row gap-3 justify-center">
          <Link
            to="/"
            className="px-6 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 shadow-xs active:scale-95 cursor-pointer"
          >
            <Home className="w-4 h-4" />
            <span>Go to Homepage</span>
          </Link>
          <Link
            to="/vehicles"
            className="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition flex items-center justify-center gap-2 active:scale-95 cursor-pointer"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Explore Fleet</span>
          </Link>
        </div>
      </div>
    </div>
  )
}
