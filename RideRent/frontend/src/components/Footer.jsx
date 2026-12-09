import React from 'react'
import { Link, useLocation } from 'react-router-dom'
import {
  Car,
  Bike,
  User,
  Ban,
  Headphones,
  Phone,
  Mail,
  MapPin,
  ChevronRight,
} from 'lucide-react'

function FacebookIcon(props) {
  return (
    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" {...props}>
      <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
    </svg>
  )
}

function InstagramIcon(props) {
  return (
    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" {...props}>
      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
    </svg>
  )
}

function TwitterXIcon(props) {
  return (
    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" {...props}>
      <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
    </svg>
  )
}

function YoutubeIcon(props) {
  return (
    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" {...props}>
      <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
    </svg>
  )
}

export default function Footer() {
  const location = useLocation()

  const handleHomeClick = (e) => {
    e.preventDefault()
    if ('scrollRestoration' in window.history) {
      window.history.scrollRestoration = 'manual'
    }
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' })
    if (location.pathname === '/') {
      window.location.reload()
    } else {
      window.location.href = '/'
    }
  }

  return (
    <footer className="bg-[#0B1E38] text-white border-t border-[#132A4D] mt-auto">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="grid grid-cols-1 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#1A3459] gap-8 md:gap-0">

          {/* COLUMN 1: Brand Info */}
          <div className="space-y-4 md:pr-8">
            <Link to="/" onClick={handleHomeClick} className="inline-flex items-center gap-2.5">
              <div className="w-9 h-9 rounded-xl bg-[#FFC21A] flex items-center justify-center shadow-xs">
                <Car className="w-5 h-5 text-[#0B1E38] stroke-[2.5]" />
              </div>
              <span className="text-2xl font-black tracking-tight text-white">
                Ride<span className="text-[#FFC21A]">Rent</span>
              </span>
            </Link>

            <p className="text-gray-300 text-xs sm:text-sm leading-relaxed max-w-xs font-normal">
              Rent Cars &amp; Bikes easily, safely and affordably. Your perfect ride is just a click away!
            </p>

            <div className="flex items-center space-x-2.5 pt-1">
              <a
                href="https://facebook.com"
                target="_blank"
                rel="noreferrer"
                aria-label="Facebook"
                className="w-8 h-8 rounded-full border border-[#23426E] bg-[#102747] flex items-center justify-center text-gray-200 hover:text-[#FFC21A] hover:border-[#FFC21A] transition"
              >
                <FacebookIcon />
              </a>
              <a
                href="https://instagram.com"
                target="_blank"
                rel="noreferrer"
                aria-label="Instagram"
                className="w-8 h-8 rounded-full border border-[#23426E] bg-[#102747] flex items-center justify-center text-gray-200 hover:text-[#FFC21A] hover:border-[#FFC21A] transition"
              >
                <InstagramIcon />
              </a>
              <a
                href="https://twitter.com"
                target="_blank"
                rel="noreferrer"
                aria-label="X (Twitter)"
                className="w-8 h-8 rounded-full border border-[#23426E] bg-[#102747] flex items-center justify-center text-gray-200 hover:text-[#FFC21A] hover:border-[#FFC21A] transition"
              >
                <TwitterXIcon />
              </a>
              <a
                href="https://youtube.com"
                target="_blank"
                rel="noreferrer"
                aria-label="YouTube"
                className="w-8 h-8 rounded-full border border-[#23426E] bg-[#102747] flex items-center justify-center text-gray-200 hover:text-[#FFC21A] hover:border-[#FFC21A] transition"
              >
                <YoutubeIcon />
              </a>
            </div>
          </div>

          {/* COLUMN 2: Quick Links */}
          <div className="pt-6 md:pt-0 md:px-8 space-y-3.5">
            <div className="flex items-center gap-2">
              <span className="w-1 h-4 bg-[#FFC21A] rounded-full inline-block" />
              <h4 className="text-white font-extrabold text-base tracking-wide">
                Quick Links
              </h4>
            </div>

            <ul className="space-y-2.5 text-xs sm:text-sm text-gray-300">
              <li>
                <Link to="/" onClick={handleHomeClick} className="flex items-center gap-1.5 hover:text-[#FFC21A] transition group">
                  <ChevronRight className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#FFC21A] transition" />
                  <span>Home</span>
                </Link>
              </li>
              <li>
                <Link to="/about" className="flex items-center gap-1.5 hover:text-[#FFC21A] transition group">
                  <ChevronRight className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#FFC21A] transition" />
                  <span>About Us</span>
                </Link>
              </li>
              <li>
                <Link to="/vehicles" className="flex items-center gap-1.5 hover:text-[#FFC21A] transition group">
                  <ChevronRight className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#FFC21A] transition" />
                  <span>Our Vehicles</span>
                </Link>
              </li>
              <li>
                <Link to="/my-bookings" className="flex items-center gap-1.5 hover:text-[#FFC21A] transition group">
                  <ChevronRight className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#FFC21A] transition" />
                  <span>Bookings</span>
                </Link>
              </li>
              <li>
                <Link to="/contact" className="flex items-center gap-1.5 hover:text-[#FFC21A] transition group">
                  <ChevronRight className="w-3.5 h-3.5 text-gray-400 group-hover:text-[#FFC21A] transition" />
                  <span>Contact Us</span>
                </Link>
              </li>
            </ul>
          </div>

          {/* COLUMN 3: Our Services */}
          <div className="pt-6 md:pt-0 md:px-8 space-y-3.5">
            <div className="flex items-center gap-2">
              <span className="w-1 h-4 bg-[#FFC21A] rounded-full inline-block" />
              <h4 className="text-white font-extrabold text-base tracking-wide">
                Our Services
              </h4>
            </div>

            <ul className="space-y-2.5 text-xs sm:text-sm text-gray-300">
              <li>
                <Link to="/vehicles?type=car" className="flex items-center gap-2.5 hover:text-[#FFC21A] transition">
                  <Car className="w-4 h-4 text-gray-300" />
                  <span>Car Rental</span>
                </Link>
              </li>
              <li>
                <Link to="/vehicles?type=bike" className="flex items-center gap-2.5 hover:text-[#FFC21A] transition">
                  <Bike className="w-4 h-4 text-gray-300" />
                  <span>Bike Rental</span>
                </Link>
              </li>
              <li>
                <Link to="/vehicles?driver=with_driver" className="flex items-center gap-2.5 hover:text-[#FFC21A] transition">
                  <User className="w-4 h-4 text-gray-300" />
                  <span>With Driver</span>
                </Link>
              </li>
              <li>
                <Link to="/vehicles?driver=without_driver" className="flex items-center gap-2.5 hover:text-[#FFC21A] transition">
                  <Ban className="w-4 h-4 text-gray-300" />
                  <span>Without Driver</span>
                </Link>
              </li>
              <li>
                <div className="flex items-center gap-2.5 text-gray-300">
                  <Headphones className="w-4 h-4 text-gray-300" />
                  <span>24/7 Support</span>
                </div>
              </li>
            </ul>
          </div>

          {/* COLUMN 4: Contact Info */}
          <div className="pt-6 md:pt-0 md:pl-8 space-y-3.5">
            <div className="flex items-center gap-2">
              <span className="w-1 h-4 bg-[#FFC21A] rounded-full inline-block" />
              <h4 className="text-white font-extrabold text-base tracking-wide">
                Contact Info
              </h4>
            </div>

            <ul className="space-y-3 text-xs sm:text-sm text-gray-300">
              <li className="flex items-start gap-2.5">
                <MapPin className="w-4 h-4 text-[#FFC21A] shrink-0 mt-1" />
                <span className="leading-snug">
                  SG Highway, Ahmedabad, Gujarat 380054
                </span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[#FFC21A] shrink-0" />
                <a href="tel:+919726579997" className="hover:text-[#FFC21A] transition font-medium">
                  +91 97265 79997
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="w-4 h-4 text-[#FFC21A] shrink-0" />
                <a href="mailto:info@riderent.com" className="hover:text-[#FFC21A] transition font-medium">
                  info@riderent.com
                </a>
              </li>
            </ul>
          </div>

        </div>

        {/* BOTTOM COPYRIGHT BAR */}
        <div className="mt-10 pt-6 border-t border-[#1A3459] flex items-center justify-center text-xs text-gray-400 text-center">
          <p className="text-gray-300">
            © 2026 <strong className="text-[#FFC21A]">RideRent</strong>. All Rights Reserved. | Designed with <span className="text-red-500">❤️</span> for Your Journey
          </p>
        </div>
      </div>
    </footer>
  )
}
