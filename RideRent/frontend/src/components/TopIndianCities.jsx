import React, { useRef, useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { ChevronLeft, ChevronRight, MapPin } from 'lucide-react'

export const TOP_CITIES_LIST = [
  // 1. Gujarat Cities First
  {
    name: 'Rajkot',
    slug: 'rajkot',
    tagline: 'Atal Sarovar & Saurashtra Hub',
    image: '/images/cities/rajkot.jpg',
    fallback: '/images/cities/rajkot.jpg',
  },
  {
    name: 'Ahmedabad',
    slug: 'ahmedabad',
    tagline: 'Atal Bridge & Sabarmati Riverfront',
    image: '/images/cities/ahmedabad.jpg',
    fallback: 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Gandhinagar',
    slug: 'gandhinagar',
    tagline: 'Green City & Infocity Capital',
    image: '/images/cities/gandhinagar.jpg',
    fallback: '/images/cities/gandhinagar.jpg',
  },
  {
    name: 'Surat',
    slug: 'surat',
    tagline: 'Diamond City & Coastal Drives',
    image: '/images/cities/surat.jpg',
    fallback: 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Vadodara',
    slug: 'vadodara',
    tagline: 'Laxmi Vilas Palace Heritage',
    image: '/images/cities/vadodara.jpg',
    fallback: '/images/cities/vadodara.jpg',
  },
  {
    name: 'Morbi',
    slug: 'morbi',
    tagline: 'Ceramic Capital & Suspension Bridge Heritage',
    image: '/images/cities/morbi.jpg',
    fallback: '/images/cities/morbi.jpg',
  },
  // 2. Other Popular Destinations
  {
    name: 'Mumbai',
    slug: 'mumbai',
    tagline: 'Marine Drive & Gateway of India',
    image: '/images/cities/mumbai.jpg',
    fallback: 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Delhi',
    slug: 'delhi',
    tagline: 'Capital Heart & Historic Heritage',
    image: '/images/cities/delhi.jpg',
    fallback: '/images/cities/delhi.jpg',
  },
  {
    name: 'Gurgaon',
    slug: 'gurgaon',
    tagline: 'Cyber Hub & Modern Expressways',
    image: '/images/cities/gurgaon.jpg',
    fallback: 'https://images.unsplash.com/photo-1514565131-fce0801e5785?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Noida',
    slug: 'noida',
    tagline: 'Highways & High-rises',
    image: '/images/cities/noida.jpg',
    fallback: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Leh',
    slug: 'leh',
    tagline: 'Himalayan Passes & Monasteries',
    image: '/images/cities/leh.jpg',
    fallback: 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=800&auto=format&fit=crop&q=80',
  },
  {
    name: 'Manali',
    slug: 'manali',
    tagline: 'Snow-capped Valleys & Mountain Trails',
    image: '/images/cities/manali.jpg',
    fallback: 'https://images.unsplash.com/photo-1605649487212-47bdab064df7?w=800&auto=format&fit=crop&q=80',
  },
]

export default function TopIndianCities() {
  const navigate = useNavigate()
  const scrollContainerRef = useRef(null)
  const [activeIndex, setActiveIndex] = useState(0)

  // Track scroll position to update pagination dots
  const handleScroll = () => {
    if (!scrollContainerRef.current) return
    const { scrollLeft, scrollWidth, clientWidth } = scrollContainerRef.current
    const maxScroll = scrollWidth - clientWidth
    if (maxScroll <= 0) return
    const ratio = scrollLeft / maxScroll
    const totalDots = 6
    const index = Math.min(totalDots - 1, Math.round(ratio * (totalDots - 1)))
    setActiveIndex(index)
  }

  const scroll = (direction) => {
    if (!scrollContainerRef.current) return
    const scrollAmount = 340
    scrollContainerRef.current.scrollBy({
      left: direction === 'left' ? -scrollAmount : scrollAmount,
      behavior: 'smooth',
    })
  }

  const scrollToDot = (dotIndex) => {
    if (!scrollContainerRef.current) return
    const { scrollWidth, clientWidth } = scrollContainerRef.current
    const maxScroll = scrollWidth - clientWidth
    const target = (dotIndex / 5) * maxScroll
    scrollContainerRef.current.scrollTo({ left: target, behavior: 'smooth' })
    setActiveIndex(dotIndex)
  }

  const handleCityClick = (city) => {
    navigate(`/bike-rental-${city.slug}`)
  }

  return (
    <section id="cities" className="py-16 sm:py-24 bg-white relative overflow-hidden scroll-mt-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Section Header */}
        <div className="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
          <span className="inline-block text-xs sm:text-sm font-extrabold text-[#2563EB] tracking-wider uppercase bg-blue-50 px-3.5 py-1 rounded-full mb-3">
            Top Indian City
          </span>
          <h2 className="text-2xl sm:text-4xl lg:text-5xl font-black text-[#0B1F3A] tracking-tight">
            We are available in these popular City
          </h2>
          <p className="text-sm sm:text-base text-gray-500 mt-3 font-medium">
            Rent top-condition bikes and cars for city commutes, mountain trips, and highway adventures.
          </p>
        </div>

        {/* Carousel Container Wrapper with Left/Right Arrows */}
        <div className="relative group">
          
          {/* Left Arrow Button */}
          <button
            onClick={() => scroll('left')}
            type="button"
            className="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-3 sm:-translate-x-5 z-20 w-11 h-11 rounded-full bg-white text-gray-800 shadow-xl border border-gray-100 flex items-center justify-center hover:bg-gray-50 hover:scale-105 active:scale-95 transition-all cursor-pointer opacity-90 hover:opacity-100"
            aria-label="Scroll left"
          >
            <ChevronLeft className="w-6 h-6 text-[#0B1F3A]" />
          </button>

          {/* Right Arrow Button */}
          <button
            onClick={() => scroll('right')}
            type="button"
            className="absolute right-0 top-1/2 -translate-y-1/2 translate-x-3 sm:translate-x-5 z-20 w-11 h-11 rounded-full bg-white text-gray-800 shadow-xl border border-gray-100 flex items-center justify-center hover:bg-gray-50 hover:scale-105 active:scale-95 transition-all cursor-pointer opacity-90 hover:opacity-100"
            aria-label="Scroll right"
          >
            <ChevronRight className="w-6 h-6 text-[#0B1F3A]" />
          </button>

          {/* Horizontal Scrollable Carousel */}
          <div
            ref={scrollContainerRef}
            onScroll={handleScroll}
            className="flex gap-5 sm:gap-6 overflow-x-auto pb-4 pt-2 px-1 scroll-smooth no-scrollbar select-none"
            style={{ scrollSnapType: 'x mandatory', scrollbarWidth: 'none', msOverflowStyle: 'none' }}
          >
            {TOP_CITIES_LIST.map((city) => (
              <div
                key={city.slug}
                onClick={() => handleCityClick(city)}
                style={{ scrollSnapAlign: 'start' }}
                className="shrink-0 w-[240px] sm:w-[270px] bg-white rounded-3xl border border-gray-100/90 shadow-md hover:shadow-2xl transition-all duration-300 cursor-pointer group/card hover:-translate-y-1.5 overflow-hidden flex flex-col"
              >
                {/* Landmark Image on Top */}
                <div className="relative h-48 sm:h-56 w-full overflow-hidden bg-gray-100">
                  <img
                    src={city.image}
                    alt={`${city.name} Landmark`}
                    loading="lazy"
                    onError={(e) => {
                      if (city.fallback && e.target.src !== city.fallback) {
                        e.target.src = city.fallback
                      }
                    }}
                    className="w-full h-full object-cover group-hover/card:scale-108 transition-transform duration-500 ease-out"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-60 group-hover/card:opacity-40 transition-opacity" />
                </div>

                {/* City Name & Tagline Below */}
                <div className="p-4 sm:p-5 text-center flex-1 flex flex-col justify-center bg-white">
                  <h3 className="text-lg sm:text-xl font-black text-[#0B1F3A] group-hover/card:text-[#2563EB] transition-colors">
                    {city.name}
                  </h3>
                  <p className="text-xs text-gray-400 font-medium mt-0.5 line-clamp-1">
                    {city.tagline}
                  </p>
                  <div className="mt-3 text-xs font-bold text-[#2563EB] inline-flex items-center justify-center gap-1 opacity-0 group-hover/card:opacity-100 transition-opacity">
                    <span>Explore Fleet</span>
                    <ChevronRight className="w-3.5 h-3.5" />
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Pagination Dots Below Carousel (Active dot is a blue pill) */}
        <div className="flex items-center justify-center gap-2 mt-8">
          {[0, 1, 2, 3, 4, 5].map((idx) => {
            const isActive = activeIndex === idx
            return (
              <button
                key={idx}
                type="button"
                onClick={() => scrollToDot(idx)}
                className={`transition-all duration-300 rounded-full cursor-pointer ${
                  isActive
                    ? 'w-8 h-2.5 bg-[#2563EB]'
                    : 'w-2.5 h-2.5 bg-gray-300 hover:bg-gray-400'
                }`}
                aria-label={`Go to slide ${idx + 1}`}
              />
            )
          })}
        </div>

      </div>
    </section>
  )
}

