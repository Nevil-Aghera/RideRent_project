import React, { useState, useEffect, useMemo } from 'react'
import { useParams, useSearchParams, useNavigate, useLocation } from 'react-router-dom'
import {
  Car,
  User,
  Phone,
  Mail,
  CreditCard,
  FileText,
  Calendar,
  Clock,
  ArrowRight,
  ArrowLeft,
  Check,
  Info,
  ChevronDown,
} from 'lucide-react'
import api, { resolveImageUrl } from '../api'
import { useAuth } from '../context/AuthContext'
import {
  VEHICLES_CATALOG,
  getVehicleDailyPrice,
} from '../data/vehicleCatalog'
import { ALL_INDIAN_CITIES, getSortedCities, getLocationsForCity } from '../data/citiesData'
import { createBooking } from '../services/bookingService'
import toast from 'react-hot-toast'

export default function BookingPage() {
  const params = useParams()
  const [searchParams] = useSearchParams()
  const navigate = useNavigate()
  const location = useLocation()
  const { user } = useAuth()

  // -------------------------------------------------------------
  // 1. RESOLVE SELECTED VEHICLE
  // -------------------------------------------------------------
  const [vehiclesList, setVehiclesList] = useState(VEHICLES_CATALOG)

  const resolvedVehicleId = useMemo(() => {
    if (params.id && !isNaN(params.id)) return String(params.id)
    if (params.vehicleId && !isNaN(params.vehicleId)) return String(params.vehicleId)

    const qVid = searchParams.get('vehicle_id') || searchParams.get('id') || searchParams.get('vehicle')
    if (qVid) return String(qVid)

    if (location.state?.vehicleId) return String(location.state.vehicleId)
    if (location.state?.vehicle?.id) return String(location.state.vehicle.id)

    const savedId = typeof window !== 'undefined' ? localStorage.getItem('selected_vehicle_id') : null
    if (savedId) return String(savedId)

    return '5'
  }, [params.id, params.vehicleId, searchParams, location.state])

  const [selectedVehicleId, setSelectedVehicleId] = useState(resolvedVehicleId)

  useEffect(() => {
    if (resolvedVehicleId) {
      setSelectedVehicleId(resolvedVehicleId)
    }
  }, [resolvedVehicleId])

  useEffect(() => {
    api
      .get('/vehicles?all=1')
      .then((res) => {
        const list = Array.isArray(res.data?.data) ? res.data.data : []
        if (list.length > 0) {
          const map = new Map()
          VEHICLES_CATALOG.forEach((v) => map.set(String(v.id), v))
          list.forEach((v) => map.set(String(v.id), { ...map.get(String(v.id)), ...v }))
          setVehiclesList(Array.from(map.values()))
        }
      })
      .catch(() => { })
  }, [])

  const [availableCities, setAvailableCities] = useState(ALL_INDIAN_CITIES)

  useEffect(() => {
    let isMounted = true
    api
      .get('/cities')
      .then((res) => {
        if (!isMounted) return
        const list = Array.isArray(res.data)
          ? res.data
          : Array.isArray(res.data?.cities)
            ? res.data.cities
            : Array.isArray(res.data?.data)
              ? res.data.data.map((c) => (typeof c === 'object' ? c.name : c))
              : []
        if (list.length > 0) {
          const merged = Array.from(new Set([...ALL_INDIAN_CITIES, ...list]))
          setAvailableCities(getSortedCities(merged))
        }
      })
      .catch(() => { })
    return () => {
      isMounted = false
    }
  }, [])

  const currentVehicle = useMemo(() => {
    const found =
      vehiclesList.find((v) => String(v.id) === String(selectedVehicleId)) ||
      VEHICLES_CATALOG.find((v) => String(v.id) === String(selectedVehicleId)) ||
      VEHICLES_CATALOG.find((v) => String(v.id) === '5') ||
      VEHICLES_CATALOG[0]
    return found
  }, [vehiclesList, selectedVehicleId])

  // -------------------------------------------------------------
  // 2. WIZARD STEP STATE (1 -> 2 -> 3)
  // -------------------------------------------------------------
  const [currentStep, setCurrentStep] = useState(1)

  // Touched state for showing inline error messages
  const [touched, setTouched] = useState({
    customerName: false,
    customerPhone: false,
    customerEmail: false,
    aadharNumber: false,
    drivingLicenceNumber: false,
    pickupCity: false,
    dropCity: false,
  })

  // -------------------------------------------------------------
  // CUSTOMER DETAILS & VALIDATIONS
  // -------------------------------------------------------------
  const [customerName, setCustomerName] = useState('')
  const [customerPhone, setCustomerPhone] = useState('')
  const [customerEmail, setCustomerEmail] = useState('')
  const [realAadhar, setRealAadhar] = useState('')
  const [realDl, setRealDl] = useState('')

  // Focus state for masking on blur and showing real formatted number while focused
  const [isAadharFocused, setIsAadharFocused] = useState(false)
  const [isDlFocused, setIsDlFocused] = useState(false)

  // Auto-formatted Aadhaar (XXXX XXXX XXXX)
  const formatAadhar = (digits) => {
    if (!digits) return ''
    const parts = []
    for (let i = 0; i < digits.length; i += 4) {
      parts.push(digits.slice(i, i + 4))
    }
    return parts.join(' ')
  }

  // Masked Aadhaar: only last 4 digits visible (XXXX XXXX 0123)
  const maskAadhar = (digits) => {
    if (!digits) return ''
    const last4 = digits.slice(-4)
    return `XXXX XXXX ${last4}`
  }

  // Auto-formatted DL (strictly 10 characters formatted as XXXX XX XXXX, e.g. GJ03 FG 3654)
  const formatDl = (raw) => {
    if (!raw) return ''
    const clean = raw.slice(0, 10)
    if (clean.length > 6) {
      return `${clean.slice(0, 4)} ${clean.slice(4, 6)} ${clean.slice(6, 10)}`
    }
    if (clean.length > 4) {
      return `${clean.slice(0, 4)} ${clean.slice(4, 6)}`
    }
    return clean
  }

  // Masked DL: strictly matches XXXX XX XXXX (e.g. XXXX XX 3654)
  const maskDl = (raw) => {
    if (!raw) return ''
    const clean = raw.slice(0, 10)
    const last4 = clean.slice(-4)
    return `XXXX XX ${last4}`
  }

  // Displayed value for Aadhaar
  const displayedAadhar = isAadharFocused
    ? formatAadhar(realAadhar)
    : (realAadhar ? maskAadhar(realAadhar) : '')

  // Displayed value for DL
  const displayedDl = isDlFocused
    ? formatDl(realDl)
    : (realDl ? maskDl(realDl) : '')

  // Handling Aadhaar typing
  const handleAadharChange = (e) => {
    const val = e.target.value
    if (val.includes('X') && !isAadharFocused) return
    const raw = val.replace(/\D/g, '').slice(0, 12)
    setRealAadhar(raw)
  }

  // Handling DL typing - strictly max 10 characters (4 + 2 + 4), no extra characters allowed
  const handleDlChange = (e) => {
    const val = e.target.value
    if (val.includes('X') && !isDlFocused) return
    const raw = val.replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 10)
    setRealDl(raw)
  }

  // Field validations (relaxed to support any valid 10-digit phone, formatted/masked DL, etc.)
  const isNameValid = useMemo(() => {
    const trimmed = customerName.trim()
    return trimmed.length >= 2
  }, [customerName])

  const cleanPhone = useMemo(() => {
    return customerPhone.replace(/\D/g, '').slice(0, 10)
  }, [customerPhone])

  const isPhoneValid = useMemo(() => {
    return cleanPhone.length === 10
  }, [cleanPhone])

  const isEmailValid = useMemo(() => {
    const trimmed = customerEmail.trim()
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)
  }, [customerEmail])

  const isAadharValid = useMemo(() => {
    if (!realAadhar) return true // Optional unless provided
    return realAadhar.length >= 4
  }, [realAadhar])

  // -------------------------------------------------------------
  // SCHEDULE & LOCATIONS
  // -------------------------------------------------------------
  const [tripType, setTripType] = useState('one_way') // 'one_way' | 'round_trip'
  const [pickupCity, setPickupCity] = useState('')
  const [pickupLocation, setPickupLocation] = useState('')
  const [dropCity, setDropCity] = useState('')
  const [dropLocation, setDropLocation] = useState('')

  const pickupLocationOptions = useMemo(() => {
    return getLocationsForCity(pickupCity)
  }, [pickupCity])

  const dropLocationOptions = useMemo(() => {
    return getLocationsForCity(dropCity)
  }, [dropCity])

  // Dates & Times (local timezone, matching Admin Panel: tomorrow & day-after-tomorrow)
  const formatLocalDate = (offsetDays = 0) => {
    const d = new Date()
    d.setDate(d.getDate() + offsetDays)
    const y = d.getFullYear()
    const m = String(d.getMonth() + 1).padStart(2, '0')
    const day = String(d.getDate()).padStart(2, '0')
    return `${y}-${m}-${day}`
  }
  const todayStr = () => formatLocalDate(0)

  const [pickupDate, setPickupDate] = useState(() => formatLocalDate(1))
  const [pickupTime, setPickupTime] = useState('10:00 AM')
  const [returnDate, setReturnDate] = useState(() => formatLocalDate(2))
  const [returnTime, setReturnTime] = useState('07:00 PM')

  // Driver Option: With Driver vs Self-Drive
  const [driverOption, setDriverOption] = useState('with_driver')
  const isWithDriver = driverOption === 'with_driver'

  const isDatesValid = useMemo(() => {
    try {
      if (!pickupDate || !returnDate) return false
      return returnDate >= pickupDate
    } catch {
      return false
    }
  }, [pickupDate, returnDate])

  // Total Days Calculation (Min 1 day)
  const rentalDays = useMemo(() => {
    try {
      if (!pickupDate || !returnDate) return 1
      const pDate = new Date(pickupDate)
      const rDate = new Date(returnDate)
      const diffDays = Math.round((rDate - pDate) / (1000 * 60 * 60 * 24))
      return diffDays > 0 ? diffDays : 1
    } catch {
      return 1
    }
  }, [pickupDate, returnDate])

  // Step 1 Validity: If Without Driver, drop city & drop location are automatically matched
  const isStep1Valid = Boolean(
    pickupCity &&
    pickupLocation &&
    (isWithDriver ? (dropCity && dropLocation) : true) &&
    pickupDate &&
    isDatesValid
  )

  // Step 2 Validity:
  // With Driver: DL is NOT required!
  // Without Driver: DL is required.
  const isDlValid = useMemo(() => {
    if (isWithDriver) return true
    return Boolean(realDl && realDl.length >= 4)
  }, [isWithDriver, realDl])

  const isStep2Valid = useMemo(() => {
    return Boolean(isNameValid && isPhoneValid && isEmailValid && isDlValid)
  }, [isNameValid, isPhoneValid, isEmailValid, isDlValid])

  // -------------------------------------------------------------
  // STEP 3 STATE: PAYMENT METHOD & PRICE BREAKDOWN
  // -------------------------------------------------------------
  const [paymentMethod, setPaymentMethod] = useState('upi') // 'upi' | 'netbanking' | 'cod'
  const [isProcessingPayment, setIsProcessingPayment] = useState(false)

  // Pricing Resolution
  const dailyVehicleRate = useMemo(() => {
    const name = currentVehicle.name || ''
    if (name.toLowerCase().includes('baleno')) return 1700
    if (name.toLowerCase().includes('seltos')) return 1600
    return getVehicleDailyPrice(
      name,
      currentVehicle.price_per_day || currentVehicle.price_per_hour || 1700
    )
  }, [currentVehicle])

  const isBikeVehicle = useMemo(() => {
    const t = (currentVehicle.type || '').toLowerCase()
    const n = (currentVehicle.name || '').toLowerCase()
    return t === 'bike' || n.includes('activa') || n.includes('pulsar') || n.includes('scooter')
  }, [currentVehicle])

  // Financial calculations
  const calculateFinancials = (rate, days, withDriver, isBike) => {
    const d = Math.max(1, Number(days) || 1)
    const rent = Math.round(rate * d)
    const driver = withDriver ? Math.round(800 * d) : 0
    const taxable = rent + driver
    const gst = Math.round(taxable * 0.05)
    const total = taxable + gst
    return { rent, driver, gst, total }
  }

  const {
    rent: vehicleRentalTotal,
    driver: driverChargesTotal,
    gst: gstAmount,
    total: totalPayableAmount,
  } = useMemo(() => {
    return calculateFinancials(dailyVehicleRate, rentalDays, isWithDriver, isBikeVehicle)
  }, [dailyVehicleRate, rentalDays, isWithDriver, isBikeVehicle])

  // Vehicle Image Resolver
  const vehiclePhoto = useMemo(() => {
    if (currentVehicle.main_image) return resolveImageUrl(currentVehicle.main_image)
    if (currentVehicle.front_image) return resolveImageUrl(currentVehicle.front_image)
    const name = (currentVehicle.name || '').toLowerCase()
    if (name.includes('baleno')) return '/images/vehicles/maruti-baleno/1-front.jpg'
    if (name.includes('seltos')) return '/images/vehicles/kia-seltos/1-front.jpg'
    if (name.includes('bmw')) return '/images/vehicles/bmw-3-series/1-front.jpg'
    if (name.includes('ertiga')) return '/images/vehicles/maruti-ertiga/1-front.jpg'
    if (name.includes('corolla')) return '/images/vehicles/toyota-corolla/1-front.jpg'
    if (name.includes('creta')) return '/images/vehicles/hyundai-creta/1-front.jpg'
    if (name.includes('pulsar')) return '/images/vehicles/bajaj-pulsar-ns200/1-side.jpg'
    return '/images/vehicles/maruti-baleno/1-front.jpg'
  }, [currentVehicle])

  // -------------------------------------------------------------
  // STEP NAVIGATION HANDLERS
  // -------------------------------------------------------------
  const goToNextStep = () => {
    if (currentStep === 1) {
      setTouched((prev) => ({
        ...prev,
        pickupCity: true,
        dropCity: true,
      }))
      if (!pickupCity) {
        toast.error('Please select a Pickup City.')
        return
      }
      if (isWithDriver && !dropCity) {
        toast.error('Please select a Drop City.')
        return
      }
      if (!isDatesValid) {
        toast.error('Return date must be on or after pickup date.')
        return
      }
      if (!isWithDriver) {
        setDropCity(pickupCity)
        setDropLocation(pickupLocation)
      }
      setCurrentStep(2)
      window.scrollTo({ top: 120, behavior: 'smooth' })
    } else if (currentStep === 2) {
      setTouched((prev) => ({
        ...prev,
        customerName: true,
        customerPhone: true,
        customerEmail: true,
        aadharNumber: true,
        drivingLicenceNumber: true,
      }))
      if (!customerName || customerName.trim().length < 2) {
        toast.error('Please enter your full name.')
        return
      }
      if (cleanPhone.length !== 10) {
        toast.error('Please enter a valid 10-digit mobile number.')
        return
      }
      if (!customerEmail || !customerEmail.includes('@') || !customerEmail.includes('.')) {
        toast.error('Please enter a valid email address.')
        return
      }
      if (!isWithDriver && (!realDl || realDl.length < 4)) {
        toast.error('Please enter your driving licence number.')
        return
      }
      setCurrentStep(3)
      window.scrollTo({ top: 120, behavior: 'smooth' })
    }
  }

  const goToPreviousStep = () => {
    if (currentStep > 1) {
      setCurrentStep((prev) => prev - 1)
      window.scrollTo({ top: 120, behavior: 'smooth' })
    }
  }

  // -------------------------------------------------------------
  // SUBMIT BOOKING REQUEST (Status = PENDING)
  // -------------------------------------------------------------
  const handlePayAndConfirm = async () => {
    setIsProcessingPayment(true)

    try {
      const randomRideCode = 'RIDE' + Math.floor(7000 + Math.random() * 300)
      const paymentId = 'pay_secure_' + Date.now().toString(36) + Math.random().toString(36).substring(2, 6)

      const bookingPayload = {
        booking_number: randomRideCode,
        customer_name: customerName.trim(),
        customer_phone: cleanPhone,
        customer_email: customerEmail.trim(),
        aadhar_number: formatAadhar(realAadhar) || realAadhar,
        driving_licence_number: isWithDriver ? null : (formatDl(realDl) || realDl),
        vehicle_id: currentVehicle.id,
        vehicle_name: currentVehicle.name,
        vehicle_type: isBikeVehicle ? 'bike' : (currentVehicle.type || 'car'),
        vehicle_image: vehiclePhoto,
        trip_type: isWithDriver && dropCity !== pickupCity ? 'one_way' : 'round_trip',
        route: isWithDriver && dropCity && dropCity !== pickupCity ? `${pickupCity} → ${dropCity}` : `${pickupCity} Local / Round Trip`,
        pickup_city: pickupCity,
        pickup_location: pickupLocation,
        drop_city: isWithDriver ? (dropCity || pickupCity) : pickupCity,
        drop_location: isWithDriver ? (dropLocation || pickupLocation) : pickupLocation,
        return_pickup_city: isWithDriver ? dropCity : pickupCity,
        return_drop_city: pickupCity,
        pickup_date: pickupDate,
        pickup_time: pickupTime,
        return_date: returnDate,
        return_time: returnTime,
        rental_days: rentalDays,
        driver_option: driverOption,
        driver_charges: driverChargesTotal,
        daily_rate: dailyVehicleRate,
        refundable_deposit: 0,
        gst_amount: gstAmount,
        total_amount: totalPayableAmount,
        status: 'pending',
        payment_status: paymentMethod === 'cod' ? 'PENDING' : 'PAID',
        payment_id: paymentId,
        payment_method: paymentMethod === 'cod' ? 'COD' : (paymentMethod === 'netbanking' ? 'Net Banking' : 'UPI'),
      }

      await createBooking(bookingPayload)
      toast.success('Your booking request has been submitted successfully. Your booking is waiting for Admin approval.')
      navigate('/my-bookings')
    } catch (err) {
      console.error('Booking submission error:', err)
      const msg = err.message || err.response?.data?.message || 'Failed to submit booking request. Please retry.'
      toast.error(msg)
    } finally {
      setIsProcessingPayment(false)
    }
  }

  // -------------------------------------------------------------
  // MAIN 3-STEP WIZARD RENDER (Matches Panels 1, 2, 3)
  // -------------------------------------------------------------
  return (
    <div className="bg-[#FAFBFD] min-h-screen py-10 sm:py-14 text-[#0B1F3A]">
      <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* Back Link */}
        <div className="mb-6 flex items-center justify-between">
          <button
            onClick={() => navigate(-1)}
            className="inline-flex items-center gap-2 text-xs font-extrabold text-gray-500 hover:text-[#0B1F3A] transition cursor-pointer"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Back to Fleet</span>
          </button>

          <span className="text-xs font-bold text-gray-400">
            Booking Experience: <strong className="text-[#0B1F3A]">Instant Reservation</strong>
          </span>
        </div>

        {/* ========================================================
            PROGRESS STEPPER (Matching Panels 1, 2, 3 header)
           ======================================================== */}
        <div className="bg-white rounded-3xl p-5 sm:p-7 shadow-xs border border-gray-100 mb-8">
          <div className="flex items-center justify-between relative max-w-2xl mx-auto">
            {/* Step 1 Pill */}
            <div
              onClick={() => setCurrentStep(1)}
              className="flex items-center gap-3 relative z-10 cursor-pointer"
            >
              <div
                className={`w-10 h-10 rounded-2xl font-black text-sm flex items-center justify-center transition shadow-sm ${
                  currentStep === 1
                    ? 'bg-[#FFC21A] text-[#0B1F3A] ring-4 ring-[#FFC21A]/20'
                    : currentStep > 1
                    ? 'bg-emerald-500 text-white'
                    : 'bg-gray-100 text-gray-400'
                }`}
              >
                {currentStep > 1 ? <Check className="w-5 h-5 stroke-[3]" /> : '1'}
              </div>
              <div className="hidden sm:block text-left">
                <span className="text-[10px] font-black uppercase tracking-wider text-gray-400 block">Step 1</span>
                <span className="text-xs font-black text-[#0B1F3A]">Vehicle &amp; Schedule</span>
              </div>
            </div>

            {/* Line 1 -> 2 */}
            <div
              className={`flex-1 h-1 mx-3 sm:mx-6 rounded-full transition-all ${
                currentStep > 1 ? 'bg-emerald-500' : 'bg-gray-200'
              }`}
            />

            {/* Step 2 Pill */}
            <div
              onClick={() => {
                if (isStep1Valid) setCurrentStep(2)
              }}
              className="flex items-center gap-3 relative z-10 cursor-pointer"
            >
              <div
                className={`w-10 h-10 rounded-2xl font-black text-sm flex items-center justify-center transition shadow-sm ${
                  currentStep === 2
                    ? 'bg-[#FFC21A] text-[#0B1F3A] ring-4 ring-[#FFC21A]/20'
                    : currentStep > 2
                    ? 'bg-emerald-500 text-white'
                    : 'bg-gray-100 text-gray-400'
                }`}
              >
                {currentStep > 2 ? <Check className="w-5 h-5 stroke-[3]" /> : '2'}
              </div>
              <div className="hidden sm:block text-left">
                <span className="text-[10px] font-black uppercase tracking-wider text-gray-400 block">Step 2</span>
                <span className="text-xs font-black text-[#0B1F3A]">Customer Details</span>
              </div>
            </div>

            {/* Line 2 -> 3 */}
            <div
              className={`flex-1 h-1 mx-3 sm:mx-6 rounded-full transition-all ${
                currentStep > 2 ? 'bg-emerald-500' : 'bg-gray-200'
              }`}
            />

            {/* Step 3 Pill */}
            <div
              onClick={() => {
                if (isStep1Valid && isStep2Valid) setCurrentStep(3)
              }}
              className="flex items-center gap-3 relative z-10 cursor-pointer"
            >
              <div
                className={`w-10 h-10 rounded-2xl font-black text-sm flex items-center justify-center transition shadow-sm ${
                  currentStep === 3
                    ? 'bg-[#FFC21A] text-[#0B1F3A] ring-4 ring-[#FFC21A]/20'
                    : 'bg-gray-100 text-gray-400'
                }`}
              >
                3
              </div>
              <div className="hidden sm:block text-left">
                <span className="text-[10px] font-black uppercase tracking-wider text-gray-400 block">Step 3</span>
                <span className="text-xs font-black text-[#0B1F3A]">Review &amp; Confirm</span>
              </div>
            </div>
          </div>
        </div>

        {/* ========================================================
            CARD CONTAINER FOR THE STEPS
           ======================================================== */}
        <div className="bg-white rounded-3xl p-6 sm:p-9 shadow-sm border border-gray-100">

          {/* -----------------------------------------------------
              STEP 1: VEHICLE & SCHEDULE (Panel 1)
             ----------------------------------------------------- */}
          {currentStep === 1 && (
            <div className="space-y-6">
              {/* Header */}
              <div className="pb-6 border-b border-gray-100">
                <span className="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Step 1 of 3</span>
                <h2 className="text-2xl font-black text-[#0B1F3A]">Vehicle &amp; Schedule</h2>
                <p className="text-xs text-gray-500 mt-0.5">Select your pickup &amp; drop location and schedule</p>
              </div>

              {/* Grid: Left Vehicle Card + Right Schedule Form */}
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-2">
                {/* Left Vehicle Card (4 cols) */}
                <div className="lg:col-span-4 bg-[#F8FAFC] border border-gray-200 rounded-3xl p-5 flex flex-col items-center text-center justify-center">
                  <div className="w-full h-40 flex items-center justify-center p-2 mb-2">
                    <img
                      src={vehiclePhoto}
                      alt={currentVehicle.name}
                      className="max-h-full max-w-full object-contain"
                    />
                  </div>
                  <h3 className="text-base font-black text-[#0B1F3A]">{currentVehicle.name}</h3>
                  <p className="text-xs font-bold text-gray-400 capitalize">{isBikeVehicle ? 'Bike' : 'Car'}</p>
                  <p className="text-xs font-black text-[#FF5E00] mt-2">
                    ₹{dailyVehicleRate.toLocaleString('en-IN')} <span className="text-gray-400 font-semibold">/ day</span>
                  </p>
                </div>

                {/* Right Schedule Form (8 cols) */}
                <div className="lg:col-span-8 space-y-4">
                  {/* Row 0: Driver Option (Radio buttons at the top per user instruction) */}
                  <div className="pb-1">
                    <label className="block text-xs font-bold text-gray-700 mb-2">Driver Option</label>
                    <div className="flex items-center gap-7">
                      <label className="flex items-center gap-2.5 cursor-pointer text-xs sm:text-sm font-bold text-gray-800 select-none">
                        <input
                          type="radio"
                          name="driverOptionTop"
                          value="with_driver"
                          checked={driverOption === 'with_driver'}
                          onChange={() => setDriverOption('with_driver')}
                          className="w-4 h-4 text-blue-600 focus:ring-blue-500 cursor-pointer accent-blue-600"
                        />
                        <span>With Driver</span>
                      </label>
                      <label className="flex items-center gap-2.5 cursor-pointer text-xs sm:text-sm font-bold text-gray-800 select-none">
                        <input
                          type="radio"
                          name="driverOptionTop"
                          value="without_driver"
                          checked={driverOption === 'without_driver'}
                          onChange={() => {
                            setDriverOption('without_driver')
                            setDropCity(pickupCity)
                            setDropLocation(pickupLocation)
                          }}
                          className="w-4 h-4 text-blue-600 focus:ring-blue-500 cursor-pointer accent-blue-600"
                        />
                        <span>Without Driver</span>
                      </label>
                    </div>
                  </div>

                  {/* Row 1: Pickup City & Pickup Location */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Pickup City *</label>
                      <div className="relative">
                        <select
                          value={pickupCity}
                          onChange={(e) => {
                            const newCity = e.target.value
                            setPickupCity(newCity)
                            setPickupLocation('')
                            if (driverOption === 'without_driver') {
                              setDropCity(newCity)
                              setDropLocation('')
                            }
                            setTouched((prev) => ({ ...prev, pickupCity: true }))
                          }}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-3.5 py-3 focus:outline-none bg-white cursor-pointer appearance-none pr-8"
                        >
                          <option value="">Select city</option>
                          {availableCities.map((c) => (
                            <option key={c} value={c}>{c}</option>
                          ))}
                        </select>
                        <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                      </div>
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Pickup Location *</label>
                      <div className="relative">
                        <select
                          value={pickupLocation}
                          onChange={(e) => {
                            const newLoc = e.target.value
                            setPickupLocation(newLoc)
                            if (driverOption === 'without_driver') {
                              setDropLocation(newLoc)
                            }
                            setTouched((prev) => ({ ...prev, pickupLocation: true }))
                          }}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-3.5 py-3 focus:outline-none bg-white cursor-pointer appearance-none pr-8"
                        >
                          <option value="">Select location</option>
                          {pickupLocationOptions.map((loc) => (
                            <option key={loc} value={loc}>{loc}</option>
                          ))}
                        </select>
                        <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                      </div>
                    </div>
                  </div>

                  {/* Row 2: Drop City & Drop Location (ONLY SHOWN IF WITH DRIVER) */}
                  {isWithDriver && (
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 transition-all duration-300">
                      <div>
                        <label className="block text-xs font-bold text-gray-700 mb-1.5">Drop City *</label>
                        <div className="relative">
                          <select
                            value={dropCity}
                            onChange={(e) => {
                              const newCity = e.target.value
                              setDropCity(newCity)
                              setDropLocation('')
                              setTouched((prev) => ({ ...prev, dropCity: true }))
                            }}
                            className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-3.5 py-3 focus:outline-none bg-white cursor-pointer appearance-none pr-8"
                          >
                            <option value="">Select city</option>
                            {availableCities.map((c) => (
                              <option key={c} value={c}>{c}</option>
                            ))}
                          </select>
                          <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                      </div>

                      <div>
                        <label className="block text-xs font-bold text-gray-700 mb-1.5">Drop Location *</label>
                        <div className="relative">
                          <select
                            value={dropLocation}
                            onChange={(e) => {
                              setDropLocation(e.target.value)
                              setTouched((prev) => ({ ...prev, dropLocation: true }))
                            }}
                            className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-3.5 py-3 focus:outline-none bg-white cursor-pointer appearance-none pr-8"
                          >
                            <option value="">Select location</option>
                            {dropLocationOptions.map((loc) => (
                              <option key={loc} value={loc}>{loc}</option>
                            ))}
                          </select>
                          <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                      </div>
                    </div>
                  )}

                  {/* Row 3: Pickup Date & Pickup Time */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Pickup Date *</label>
                      <div className="flex items-center justify-between border border-gray-200 rounded-2xl px-3.5 py-2.5 bg-white relative">
                        <input
                          type="date"
                          value={pickupDate}
                          min={todayStr()}
                          onChange={(e) => {
                            setPickupDate(e.target.value)
                            if (returnDate < e.target.value) setReturnDate(e.target.value)
                          }}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent"
                        />
                        <Calendar className="w-4 h-4 text-gray-400 shrink-0 ml-2 pointer-events-none" />
                      </div>
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Pickup Time *</label>
                      <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-2.5 bg-white relative">
                        <Clock className="w-4 h-4 text-gray-400 mr-2 shrink-0 pointer-events-none" />
                        <select
                          value={pickupTime}
                          onChange={(e) => setPickupTime(e.target.value)}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] bg-transparent focus:outline-none cursor-pointer appearance-none pr-6"
                        >
                          <option value="08:00 AM">08:00 AM</option>
                          <option value="09:00 AM">09:00 AM</option>
                          <option value="10:00 AM">10:00 AM</option>
                          <option value="11:00 AM">11:00 AM</option>
                          <option value="12:00 PM">12:00 PM</option>
                          <option value="01:00 PM">01:00 PM</option>
                          <option value="02:00 PM">02:00 PM</option>
                          <option value="04:00 PM">04:00 PM</option>
                          <option value="06:00 PM">06:00 PM</option>
                          <option value="07:00 PM">07:00 PM</option>
                          <option value="08:00 PM">08:00 PM</option>
                          <option value="10:00 PM">10:00 PM</option>
                        </select>
                        <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3 pointer-events-none" />
                      </div>
                    </div>
                  </div>

                  {/* Row 4: Drop Date & Drop Time */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Drop Date *</label>
                      <div className="flex items-center justify-between border border-gray-200 rounded-2xl px-3.5 py-2.5 bg-white relative">
                        <input
                          type="date"
                          value={returnDate}
                          min={pickupDate || todayStr()}
                          onChange={(e) => setReturnDate(e.target.value)}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none bg-transparent"
                        />
                        <Calendar className="w-4 h-4 text-gray-400 shrink-0 ml-2 pointer-events-none" />
                      </div>
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Drop Time *</label>
                      <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-2.5 bg-white relative">
                        <Clock className="w-4 h-4 text-gray-400 mr-2 shrink-0 pointer-events-none" />
                        <select
                          value={returnTime}
                          onChange={(e) => setReturnTime(e.target.value)}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] bg-transparent focus:outline-none cursor-pointer appearance-none pr-6"
                        >
                          <option value="08:00 AM">08:00 AM</option>
                          <option value="09:00 AM">09:00 AM</option>
                          <option value="10:00 AM">10:00 AM</option>
                          <option value="11:00 AM">11:00 AM</option>
                          <option value="12:00 PM">12:00 PM</option>
                          <option value="01:00 PM">01:00 PM</option>
                          <option value="02:00 PM">02:00 PM</option>
                          <option value="04:00 PM">04:00 PM</option>
                          <option value="06:00 PM">06:00 PM</option>
                          <option value="07:00 PM">07:00 PM</option>
                          <option value="08:00 PM">08:00 PM</option>
                          <option value="10:00 PM">10:00 PM</option>
                        </select>
                        <ChevronDown className="w-4 h-4 text-gray-400 shrink-0 absolute right-3 pointer-events-none" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {/* Step 1 Actions */}
              <div className="flex items-center justify-between pt-8 mt-6 border-t border-gray-100">
                <button
                  type="button"
                  onClick={() => navigate(-1)}
                  className="px-6 py-3 border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-2xl transition cursor-pointer flex items-center gap-2"
                >
                  <ArrowLeft className="w-4 h-4" />
                  <span>Back</span>
                </button>

                <button
                  type="button"
                  onClick={goToNextStep}
                  className="px-8 py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs sm:text-sm rounded-2xl shadow-sm transition flex items-center gap-2 cursor-pointer"
                >
                  <span>Continue</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              </div>
            </div>
          )}

          {/* -----------------------------------------------------
              STEP 2: CUSTOMER DETAILS (Panel 2)
             ----------------------------------------------------- */}
          {currentStep === 2 && (
            <div className="space-y-6">
              {/* Header */}
              <div className="pb-6 border-b border-gray-100">
                <span className="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Step 2 of 3</span>
                <h2 className="text-2xl font-black text-[#0B1F3A]">Customer Details</h2>
                <p className="text-xs text-gray-500 mt-0.5">Please provide your details</p>
              </div>

              {/* Content: Left Form + Right Avatar Circle */}
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-2 items-center">
                {/* Left Form (8 cols) */}
                <div className="lg:col-span-8 space-y-4">
                  {/* Full Name */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1.5">Full Name *</label>
                    <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-3 bg-white">
                      <User className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                      <input
                        type="text"
                        value={customerName}
                        onChange={(e) => setCustomerName(e.target.value)}
                        placeholder="Enter a name"
                        className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none"
                      />
                    </div>
                  </div>

                  {/* Mobile Number */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1.5">Mobile Number *</label>
                    <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-3 bg-white">
                      <Phone className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                      <span className="text-xs font-bold text-gray-400 mr-2">+91</span>
                      <input
                        type="tel"
                        value={customerPhone}
                        onChange={(e) => setCustomerPhone(e.target.value.replace(/\D/g, '').slice(0, 10))}
                        placeholder="Enter phone number"
                        maxLength={10}
                        className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none"
                      />
                    </div>
                  </div>

                  {/* Email Address */}
                  <div>
                    <label className="block text-xs font-bold text-gray-700 mb-1.5">Email Address *</label>
                    <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-3 bg-white">
                      <Mail className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                      <input
                        type="email"
                        value={customerEmail}
                        onChange={(e) => setCustomerEmail(e.target.value)}
                        placeholder="Enter email address"
                        className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none"
                      />
                    </div>
                  </div>

                  {/* Blue Info Notice Box */}
                  <div className="p-3.5 bg-sky-50 border border-sky-100 rounded-2xl flex items-center gap-2.5 text-xs text-sky-800">
                    <Info className="w-4 h-4 text-sky-600 shrink-0" />
                    <span>For Self-Drive (Without Driver), please provide Aadhaar Card and Driving Licence details.</span>
                  </div>

                  {/* Aadhaar & Driving Licence Row */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-bold text-gray-700 mb-1.5">Aadhaar Card Number</label>
                      <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-3 bg-white">
                        <CreditCard className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                        <input
                          type="text"
                          value={displayedAadhar}
                          onChange={handleAadharChange}
                          onFocus={() => setIsAadharFocused(true)}
                          onBlur={() => setIsAadharFocused(false)}
                          placeholder="XXXX XXXX XXXX"
                          maxLength={14}
                          className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none font-mono"
                        />
                      </div>
                    </div>

                    {/* CRITICAL: Driving Licence is shown ONLY for Without Driver */}
                    {driverOption === 'without_driver' && (
                      <div>
                        <label className="block text-xs font-bold text-gray-700 mb-1.5">Driving Licence Number *</label>
                        <div className="flex items-center border border-gray-200 rounded-2xl px-3.5 py-3 bg-white">
                          <FileText className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                          <input
                            type="text"
                            value={displayedDl}
                            onChange={handleDlChange}
                            onFocus={() => setIsDlFocused(true)}
                            onBlur={() => setIsDlFocused(false)}
                            placeholder="XXXX XX XXXX"
                            maxLength={12}
                            className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] focus:outline-none font-mono uppercase"
                          />
                        </div>
                      </div>
                    )}
                  </div>
                </div>

                {/* Right Avatar Illustration (4 cols) */}
                <div className="lg:col-span-4 flex justify-center py-4">
                  <div className="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full bg-[#EBF4FF] flex items-center justify-center shadow-inner">
                    <User className="w-20 h-20 text-[#60A5FA]" />
                    <div className="absolute bottom-2 right-2 w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-md">
                      <Check className="w-5 h-5 stroke-[3]" />
                    </div>
                  </div>
                </div>
              </div>

              {/* Step 2 Actions */}
              <div className="flex items-center justify-between pt-8 mt-6 border-t border-gray-100">
                <button
                  type="button"
                  onClick={goToPreviousStep}
                  className="px-6 py-3 border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-2xl transition cursor-pointer flex items-center gap-2"
                >
                  <ArrowLeft className="w-4 h-4" />
                  <span>Back</span>
                </button>

                <button
                  type="button"
                  onClick={goToNextStep}
                  className="px-8 py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs sm:text-sm rounded-2xl shadow-sm transition flex items-center gap-2 cursor-pointer"
                >
                  <span>Continue</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              </div>
            </div>
          )}

          {/* -----------------------------------------------------
              STEP 3: REVIEW & CONFIRM BOOKING (Panel 3)
             ----------------------------------------------------- */}
          {currentStep === 3 && (
            <div className="space-y-6">
              {/* Header */}
              <div className="pb-6 border-b border-gray-100">
                <span className="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Step 3 of 3</span>
                <h2 className="text-2xl font-black text-[#0B1F3A]">Review &amp; Confirm Booking</h2>
                <p className="text-xs text-gray-500 mt-0.5">Review your booking details before submitting</p>
              </div>

              <div className="space-y-6 pt-2">
                {/* Top Row: Ride Details & Customer Info (2 cards side by side) */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                  {/* Ride Details Card */}
                  <div className="bg-[#FAFBFD] border border-gray-200 rounded-3xl p-5 space-y-3">
                    <h3 className="text-xs font-black uppercase tracking-wider text-[#0B1F3A] flex items-center gap-1.5">
                      <Car className="w-4 h-4 text-[#FF5E00]" />
                      <span>Ride Details</span>
                    </h3>

                    <div className="flex items-center gap-3 pt-1">
                      <img
                        src={vehiclePhoto}
                        alt={currentVehicle.name}
                        className="w-16 h-12 object-contain bg-white rounded-xl p-1 border border-gray-200"
                      />
                      <div>
                        <h4 className="text-sm font-black text-[#0B1F3A]">{currentVehicle.name}</h4>
                        <p className="text-[11px] font-semibold text-gray-400 capitalize">{isBikeVehicle ? 'Bike' : 'Car'}</p>
                      </div>
                    </div>

                    <div className="space-y-1.5 text-xs text-gray-600 pt-2 border-t border-gray-100">
                      <div className="flex items-start gap-2">
                        <span className="text-gray-400 font-semibold w-24 shrink-0">Pickup:</span>
                        <span className="font-bold text-[#0B1F3A]">{pickupCity} - {pickupLocation}</span>
                      </div>
                      <div className="flex items-start gap-2">
                        <span className="text-gray-400 font-semibold w-24 shrink-0">Drop:</span>
                        <span className="font-bold text-[#0B1F3A]">{dropCity} - {dropLocation}</span>
                      </div>
                      <div className="flex items-start gap-2">
                        <span className="text-gray-400 font-semibold w-24 shrink-0">Pickup Time:</span>
                        <span className="font-bold text-[#0B1F3A]">{pickupDate}, {pickupTime}</span>
                      </div>
                      <div className="flex items-start gap-2">
                        <span className="text-gray-400 font-semibold w-24 shrink-0">Drop Time:</span>
                        <span className="font-bold text-[#0B1F3A]">{returnDate}, {returnTime}</span>
                      </div>
                      <div className="flex items-start gap-2">
                        <span className="text-gray-400 font-semibold w-24 shrink-0">Driver:</span>
                        <span className="font-bold text-[#0B1F3A]">{driverOption === 'with_driver' ? 'With Driver' : 'Without Driver'}</span>
                      </div>
                    </div>
                  </div>

                  {/* Customer Info Card */}
                  <div className="bg-[#FAFBFD] border border-gray-200 rounded-3xl p-5 space-y-3">
                    <h3 className="text-xs font-black uppercase tracking-wider text-[#0B1F3A] flex items-center gap-1.5">
                      <User className="w-4 h-4 text-[#FF5E00]" />
                      <span>Customer Info</span>
                    </h3>

                    <div className="space-y-3 text-xs text-gray-600 pt-2">
                      <div className="flex items-center gap-2.5">
                        <User className="w-4 h-4 text-gray-400 shrink-0" />
                        <span className="font-bold text-[#0B1F3A] text-sm">{customerName}</span>
                      </div>
                      <div className="flex items-center gap-2.5">
                        <Phone className="w-4 h-4 text-gray-400 shrink-0" />
                        <span className="font-semibold text-gray-700">+91 {customerPhone}</span>
                      </div>
                      <div className="flex items-center gap-2.5">
                        <Mail className="w-4 h-4 text-gray-400 shrink-0" />
                        <span className="font-semibold text-gray-700">{customerEmail}</span>
                      </div>
                      <div className="flex items-center gap-2.5">
                        <CreditCard className="w-4 h-4 text-gray-400 shrink-0" />
                        <span className="font-semibold text-gray-700">Aadhaar: {realAadhar || '1234 5678 9012'}</span>
                      </div>
                      {driverOption === 'without_driver' && realDl && (
                        <div className="flex items-center gap-2.5">
                          <FileText className="w-4 h-4 text-gray-400 shrink-0" />
                          <span className="font-semibold text-gray-700">DL: {realDl}</span>
                        </div>
                      )}
                    </div>
                  </div>
                </div>

                {/* Bottom Row: Price Breakdown & Select Payment Method (2 cards side by side) */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                  {/* Price Breakdown Card */}
                  <div className="bg-[#FAFBFD] border border-gray-200 rounded-3xl p-5 space-y-3">
                    <h3 className="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">
                      Price Breakdown
                    </h3>

                    <div className="space-y-2 text-xs text-gray-600 pt-2">
                      <div className="flex items-center justify-between">
                        <span>Vehicle Rent ({rentalDays} Day{rentalDays > 1 ? 's' : ''})</span>
                        <span className="font-bold text-[#0B1F3A]">₹{vehicleRentalTotal.toLocaleString('en-IN')}</span>
                      </div>
                      {isWithDriver && (
                        <div className="flex items-center justify-between">
                          <span>Driver Allowance</span>
                          <span className="font-bold text-[#0B1F3A]">₹{driverChargesTotal.toLocaleString('en-IN')}</span>
                        </div>
                      )}
                      <div className="flex items-center justify-between">
                        <span>GST (5%)</span>
                        <span className="font-bold text-[#0B1F3A]">₹{gstAmount.toLocaleString('en-IN')}</span>
                      </div>
                      <div className="border-t border-gray-200 pt-3 flex items-baseline justify-between">
                        <span className="font-black text-[#0B1F3A] text-sm">Total Amount</span>
                        <span className="text-2xl font-black text-[#FF5E00]">
                          ₹{totalPayableAmount.toLocaleString('en-IN')}
                        </span>
                      </div>
                    </div>
                  </div>

                  {/* Select Payment Method Card */}
                  <div className="bg-[#FAFBFD] border border-gray-200 rounded-3xl p-5 space-y-3">
                    <h3 className="text-xs font-black uppercase tracking-wider text-[#0B1F3A]">
                      Select Payment Method
                    </h3>

                    <div className="space-y-2.5 pt-2">
                      <label
                        onClick={() => setPaymentMethod('upi')}
                        className={`flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition ${
                          paymentMethod === 'upi' ? 'border-[#FFC21A] bg-amber-50/50 shadow-xs' : 'border-gray-200 bg-white hover:border-gray-300'
                        }`}
                      >
                        <div className="flex items-center gap-2.5">
                          <input
                            type="radio"
                            name="paymentMethod"
                            value="upi"
                            checked={paymentMethod === 'upi'}
                            onChange={() => setPaymentMethod('upi')}
                            className="w-4 h-4 text-[#FFC21A] focus:ring-[#FFC21A]"
                          />
                          <span className="text-xs font-extrabold text-[#0B1F3A]">UPI</span>
                        </div>
                        <span className="text-[10px] font-bold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full">Instant</span>
                      </label>

                      <label
                        onClick={() => setPaymentMethod('netbanking')}
                        className={`flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition ${
                          paymentMethod === 'netbanking' ? 'border-[#FFC21A] bg-amber-50/50 shadow-xs' : 'border-gray-200 bg-white hover:border-gray-300'
                        }`}
                      >
                        <div className="flex items-center gap-2.5">
                          <input
                            type="radio"
                            name="paymentMethod"
                            value="netbanking"
                            checked={paymentMethod === 'netbanking'}
                            onChange={() => setPaymentMethod('netbanking')}
                            className="w-4 h-4 text-[#FFC21A] focus:ring-[#FFC21A]"
                          />
                          <span className="text-xs font-extrabold text-[#0B1F3A]">Net Banking</span>
                        </div>
                      </label>

                      <label
                        onClick={() => setPaymentMethod('cod')}
                        className={`flex items-center justify-between p-3 rounded-2xl border cursor-pointer transition ${
                          paymentMethod === 'cod' ? 'border-[#FFC21A] bg-amber-50/50 shadow-xs' : 'border-gray-200 bg-white hover:border-gray-300'
                        }`}
                      >
                        <div className="flex items-center gap-2.5">
                          <input
                            type="radio"
                            name="paymentMethod"
                            value="cod"
                            checked={paymentMethod === 'cod'}
                            onChange={() => setPaymentMethod('cod')}
                            className="w-4 h-4 text-[#FFC21A] focus:ring-[#FFC21A]"
                          />
                          <span className="text-xs font-extrabold text-[#0B1F3A]">COD (Pay on Pickup)</span>
                        </div>
                      </label>
                    </div>
                  </div>
                </div>

                {/* Full Width Submit Button */}
                <div className="pt-4 flex flex-col sm:flex-row items-center gap-4">
                  <button
                    type="button"
                    onClick={goToPreviousStep}
                    className="w-full sm:w-auto px-6 py-3.5 border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-2xl transition cursor-pointer flex items-center justify-center gap-2"
                  >
                    <ArrowLeft className="w-4 h-4" />
                    <span>Back</span>
                  </button>

                  <button
                    type="button"
                    onClick={handlePayAndConfirm}
                    disabled={isProcessingPayment}
                    className="flex-1 w-full py-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-sm rounded-2xl shadow-md transition active:scale-[0.99] cursor-pointer flex items-center justify-center gap-2"
                  >
                    {isProcessingPayment ? (
                      <div className="flex items-center gap-2">
                        <div className="w-4 h-4 border-2 border-[#0B1F3A] border-t-transparent rounded-full animate-spin" />
                        <span>Submitting Booking Request...</span>
                      </div>
                    ) : (
                      <span>Submit Booking Request</span>
                    )}
                  </button>
                </div>
              </div>
            </div>
          )}

        </div>

      </div>
    </div>
  )
}
