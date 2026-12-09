import React from 'react'
import { Search, MapPin, RotateCcw, ChevronDown, Calendar, ArrowUpDown } from 'lucide-react'

export default function VehiclesFilterBar({
  search,
  setSearch,
  city,
  setCity,
  minPrice,
  setMinPrice,
  maxPrice,
  setMaxPrice,
  sortBy,
  setSortBy,
  pickup,
  setPickup,
  dropoff,
  setDropoff,
  cities = [],
  cityData = [],
  displayedCount,
  totalCount,
  onReset,
}) {
  const handleMinChange = (e) => {
    const val = e.target.value
    if (val === '') {
      setMinPrice('')
      return
    }
    const num = Math.max(0, Number(val))
    setMinPrice(num)
  }

  const handleMaxChange = (e) => {
    const val = e.target.value
    if (val === '') {
      setMaxPrice('')
      return
    }
    const num = Math.max(0, Number(val))
    setMaxPrice(num)
  }

  // Active pickup hubs for the selected city
  const selectedCityObj = city
    ? cityData.find((c) => (c.name || '').toLowerCase() === city.toLowerCase())
    : null
  const areas = selectedCityObj?.areas || []

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-200/90 mb-8 transition-all">
      {/* 
        ROW 1: DESKTOP GRID COLUMNS EXACT USER SPEC:
        Search 1.5fr, City 1fr, Min Price 0.8fr, Max Price 0.8fr, Sort 1.1fr, Reset auto.
        Mobile / tablet: wraps cleanly, 100% full width, no clipping, no horizontal scroll.
      */}
      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-[1.5fr_1fr_0.8fr_0.8fr_1.1fr_auto] gap-4 items-end">
        
        {/* 1. Search Box (1.5fr) */}
        <div className="w-full">
          <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
            Search
          </label>
          <div className="relative">
            <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              placeholder="Search model, brand..."
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              className="w-full bg-[#F5F7FA] pl-10 pr-3.5 py-2.5 text-sm text-[#0B1F3A] font-medium rounded-xl border border-gray-200 focus:outline-none focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/25 focus:bg-white transition"
            />
            {search && (
              <button
                type="button"
                onClick={() => setSearch('')}
                className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs font-bold"
              >
                ✕
              </button>
            )}
          </div>
        </div>

        {/* 2. City Dropdown (1fr) */}
        <div className="w-full">
          <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
            City
          </label>
          <div className="relative">
            <MapPin className="w-4 h-4 text-[#FFC107] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
            <select
              value={city}
              onChange={(e) => setCity(e.target.value)}
              className="w-full bg-[#F5F7FA] pl-10 pr-8 py-2.5 text-sm font-bold text-[#0B1F3A] rounded-xl border border-gray-200 focus:outline-none focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/25 focus:bg-white transition appearance-none cursor-pointer"
            >
              <option value="">All Cities</option>
              {cities.map((c) => (
                <option key={c} value={c}>
                  {c}
                </option>
              ))}
            </select>
            <ChevronDown className="w-4 h-4 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
          </div>
        </div>

        {/* 3. Min Price (0.8fr) */}
        <div className="w-full">
          <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
            Min Price (₹/hr)
          </label>
          <div className="relative">
            <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">₹</span>
            <input
              type="number"
              placeholder="Min ₹"
              min="0"
              value={minPrice}
              onChange={handleMinChange}
              className="w-full bg-[#F5F7FA] pl-8 pr-3 py-2.5 text-sm font-bold text-[#0B1F3A] rounded-xl border border-gray-200 focus:outline-none focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/25 focus:bg-white transition"
            />
          </div>
        </div>

        {/* 4. Max Price (0.8fr) - FIXED: completely full width, no squishing, matches Min Price */}
        <div className="w-full">
          <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
            Max Price (₹/hr)
          </label>
          <div className="relative">
            <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">₹</span>
            <input
              type="number"
              placeholder="Max ₹"
              min="0"
              value={maxPrice}
              onChange={handleMaxChange}
              className="w-full bg-[#F5F7FA] pl-8 pr-3 py-2.5 text-sm font-bold text-[#0B1F3A] rounded-xl border border-gray-200 focus:outline-none focus:border-[#FFC107] focus:ring-2 focus:ring-[#FFC107]/25 focus:bg-white transition"
            />
          </div>
        </div>

        {/* 5. Sort Dropdown (1.1fr) - Yellow Border, Navy Text, Rounded 8-12px */}
        <div className="w-full">
          <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5 flex items-center gap-1">
            <ArrowUpDown className="w-3.5 h-3.5 text-[#0B1F3A]" />
            <span>Sort By</span>
          </label>
          <div className="relative">
            <select
              value={sortBy}
              onChange={(e) => setSortBy(e.target.value)}
              className="w-full bg-white pl-3.5 pr-8 py-2.5 text-sm font-bold text-[#0B1F3A] rounded-xl border-2 border-[#FFC107] focus:outline-none focus:ring-2 focus:ring-[#FFC107]/40 shadow-xs appearance-none cursor-pointer"
            >
              <option value="popularity" className="text-[#0B1F3A] py-1">Sort: Popularity</option>
              <option value="price_asc" className="text-[#0B1F3A] py-1">Price: Low to High</option>
              <option value="price_desc" className="text-[#0B1F3A] py-1">Price: High to Low</option>
            </select>
            <ChevronDown className="w-4 h-4 text-[#0B1F3A] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
          </div>
        </div>

        {/* 6. Reset Button (auto) */}
        <div className="w-full sm:w-auto">
          <button
            type="button"
            onClick={onReset}
            title="Reset all filters and sort (⟲)"
            className="w-full sm:w-auto px-4 py-2.5 bg-[#F5F7FA] hover:bg-[#FFC107] text-[#0B1F3A] font-bold text-sm rounded-xl border border-gray-200 hover:border-[#FFC107] transition-all flex items-center justify-center gap-1.5 shadow-xs cursor-pointer active:scale-95 h-[44px]"
          >
            <RotateCcw className="w-4 h-4 text-[#0B1F3A]" />
            <span>Reset</span>
          </button>
        </div>

      </div>

      {/* ROW 2: PICKUP TIME, DROPOFF TIME, AND LIVE VEHICLE COUNT */}
      <div className="mt-5 pt-4 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        {/* Date / Time Inputs */}
        <div className="flex flex-wrap items-center gap-4 text-xs">
          <div className="flex items-center gap-2">
            <label className="font-bold text-gray-600 flex items-center gap-1">
              <Calendar className="w-3.5 h-3.5 text-[#1E6FE0]" />
              <span>Pickup:</span>
            </label>
            <input
              type="datetime-local"
              value={pickup}
              onChange={(e) => setPickup(e.target.value)}
              className="bg-[#F5F7FA] border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs text-[#0B1F3A] font-semibold focus:outline-none focus:ring-1 focus:ring-[#FFC107]"
            />
          </div>

          <div className="flex items-center gap-2">
            <label className="font-bold text-gray-600 flex items-center gap-1">
              <Calendar className="w-3.5 h-3.5 text-[#1E6FE0]" />
              <span>Dropoff:</span>
            </label>
            <input
              type="datetime-local"
              value={dropoff}
              onChange={(e) => setDropoff(e.target.value)}
              className="bg-[#F5F7FA] border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs text-[#0B1F3A] font-semibold focus:outline-none focus:ring-1 focus:ring-[#FFC107]"
            />
          </div>
        </div>

        {/* Live Vehicle Count: Real numbers, no "..." */}
        <div className="text-xs text-gray-600 font-medium">
          Showing <span className="font-black text-[#1E6FE0]">{displayedCount}</span> of{' '}
          <span className="font-black text-[#0B1F3A]">{totalCount}</span> vehicles found
        </div>

      </div>

      {/* Active Pickup Hubs for Selected City */}
      {city && areas.length > 0 && (
        <div className="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2 text-xs">
          <span className="font-bold text-[#0B1F3A] flex items-center gap-1.5">
            <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Pickup Hubs in {city}:
          </span>
          {areas.map((a) => (
            <span
              key={a.id || a.name}
              className="bg-[#F5F7FA] text-[#0B1F3A] font-semibold px-2.5 py-1 rounded-lg border border-gray-200/80"
              title={a.pickup_point || a.name}
            >
              {a.name}
            </span>
          ))}
        </div>
      )}

    </div>
  )
}

