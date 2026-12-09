import React, { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { Bike, Car, Layers } from 'lucide-react'

// Active Service Cities (Gujarat First, followed by Mumbai Network)
const CITIES = [
  {
    name: 'Rajkot',
    image: '/images/cities/rajkot.jpg',
    fallback: '/images/cities/rajkot.jpg',
    alt: 'Rajkot Atal Sarovar & Saurashtra Hub',
  },
  {
    name: 'Ahmedabad',
    image: '/images/cities/ahmedabad.jpg',
    fallback: '/images/cities/ahmedabad.jpg',
    alt: 'Ahmedabad Riverfront and Atal Bridge',
  },
  {
    name: 'Gandhinagar',
    image: 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=600&auto=format&fit=crop&q=80',
    fallback: 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=600&auto=format&fit=crop&q=80',
    alt: 'Gandhinagar Akshardham',
  },
  {
    name: 'Surat',
    image: 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=600&auto=format&fit=crop&q=80',
    fallback: 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?w=600&auto=format&fit=crop&q=80',
    alt: 'Surat Diamond Hub & Riverfront',
  },
  {
    name: 'Vadodara',
    image: 'https://images.unsplash.com/photo-1583089892943-e02e5b017b6a?w=600&auto=format&fit=crop&q=80',
    fallback: 'https://images.unsplash.com/photo-1583089892943-e02e5b017b6a?w=600&auto=format&fit=crop&q=80',
    alt: 'Vadodara Laxmi Vilas Palace',
  },
  {
    name: 'Morbi',
    image: '/images/cities/morbi.jpg',
    fallback: '/images/cities/morbi.jpg',
    alt: 'Morbi Mani Mandir Palace & Heritage',
  },
  {
    name: 'Mumbai',
    image: '/images/cities/mumbai.jpg',
    fallback: 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=600&auto=format&fit=crop&q=80',
    alt: 'Mumbai Gateway of India & Marine Drive',
  },
]

const TABS = [
  { id: 'bikes', label: 'Rent Bikes', icon: Bike, path: '/bikes' },
  { id: 'cars', label: 'Rent Cars', icon: Car, path: '/cars' },
  { id: 'all', label: 'All', icon: Layers, path: '/vehicles' },
]

export default function TopCities() {
  const navigate = useNavigate()
  const [activeTab, setActiveTab] = useState('bikes')

  const handleCityClick = (cityName) => {
    localStorage.setItem('selected_city', cityName)
    const typeParam = activeTab === 'all' ? 'all' : activeTab === 'cars' ? 'car' : 'bike'
    navigate(`/vehicles?city=${encodeURIComponent(cityName)}&type=${typeParam}`)
  }

  return (
    <section className="py-16 sm:py-20 bg-[#F8FAFC] border-t border-gray-100">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header with blue eyebrow and main title */}
        <div className="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
          <span className="text-[11px] font-extrabold text-[#1E6FE0] uppercase tracking-wider">
            TOP DESTINATIONS
          </span>
          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">
            Rent Vehicles in Top Indian City
          </h2>
          <p className="text-xs sm:text-sm text-gray-500 mt-1.5">
            Choose your destination and explore verified self-drive cars and bikes.
          </p>
        </div>

        {/* Category Tabs: "Rent Bikes", "Rent Cars" and "All" */}
        <div className="flex items-center justify-center gap-2 sm:gap-3 mb-12 flex-wrap">
          {TABS.map((tab) => {
            const Icon = tab.icon
            const isActive = activeTab === tab.id
            return (
              <button
                key={tab.id}
                type="button"
                onClick={() => setActiveTab(tab.id)}
                className={`flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm transition-all duration-200 active:scale-95 cursor-pointer ${
                  isActive
                    ? 'bg-[#FFC21A] text-[#0B1F3A] font-black shadow-md border border-[#FFC21A]'
                    : 'bg-white text-gray-700 font-bold border border-gray-200 hover:border-gray-400 hover:text-[#0B1F3A] shadow-xs'
                }`}
              >
                {Icon && (
                  <Icon
                    className={`w-4 h-4 ${
                      isActive ? 'text-[#0B1F3A]' : 'text-gray-500'
                    }`}
                  />
                )}
                <span>{tab.label}</span>
              </button>
            )
          })}
        </div>

        {/* 6 desktop, 4 tablet, 3 mobile centered grid of 150px circular city cards */}
        <div className="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-x-4 gap-y-8 sm:gap-x-6 sm:gap-y-10 justify-items-center max-w-6xl mx-auto">
          {CITIES.map((city) => (
            <button
              key={city.name}
              type="button"
              onClick={() => handleCityClick(city.name)}
              className="group flex flex-col items-center text-center cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FFC21A] rounded-2xl p-1"
            >
              {/* 150px circle with smooth scale-up and yellow ring on hover */}
              <div className="w-[150px] h-[150px] rounded-full overflow-hidden shadow-sm bg-white border border-gray-200 group-hover:border-transparent group-hover:ring-4 group-hover:ring-[#FFC21A] group-hover:scale-105 group-hover:shadow-xl transition-all duration-300 flex items-center justify-center">
                <img
                  src={city.image}
                  alt={city.alt || city.name}
                  loading="lazy"
                  className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                  onError={(e) => {
                    if (city.fallback && e.currentTarget.src !== city.fallback) {
                      e.currentTarget.src = city.fallback
                    }
                  }}
                />
              </div>

              {/* City Name below */}
              <span className="mt-3 text-xs sm:text-sm font-bold text-[#0B1F3A] group-hover:text-[#1E6FE0] transition-colors">
                {city.name}
              </span>
            </button>
          ))}
        </div>

      </div>
    </section>
  )
}
