import React, { useState } from 'react'
import {
  Search,
  MapPin,
  Car,
  Bike,
  SlidersHorizontal,
  RotateCcw,
  Navigation,
  ArrowUpDown,
  Filter,
  ChevronDown,
  ChevronUp,
  Info,
} from 'lucide-react'
import DualRangeSlider from './DualRangeSlider'

export default function FleetFilterBar({
  filters,
  cities = [],
  showTypeTabs = true,
}) {
  const {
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
    dbMinPrice,
    dbMaxPrice,
    locationNote,
    isGeolocationActive,
    totalCount,
    filteredCount,
    resetFilters,
  } = filters

  const [mobileExpanded, setMobileExpanded] = useState(false)

  // Calculate active filter count for badge
  const activeFiltersCount = [
    city && city !== 'all',
    search.trim(),
    vehicleType && vehicleType !== 'all',
    minPrice !== '' && Number(minPrice) > dbMinPrice,
    maxPrice !== '' && Number(maxPrice) < dbMaxPrice,
    distance !== '',
    sortBy && sortBy !== 'popularity',
  ].filter(Boolean).length

  const typeOptions = [
    { id: 'all', label: 'All Fleet' },
    { id: 'car', label: 'Cars Only', icon: Car },
    { id: 'bike', label: 'Bikes Only', icon: Bike },
    { id: 'suv', label: 'SUV' },
    { id: 'hatchback', label: 'Hatchback' },
    { id: 'sedan', label: 'Sedan' },
  ]

  const distanceChips = [
    { label: '2 km', value: '2' },
    { label: '5 km', value: '5' },
    { label: '10 km', value: '10' },
    { label: '25 km', value: '25' },
  ]

  return (
    <div className="bg-white rounded-2xl border border-gray-200/90 shadow-sm p-5 sm:p-6 mb-8 transition-all">
      {/* Top Bar: Search Query, City, Type Tabs, and Mobile Expand Button */}
      <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-4">
        {/* Search Input */}
        <div className="relative flex-1 min-w-[240px]">
          <Search className="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Search car, bike or brand (e.g. Swift, R15, Toyota)..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            className="w-full bg-[#F5F7FA] pl-10 pr-4 py-2.5 text-xs sm:text-sm font-medium text-[#0B1F3A] rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] focus:bg-white transition"
          />
          {search && (
            <button
              onClick={() => setSearch('')}
              className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs font-bold"
            >
              ✕
            </button>
          )}
        </div>

        {/* City Dropdown */}
        <div className="flex items-center gap-2 min-w-[170px]">
          <div className="relative w-full">
            <MapPin className="w-4 h-4 text-[#FFC21A] absolute left-3 top-1/2 -translate-y-1/2" />
            <select
              value={city || 'all'}
              onChange={(e) => setCity(e.target.value === 'all' ? '' : e.target.value)}
              className="w-full bg-[#F5F7FA] pl-9 pr-8 py-2.5 text-xs sm:text-sm font-bold text-[#0B1F3A] rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] focus:bg-white transition appearance-none cursor-pointer"
            >
              <option value="all">All Cities</option>
              {cities.map((c) => (
                <option key={c} value={c}>
                  {c}
                </option>
              ))}
            </select>
            <ChevronDown className="w-3.5 h-3.5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" />
          </div>
        </div>

        {/* Mobile Filter Toggle Button */}
        <div className="flex lg:hidden items-center justify-between pt-2 border-t border-gray-100">
          <button
            type="button"
            onClick={() => setMobileExpanded((prev) => !prev)}
            className="flex items-center gap-2 px-4 py-2 bg-[#F5F7FA] hover:bg-gray-100 text-[#0B1F3A] text-xs font-bold rounded-xl border border-gray-200"
          >
            <Filter className="w-3.5 h-3.5 text-[#FFC21A]" />
            <span>Filters</span>
            {activeFiltersCount > 0 && (
              <span className="w-5 h-5 rounded-full bg-[#0B1F3A] text-[#FFC21A] text-[10px] font-black flex items-center justify-center">
                {activeFiltersCount}
              </span>
            )}
            {mobileExpanded ? <ChevronUp className="w-3.5 h-3.5" /> : <ChevronDown className="w-3.5 h-3.5" />}
          </button>

          {activeFiltersCount > 0 && (
            <button
              onClick={resetFilters}
              className="text-xs font-bold text-red-600 hover:underline flex items-center gap-1"
            >
              <RotateCcw className="w-3 h-3" />
              <span>Reset</span>
            </button>
          )}
        </div>
      </div>

      {/* Type Filter Pills (Cars, Bikes, Body Types) */}
      {showTypeTabs && (
        <div className="flex flex-wrap items-center gap-2 pt-1 pb-4 border-b border-gray-100">
          {typeOptions.map((tab) => {
            const Icon = tab.icon
            const isActive = (vehicleType || 'all') === tab.id
            return (
              <button
                key={tab.id}
                type="button"
                onClick={() => setVehicleType(tab.id === 'all' ? '' : tab.id)}
                className={`flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold transition cursor-pointer ${
                  isActive
                    ? 'bg-[#0B1F3A] text-[#FFC21A] shadow-xs'
                    : 'bg-[#F5F7FA] text-gray-600 border border-gray-200 hover:border-gray-300 hover:text-gray-900'
                }`}
              >
                {Icon && <Icon className="w-3.5 h-3.5 text-inherit" />}
                <span>{tab.label}</span>
              </button>
            )
          })}
        </div>
      )}

      {/* Row 2: Price Range, Distance Filter, Sort By, and Reset Button (Desktop & Collapsible Mobile) */}
      <div className={`mt-4 pt-2 ${mobileExpanded ? 'block' : 'hidden lg:block'} transition-all`}>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
          
          {/* 1. PRICE RANGE (₹/HR) with Dual Slider (5 cols on lg) */}
          <div className="lg:col-span-4 bg-[#F8FAFC] p-3.5 rounded-xl border border-gray-200/90">
            <div className="flex items-center justify-between mb-2">
              <label className="text-[11px] font-black uppercase tracking-wider text-[#0B1F3A] flex items-center gap-1.5">
                <span>Price Range (₹/hr)</span>
              </label>
              {(minPrice !== '' || maxPrice !== '') && (
                <button
                  type="button"
                  onClick={() => {
                    setMinPrice('')
                    setMaxPrice('')
                  }}
                  className="text-[10px] font-bold text-gray-400 hover:text-gray-600"
                >
                  Clear
                </button>
              )}
            </div>

            <DualRangeSlider
              minLimit={dbMinPrice}
              maxLimit={dbMaxPrice}
              currentMin={minPrice === '' ? dbMinPrice : minPrice}
              currentMax={maxPrice === '' ? dbMaxPrice : maxPrice}
              onChange={(newMin, newMax) => {
                setMinPrice(newMin === dbMinPrice ? '' : newMin)
                setMaxPrice(newMax === dbMaxPrice ? '' : newMax)
              }}
              step={25}
            />
          </div>

          {/* 2. DISTANCE FILTER (4 cols on lg) */}
          <div className="lg:col-span-4 bg-[#F8FAFC] p-3.5 rounded-xl border border-gray-200/90 flex flex-col justify-between">
            <div>
              <div className="flex items-center justify-between mb-1.5">
                <label className="text-[11px] font-black uppercase tracking-wider text-[#0B1F3A] flex items-center gap-1.5">
                  <Navigation className="w-3.5 h-3.5 text-[#1E6FE0]" />
                  <span>Distance Filter</span>
                </label>
                {distance && (
                  <button
                    type="button"
                    onClick={() => setDistance('')}
                    className="text-[10px] font-bold text-gray-400 hover:text-gray-600"
                  >
                    Any
                  </button>
                )}
              </div>

              {/* Distance Dropdown */}
              <div className="relative mb-2.5">
                <select
                  value={distance}
                  onChange={(e) => setDistance(e.target.value)}
                  className="w-full bg-white px-3 py-1.5 text-xs font-bold text-[#0B1F3A] rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] appearance-none cursor-pointer"
                >
                  <option value="">Any Distance (All)</option>
                  <option value="2">Within 2 km</option>
                  <option value="5">Within 5 km</option>
                  <option value="10">Within 10 km</option>
                  <option value="25">Within 25 km</option>
                </select>
                <ChevronDown className="w-3.5 h-3.5 text-gray-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>

              {/* Quick Distance Chips */}
              <div className="flex items-center gap-1.5">
                {distanceChips.map((chip) => {
                  const isSelected = distance === chip.value
                  return (
                    <button
                      key={chip.value}
                      type="button"
                      onClick={() => setDistance(isSelected ? '' : chip.value)}
                      className={`flex-1 py-1 text-[11px] font-extrabold rounded-md transition text-center cursor-pointer ${
                        isSelected
                          ? 'bg-[#FFC21A] text-[#0B1F3A] shadow-xs'
                          : 'bg-white text-gray-600 border border-gray-200 hover:border-gray-300'
                      }`}
                    >
                      {chip.label}
                    </button>
                  )
                })}
              </div>
            </div>

            {/* Geolocation Status / Fallback Notice */}
            {locationNote && (
              <div className="mt-2 text-[10px] text-amber-700 bg-amber-50/80 px-2 py-1 rounded flex items-center gap-1">
                <Info className="w-3 h-3 shrink-0 text-amber-600" />
                <span className="truncate">{locationNote}</span>
              </div>
            )}
          </div>

          {/* 3. SORT BY & RESET BUTTON (4 cols on lg) */}
          <div className="lg:col-span-4 bg-[#F8FAFC] p-3.5 rounded-xl border border-gray-200/90 flex flex-col justify-between">
            <div>
              <div className="flex items-center justify-between mb-1.5">
                <label className="text-[11px] font-black uppercase tracking-wider text-[#0B1F3A] flex items-center gap-1.5">
                  <ArrowUpDown className="w-3.5 h-3.5 text-gray-500" />
                  <span>Sort By</span>
                </label>
                {sortBy !== 'popularity' && (
                  <button
                    type="button"
                    onClick={() => setSortBy('popularity')}
                    className="text-[10px] font-bold text-gray-400 hover:text-gray-600"
                  >
                    Default
                  </button>
                )}
              </div>

              {/* Sort Dropdown */}
              <div className="relative mb-2.5">
                <select
                  value={sortBy}
                  onChange={(e) => setSortBy(e.target.value)}
                  className="w-full bg-white px-3 py-1.5 text-xs font-bold text-[#0B1F3A] rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] appearance-none cursor-pointer"
                >
                  <option value="popularity">Popularity (Default)</option>
                  <option value="price_asc">Price: Low to High</option>
                  <option value="price_desc">Price: High to Low</option>
                  <option value="nearest">Nearest First</option>
                </select>
                <ChevronDown className="w-3.5 h-3.5 text-gray-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" />
              </div>

              {/* Quick Sort Toggle Chips: Low to High / High to Low */}
              <div className="flex items-center gap-1.5">
                <button
                  type="button"
                  onClick={() => setSortBy(sortBy === 'price_asc' ? 'popularity' : 'price_asc')}
                  className={`flex-1 py-1 text-[11px] font-extrabold rounded-md transition text-center cursor-pointer ${
                    sortBy === 'price_asc'
                      ? 'bg-[#FFC21A] text-[#0B1F3A] shadow-xs'
                      : 'bg-white text-gray-600 border border-gray-200 hover:border-gray-300'
                  }`}
                >
                  Low to high
                </button>
                <button
                  type="button"
                  onClick={() => setSortBy(sortBy === 'price_desc' ? 'popularity' : 'price_desc')}
                  className={`flex-1 py-1 text-[11px] font-extrabold rounded-md transition text-center cursor-pointer ${
                    sortBy === 'price_desc'
                      ? 'bg-[#FFC21A] text-[#0B1F3A] shadow-xs'
                      : 'bg-white text-gray-600 border border-gray-200 hover:border-gray-300'
                  }`}
                >
                  High to low
                </button>
                {/* Reset Button */}
                <button
                  type="button"
                  onClick={resetFilters}
                  title="Reset all filters (⟲)"
                  className="px-2.5 py-1 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-md border border-gray-200 flex items-center gap-1 transition shrink-0 cursor-pointer"
                >
                  <RotateCcw className="w-3.5 h-3.5" />
                  <span>Reset</span>
                </button>
              </div>
            </div>
          </div>

        </div>
      </div>

      {/* Live Result Counter Row */}
      <div className="mt-4 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between text-xs text-gray-500 gap-2">
        <div className="font-bold text-[#0B1F3A]">
          Showing <span className="text-[#1E6FE0] font-black">{filteredCount}</span> of{' '}
          <span className="font-black">{totalCount}</span> vehicles found
        </div>

        {activeFiltersCount > 0 && (
          <div className="flex items-center gap-2">
            <span className="text-gray-400 font-medium">Active filters ({activeFiltersCount}):</span>
            <button
              onClick={resetFilters}
              className="text-[#1E6FE0] hover:underline font-bold flex items-center gap-1 cursor-pointer"
            >
              <span>Clear all</span>
            </button>
          </div>
        )}
      </div>
    </div>
  )
}

