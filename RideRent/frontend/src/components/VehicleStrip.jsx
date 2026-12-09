import React, { useRef, useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { ChevronLeft, ChevronRight } from 'lucide-react'
import VehicleCard from './VehicleCard'

/**
 * Horizontal Strip with Arrow Controls & Responsive Snapping
 * Uses simple clean white cards matching Photo 3 / VehicleCard specification.
 */
export default function VehicleStrip({
  title,
  items = [],
  icon,
  badgeText,
  bookingType = 'self_drive',
}) {
  const navigate = useNavigate()
  const scrollRef = useRef(null)
  const [canScrollLeft, setCanScrollLeft] = useState(false)
  const [canScrollRight, setCanScrollRight] = useState(false)

  // Update arrow states based on scroll position
  const checkScroll = () => {
    const el = scrollRef.current
    if (!el) return
    const { scrollLeft, scrollWidth, clientWidth } = el
    setCanScrollLeft(scrollLeft > 10)
    setCanScrollRight(scrollLeft < scrollWidth - clientWidth - 10)
  }

  useEffect(() => {
    checkScroll()
    const el = scrollRef.current
    if (el) {
      el.addEventListener('scroll', checkScroll, { passive: true })
      window.addEventListener('resize', checkScroll)
    }
    return () => {
      if (el) el.removeEventListener('scroll', checkScroll)
      window.removeEventListener('resize', checkScroll)
    }
  }, [items])

  const handleScroll = (direction) => {
    const el = scrollRef.current
    if (!el) return
    const scrollAmount = el.clientWidth * 0.75
    el.scrollBy({
      left: direction === 'left' ? -scrollAmount : scrollAmount,
      behavior: 'smooth',
    })
  }

  if (!items || items.length === 0) return null

  const isBike = title?.toLowerCase().includes('bike')

  return (
    <div className="relative mb-10 last:mb-0">
      {/* Strip Header with Section Title, Count & Desktop Navigation Arrows */}
      <div className="flex items-center justify-between mb-4 px-1">
        <div className="flex items-center gap-2.5">
          <div
            className={`w-8 h-8 rounded-xl flex items-center justify-center shadow-xs ${
              isBike ? 'bg-[#FFC21A] text-[#0B1F3A]' : 'bg-[#0B1F3A] text-[#FFC21A]'
            }`}
          >
            {icon}
          </div>
          <h3 className="text-xl font-extrabold text-[#0B1F3A] flex items-center gap-2">
            <span>{title}</span>
            <span className="text-sm font-bold text-gray-500 font-sans">
              ({items.length})
            </span>
          </h3>
          {badgeText && (
            <span className="hidden sm:inline-block text-[11px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
              {badgeText}
            </span>
          )}
        </div>

        {/* Desktop Left / Right Arrow Buttons */}
        <div className="hidden sm:flex items-center gap-2">
          <button
            type="button"
            onClick={() => handleScroll('left')}
            disabled={!canScrollLeft}
            aria-label={`Scroll ${title} left`}
            className={`w-8 h-8 rounded-full border flex items-center justify-center transition shadow-2xs cursor-pointer ${
              canScrollLeft
                ? 'bg-white border-gray-200 text-[#0B1F3A] hover:bg-gray-50 hover:border-gray-300'
                : 'bg-gray-100/80 border-gray-100 text-gray-300 cursor-not-allowed'
            }`}
          >
            <ChevronLeft className="w-4 h-4 stroke-[2.5]" />
          </button>
          <button
            type="button"
            onClick={() => handleScroll('right')}
            disabled={!canScrollRight}
            aria-label={`Scroll ${title} right`}
            className={`w-8 h-8 rounded-full border flex items-center justify-center transition shadow-2xs cursor-pointer ${
              canScrollRight
                ? 'bg-white border-gray-200 text-[#0B1F3A] hover:bg-gray-50 hover:border-gray-300'
                : 'bg-gray-100/80 border-gray-100 text-gray-300 cursor-not-allowed'
            }`}
          >
            <ChevronRight className="w-4 h-4 stroke-[2.5]" />
          </button>
        </div>
      </div>

      {/* Horizontal Scroll Track */}
      <div className="relative group/track">
        {/* Left Fade Hint on Desktop when scrolled */}
        {canScrollLeft && (
          <div className="hidden md:block absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none" />
        )}

        <div
          ref={scrollRef}
          tabIndex={0}
          aria-label={`${title} showcase strip, use left and right arrow keys to scroll`}
          onKeyDown={(e) => {
            if (e.key === 'ArrowRight') {
              e.preventDefault()
              handleScroll('right')
            } else if (e.key === 'ArrowLeft') {
              e.preventDefault()
              handleScroll('left')
            }
          }}
          className="flex items-stretch gap-4 sm:gap-5 overflow-x-auto overflow-y-hidden py-3 px-1 scroll-smooth snap-x snap-mandatory focus:outline-none focus:ring-1 focus:ring-[#1E6FE0]/30 rounded-2xl"
          style={{
            scrollbarWidth: 'none',
            msOverflowStyle: 'none',
          }}
        >
          {items.map((vehicle) => (
            <div
              key={`strip-${vehicle.id}`}
              className="w-[260px] sm:w-[280px] shrink-0 snap-start flex flex-col"
            >
              <VehicleCard
                vehicle={vehicle}
                variant="mockup"
                bookingType={bookingType}
                onViewDetails={(v) => navigate(`/${v.type === 'bike' ? 'bike' : 'car'}/${v.id}`)}
                onBookNow={(v) => navigate(`/${v.type === 'bike' ? 'bike' : 'car'}/${v.id}`)}
              />
            </div>
          ))}
        </div>

        {/* Right Fade Hint on Desktop when more items available */}
        {canScrollRight && (
          <div className="hidden md:block absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none" />
        )}
      </div>
    </div>
  )
}
