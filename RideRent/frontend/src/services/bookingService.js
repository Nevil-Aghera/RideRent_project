import { useState, useEffect, useCallback } from 'react'
import api from '../api'
import { sendCustomerNotification } from './notificationService'

const STORAGE_KEY = 'riderent_shared_bookings'
const NOTIFICATIONS_KEY = 'riderent_notifications'
const DELETED_KEY = 'riderent_deleted_booking_ids'
const INITIALIZED_KEY = 'riderent_bookings_initialized'

// Active booked vehicles tracker for 0ms immediate UI responsiveness
export function getActiveBookedVehicleIds() {
  const bookings = getLocalBookings()
  const idSet = new Set()
  const nameSet = new Set()
  bookings.forEach((b) => {
    const s = String(b.status || 'pending').toLowerCase()
    // Vehicles with pending, confirmed, in_progress, or ongoing status are currently reserved/not available
    if (['pending', 'confirmed', 'in_progress', 'ongoing'].includes(s)) {
      if (b.vehicle_id !== undefined && b.vehicle_id !== null) {
        idSet.add(String(b.vehicle_id))
      }
      if (b.vehicle?.id !== undefined && b.vehicle?.id !== null) {
        idSet.add(String(b.vehicle.id))
      }
      if (b.vehicle_name) {
        nameSet.add(String(b.vehicle_name).toLowerCase().trim())
      }
      if (b.vehicle?.name) {
        nameSet.add(String(b.vehicle.name).toLowerCase().trim())
      }
    }
  })
  return { idSet, nameSet }
}

export function useActiveBookedVehicles() {
  const [activeBooked, setActiveBooked] = useState(() => getActiveBookedVehicleIds())

  useEffect(() => {
    const sync = () => {
      setActiveBooked(getActiveBookedVehicleIds())
    }

    window.addEventListener('riderent-booking-updated', sync)
    window.addEventListener('storage', sync)
    window.addEventListener('focus', sync)

    return () => {
      window.removeEventListener('riderent-booking-updated', sync)
      window.removeEventListener('storage', sync)
      window.removeEventListener('focus', sync)
    }
  }, [])

  const isVehicleBooked = useCallback((v) => {
    if (!v) return false
    const id = String(v.id || '')
    const name = String(v.name || '').toLowerCase().trim()
    const isBookedInState =
      v.status === 'inactive' ||
      v.available === false ||
      v.is_available === false ||
      Boolean(v.is_booked) ||
      Boolean(v.booked)

    if (isBookedInState) return true
    if (id && activeBooked.idSet.has(id)) return true
    if (name && activeBooked.nameSet.has(name)) return true

    return false
  }, [activeBooked])

  return { activeBooked, isVehicleBooked }
}

// Deleted bookings persistent tracker
export function getDeletedBookingIds() {
  try {
    const raw = localStorage.getItem(DELETED_KEY)
    const arr = raw ? JSON.parse(raw) : []
    return new Set(Array.isArray(arr) ? arr.map(String) : [])
  } catch {
    return new Set()
  }
}

export function markBookingAsDeleted(id, bookingNumber = null, bookingNo = null) {
  try {
    const deletedSet = getDeletedBookingIds()
    if (id !== undefined && id !== null) {
      deletedSet.add(String(id))
      const clean = String(id).replace(/\D/g, '')
      if (clean) {
        deletedSet.add(clean)
        deletedSet.add(`Ride ${clean}`)
        deletedSet.add(`#BK${clean.padStart(3, '0')}`)
      }
    }
    if (bookingNumber) {
      deletedSet.add(String(bookingNumber))
      const clean = String(bookingNumber).replace(/\D/g, '')
      if (clean) {
        deletedSet.add(clean)
        deletedSet.add(`Ride ${clean}`)
      }
    }
    if (bookingNo) {
      deletedSet.add(String(bookingNo))
      deletedSet.add(`Ride ${bookingNo}`)
    }
    localStorage.setItem(DELETED_KEY, JSON.stringify(Array.from(deletedSet)))
  } catch (err) {
    console.error('Failed to mark booking as deleted:', err)
  }
}

export function isBookingDeleted(b) {
  if (!b) return false
  const deletedSet = getDeletedBookingIds()
  const bId = String(b.id || '')
  const bCleanId = bId.replace(/\D/g, '')
  const bNo = String(b.booking_no || '')
  const bNum = String(b.booking_number || '')
  const bNumClean = bNum.replace(/\D/g, '')

  return (
    deletedSet.has(bId) ||
    (bCleanId && deletedSet.has(bCleanId)) ||
    (bNo && deletedSet.has(bNo)) ||
    (bNum && deletedSet.has(bNum)) ||
    (bNumClean && deletedSet.has(bNumClean)) ||
    deletedSet.has(`Ride ${bCleanId}`) ||
    deletedSet.has(`Ride ${bNumClean}`)
  )
}

// Initial seed bookings matching user reference screenshot
export const SEED_BOOKINGS = [
  {
    id: 1,
    booking_no: 1,
    booking_number: 'Ride 1',
    customer_name: 'Rahul Sharma',
    customer_phone: '9825123456',
    customer_email: 'customer@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ03-2018-0098765',
    vehicle_id: 1,
    vehicle_name: 'Toyota Corolla',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/toyota-corolla/1-front.jpg',
    pickup_city: 'Ahmedabad',
    pickup_location: 'SG Highway',
    drop_city: 'Surat',
    drop_location: 'Surat Central Bay',
    pickup_date: '2025-10-20',
    pickup_time: '10:00 AM',
    return_date: '2025-10-21',
    return_time: '10:00 AM',
    rental_days: 1,
    driver_option: 'with_driver',
    driver_package: 'Food + Stay Included',
    driver_charges: 800,
    daily_rate: 1800,
    total_amount: 2600,
    status: 'pending',
    payment_status: 'PAID',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    handover_done: false,
    return_done: false,
    rejection_reason: '',
    created_at: new Date('2025-10-18T10:00:00').toISOString(),
  },
  {
    id: 2,
    booking_no: 2,
    booking_number: 'Ride 2',
    customer_name: 'Amit Patel',
    customer_phone: '9712987654',
    customer_email: 'customer@gmail.com',
    aadhar_number: '4321-8765-2345',
    driving_licence_number: 'GJ01-2019-0054321',
    vehicle_id: 7,
    vehicle_name: 'Bajaj Pulsar NS200',
    vehicle_type: 'bike',
    vehicle_image: '/images/vehicles/bajaj-pulsar-ns200/1-side.jpg',
    pickup_city: 'Ahmedabad',
    pickup_location: 'Airport Terminal Bay',
    drop_city: 'Vadodara',
    drop_location: 'Alkapuri Main Hub',
    pickup_date: '2025-10-18',
    pickup_time: '09:00 AM',
    return_date: '2025-10-19',
    return_time: '09:00 AM',
    rental_days: 1,
    driver_option: 'without_driver',
    driver_package: 'Self-Drive',
    driver_charges: 0,
    daily_rate: 1800,
    total_amount: 1800,
    status: 'confirmed',
    payment_status: 'paid',
    assigned_agent_id: 1,
    assigned_agent_name: 'Rajkot Central Agent (agent01)',
    handover_done: true,
    return_done: false,
    rejection_reason: '',
    created_at: new Date('2025-10-16T14:30:00').toISOString(),
  },
  {
    id: 3,
    booking_no: 3,
    booking_number: 'Ride 3',
    customer_name: 'Priya Mehta',
    customer_phone: '9909112233',
    customer_email: 'customer@gmail.com',
    aadhar_number: '7890-1234-5678',
    driving_licence_number: 'GJ05-2020-0012345',
    vehicle_id: 2,
    vehicle_name: 'Hyundai Creta',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/hyundai-creta/1-front.jpg',
    pickup_city: 'Rajkot',
    pickup_location: 'Kalawad Road Hub',
    drop_city: 'Ahmedabad',
    drop_location: 'SG Highway',
    pickup_date: '2025-10-15',
    pickup_time: '08:00 AM',
    return_date: '2025-10-16',
    return_time: '08:00 AM',
    rental_days: 1,
    driver_option: 'with_driver',
    driver_package: 'Food + Stay Included',
    driver_charges: 800,
    daily_rate: 2400,
    total_amount: 3200,
    status: 'cancelled',
    payment_status: 'refunded',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    handover_done: false,
    return_done: false,
    rejection_reason: 'Customer requested cancellation',
    created_at: new Date('2025-10-14T09:15:00').toISOString(),
  },
  {
    id: 4,
    booking_no: 4,
    booking_number: 'Ride 4',
    customer_name: 'Nevil Aghera',
    customer_phone: '9839324811',
    customer_email: 'customer@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 14,
    vehicle_name: 'Maruti Ertiga',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/maruti-ertiga/1-front.jpg',
    pickup_city: 'Ahmedabad',
    pickup_location: 'SG Highway',
    drop_city: 'Surat',
    drop_location: 'Surat Central Bay',
    pickup_date: '2026-11-18',
    pickup_time: '10:00 AM',
    return_date: '2026-11-19',
    return_time: '10:00 AM',
    rental_days: 1,
    driver_option: 'without_driver',
    daily_rate: 24200,
    total_amount: 24200,
    status: 'confirmed',
    payment_status: 'paid',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-18T09:00:00').toISOString(),
  },
  {
    id: 5,
    booking_no: 5,
    booking_number: 'Ride 5',
    customer_name: 'Nevil Aghera',
    customer_phone: '9839324811',
    customer_email: 'customer@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 14,
    vehicle_name: 'Maruti Ertiga',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/maruti-ertiga/1-front.jpg',
    pickup_city: 'Ahmedabad',
    pickup_location: 'SG Highway',
    drop_city: 'Surat',
    drop_location: 'Surat Central Bay',
    pickup_date: '2026-11-18',
    pickup_time: '10:00 AM',
    return_date: '2026-11-19',
    return_time: '10:00 AM',
    rental_days: 1,
    driver_option: 'without_driver',
    daily_rate: 24200,
    total_amount: 24200,
    status: 'confirmed',
    payment_status: 'paid',
    payment_method: 'UPI',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-18T09:15:00').toISOString(),
  },
  {
    id: 6,
    booking_no: 6,
    booking_number: 'Ride 6',
    customer_name: 'Amit Rana',
    customer_phone: '919909033445',
    customer_email: 'amit.rana@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 13,
    vehicle_name: 'Kia Seltos',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/kia-seltos/1-front.jpg',
    pickup_city: 'Rajkot',
    pickup_location: 'Kalawad Road Hub (Near Crystal Mall)',
    drop_city: 'Gandhinagar',
    drop_location: 'Gift City Bay',
    pickup_date: '2026-11-18',
    pickup_time: '10:00 AM',
    return_date: '2026-11-19',
    return_time: '10:00 AM',
    rental_days: 1,
    driver_option: 'without_driver',
    daily_rate: 2680,
    total_amount: 2680,
    status: 'pending',
    payment_status: 'PAID',
    payment_method: 'UPI',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-18T09:30:00').toISOString(),
  },
  {
    id: 7,
    booking_no: 7,
    booking_number: 'Ride 7',
    customer_name: 'Kiran Mehta',
    customer_phone: '919876543210',
    customer_email: 'kiran.mehta@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 197,
    vehicle_name: 'Electric Activa – Standard',
    vehicle_type: 'bike',
    vehicle_image: '/images/vehicles/electric-activa-standard/1-main.jpg',
    pickup_city: 'Noida',
    pickup_location: 'Sector 18 Market Bay',
    drop_city: 'Noida',
    drop_location: 'Sector 18 Market Bay',
    pickup_date: '2026-11-18',
    pickup_time: '10:00 AM',
    return_date: '2026-11-19',
    return_time: '10:00 AM',
    rental_days: 1,
    driver_option: 'without_driver',
    daily_rate: 1037,
    total_amount: 1037,
    status: 'confirmed',
    payment_status: 'paid',
    payment_method: 'UPI',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-18T09:45:00').toISOString(),
  },
  {
    id: 8,
    booking_no: 8,
    booking_number: 'Ride 8',
    customer_name: 'Dhruv Shah',
    customer_phone: '919824077889',
    customer_email: 'dhruv.shah@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 2,
    vehicle_name: 'Mahindra Scorpio N',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/mahindra-scorpio-n/1-front.jpg',
    pickup_city: 'Delhi',
    pickup_location: 'Connaught Place Hub',
    drop_city: 'Ahmedabad',
    drop_location: 'SG Highway Hub',
    pickup_date: '2026-11-19',
    pickup_time: '10:00 AM',
    return_date: '2026-11-26',
    return_time: '10:00 AM',
    rental_days: 7,
    driver_option: 'without_driver',
    daily_rate: 18743,
    total_amount: 18743,
    status: 'cancelled',
    payment_status: 'failed',
    payment_method: 'Card',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-18T10:00:00').toISOString(),
  },
  {
    id: 9,
    booking_no: 9,
    booking_number: 'Ride 9',
    customer_name: 'Nevil Aghera',
    customer_phone: '9839324811',
    customer_email: 'customer@gmail.com',
    aadhar_number: '5421-9876-1234',
    driving_licence_number: 'GJ01-20220012345',
    vehicle_id: 151,
    vehicle_name: 'Toyota Innova Crysta',
    vehicle_type: 'car',
    vehicle_image: '/images/vehicles/toyota-innova-crysta/1-front.jpg',
    pickup_city: 'Rajkot',
    pickup_location: 'Kalawad Road Hub',
    drop_city: 'Ahmedabad',
    drop_location: 'SG Highway Hub',
    pickup_date: '2026-11-20',
    pickup_time: '10:00 AM',
    return_date: '2026-11-22',
    return_time: '10:00 AM',
    rental_days: 2,
    driver_option: 'without_driver',
    daily_rate: 1700,
    total_amount: 4570,
    status: 'pending',
    payment_status: 'PAID',
    payment_method: 'UPI (QR)',
    transaction_id: 'pay_secure_mwn51cnmkdz3',
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    created_at: new Date('2026-11-19T11:25:00').toISOString(),
  },
]

// Available Sub Agents for assignment
export const INITIAL_AGENTS = [
  {
    id: 1,
    name: 'Rajesh Solanki',
    username: 'agent01',
    agency_name: 'Rajkot Hub Agency',
    city: 'Rajkot',
    email: 'agent01@riderent.com',
    phone: '9825001122',
    address: 'Kalawad Road, Near Crystal Mall, Rajkot',
    status: 'active',
  },
  {
    id: 2,
    name: 'Jayesh Varma',
    username: 'agent02',
    agency_name: 'Ahmedabad SG Highway Hub',
    city: 'Ahmedabad',
    email: 'agent02@riderent.com',
    phone: '9825003344',
    address: 'SG Highway, Bodakdev, Ahmedabad',
    status: 'active',
  },
  {
    id: 3,
    name: 'Sanjay Dave',
    username: 'agent03',
    agency_name: 'Vadodara Alkapuri Branch',
    city: 'Vadodara',
    email: 'agent03@riderent.com',
    phone: '9825005566',
    address: 'Alkapuri Main Hub, Vadodara',
    status: 'active',
  },
]

// Load stored bookings (returns [] when none exist — no fake seed bookings)
export function getLocalBookings() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    if (raw) {
      const parsed = JSON.parse(raw)
      if (Array.isArray(parsed) && parsed.length > 0) {
        return parsed
      }
    }
    localStorage.setItem(INITIALIZED_KEY, 'true')
    return []
  } catch {
    return []
  }
}

export function saveLocalBookings(bookings) {
  try {
    if (Array.isArray(bookings)) {
      const deletedSet = getDeletedBookingIds()
      let modified = false
      bookings.forEach((b) => {
        const idStr = String(b.id || '')
        const numStr = String(b.booking_no || b.booking_number || '').replace(/\D/g, '')
        if (idStr && deletedSet.has(idStr)) { deletedSet.delete(idStr); modified = true }
        if (numStr && deletedSet.has(numStr)) { deletedSet.delete(numStr); modified = true }
        if (numStr && deletedSet.has(`Ride ${numStr}`)) { deletedSet.delete(`Ride ${numStr}`); modified = true }
      })
      if (modified) {
        localStorage.setItem(DELETED_KEY, JSON.stringify(Array.from(deletedSet)))
      }
    }
    localStorage.setItem(STORAGE_KEY, JSON.stringify(bookings))
    if (typeof window !== 'undefined') {
      try {
        window.dispatchEvent(new Event('riderent-booking-updated'))
        window.dispatchEvent(new Event('storage'))
      } catch {}
    }
  } catch (err) {
    console.error('Failed to save local bookings:', err)
  }
}

// Notifications management
export function getNotifications() {
  try {
    const raw = localStorage.getItem(NOTIFICATIONS_KEY)
    return raw ? JSON.parse(raw) : []
  } catch {
    return []
  }
}

export function addNotification(notification) {
  try {
    const current = getNotifications()
    const newNotif = {
      id: 'NOTIF_' + Date.now(),
      created_at: new Date().toISOString(),
      read: false,
      ...notification,
    }
    const updated = [newNotif, ...current].slice(0, 30)
    localStorage.setItem(NOTIFICATIONS_KEY, JSON.stringify(updated))
    return newNotif
  } catch (err) {
    console.error('Failed to add notification:', err)
  }
}

// Sub-Agents storage
export function getLocalAgents() {
  try {
    const raw = localStorage.getItem('riderent_agents_list')
    if (!raw) {
      localStorage.setItem('riderent_agents_list', JSON.stringify(INITIAL_AGENTS))
      return INITIAL_AGENTS
    }
    return JSON.parse(raw)
  } catch {
    return INITIAL_AGENTS
  }
}

export function saveLocalAgents(agents) {
  try {
    localStorage.setItem('riderent_agents_list', JSON.stringify(agents))
  } catch (err) {
    console.error('Failed to save agents:', err)
  }
}

// SMS notification dispatcher stub (ready for Laravel SMS gateway)
export async function sendBookingSmsNotification(booking, eventType) {
  console.log(`[SMS Gateway Ready] Sending ${eventType} SMS for Booking ${booking.booking_number} to ${booking.customer_phone}`)
  try {
    // Attempt backend Laravel API SMS endpoint if implemented
    await api.post('/bookings/send-sms', {
      booking_id: booking.id,
      phone: booking.customer_phone,
      event: eventType,
      message: `RideRent: Your booking ${booking.booking_number} is now ${booking.status?.toUpperCase()}. Thank you for choosing RideRent.`,
    })
  } catch {
    // SMS gateway endpoint not yet mounted in backend - silent fallback
  }
}

// Core Booking Actions
export async function createBooking(bookingData) {
  const localList = getLocalBookings()
  const maxNum = localList.reduce((max, b) => {
    const n = parseInt(String(b.booking_no || b.booking_number || b.id).replace(/\D/g, ''), 10) || 0
    return Math.max(max, n)
  }, 0)
  const nextNum = maxNum + 1
  const bookingNumber = `Ride ${nextNum}`

  const newBooking = {
    id: nextNum,
    booking_no: nextNum,
    booking_number: bookingNumber,
    status: 'pending', // Initial status = PENDING (Single source of truth)
    assigned_agent_id: null,
    assigned_agent_name: 'Unassigned',
    handover_done: false,
    return_done: false,
    rejection_reason: '',
    created_at: new Date().toISOString(),
    ...bookingData,
  }

  // 1. Try Laravel API POST /bookings
  try {
    const apiPayload = {
      vehicle_id: newBooking.vehicle_id,
      customer_name: newBooking.customer_name,
      customer_phone: newBooking.customer_phone,
      customer_email: newBooking.customer_email,
      aadhar_number: newBooking.aadhar_number,
      driving_licence_number: newBooking.driving_licence_number,
      license_number: newBooking.driving_licence_number,
      driving_licence_no: newBooking.driving_licence_number,
      pickup_city: newBooking.pickup_city,
      pickup_location: newBooking.pickup_location,
      drop_city: newBooking.drop_city || newBooking.pickup_city,
      drop_location: newBooking.drop_location,
      trip_type: newBooking.trip_type || 'round_trip',
      return_pickup_city: newBooking.trip_type === 'round_trip' ? (newBooking.drop_city || newBooking.pickup_city) : null,
      return_drop_city: newBooking.trip_type === 'round_trip' ? newBooking.pickup_city : null,
      route: newBooking.route || (newBooking.trip_type === 'round_trip' ? `${newBooking.pickup_city} to ${newBooking.drop_city} to ${newBooking.pickup_city}` : `${newBooking.pickup_city} to ${newBooking.drop_city}`),
      pickup_datetime: `${newBooking.pickup_date} ${newBooking.pickup_time || '10:00:00'}`,
      dropoff_datetime: `${newBooking.return_date} ${newBooking.return_time || '10:00:00'}`,
      pickup_date: newBooking.pickup_date,
      pickup_time: newBooking.pickup_time || '10:00 AM',
      return_date: newBooking.return_date,
      return_time: newBooking.return_time || '07:00 PM',
      booking_type: newBooking.driver_option === 'with_driver' ? 'with_driver' : 'self_drive',
      with_driver: newBooking.driver_option === 'with_driver',
      driver_charges: newBooking.driver_charges,
      total_price: newBooking.total_amount,
      total_hours: (newBooking.rental_days || 1) * 24,
      status: 'pending',
      payment_status: (newBooking.payment_status || 'pending').toLowerCase(),
      payment_method: newBooking.payment_method || 'COD',
      transaction_id: newBooking.payment_id || newBooking.transaction_id || `TXN_${Date.now()}`,
      base_rent: newBooking.daily_rate * (newBooking.rental_days || 1),
      security_deposit: newBooking.refundable_deposit || 0,
      gst_amount: newBooking.gst_amount || 0,
    }
    const res = await api.post('/bookings', apiPayload)
    if (res.data?.data) {
      const dbData = res.data.data
      newBooking.backend_id = dbData.id
      newBooking.id = dbData.id
      newBooking.booking_no = dbData.booking_no || dbData.id
      newBooking.booking_number = dbData.booking_number || `Ride ${newBooking.booking_no}`
      newBooking.status = dbData.status || 'pending'
    }
  } catch (err) {
    console.error('Backend booking API error:', err)
    if (err.response?.data?.message) {
      throw new Error(err.response.data.message)
    }
    if (err.response?.data?.errors) {
      const firstError = Object.values(err.response.data.errors)[0]
      if (Array.isArray(firstError) && firstError[0]) {
        throw new Error(firstError[0])
      }
    }
    if (err.response) {
      throw new Error('Failed to create booking on server.')
    }
    console.warn('Backend server unreachable, saved to local state fallback')
  }

  // Ensure this newly created booking is never filtered out by an old delete flag
  try {
    const deletedSet = getDeletedBookingIds()
    deletedSet.delete(String(newBooking.id))
    deletedSet.delete(String(newBooking.booking_no))
    deletedSet.delete(String(newBooking.booking_number))
    if (newBooking.backend_id) {
      deletedSet.delete(String(newBooking.backend_id))
      deletedSet.delete(`Ride ${newBooking.backend_id}`)
    }
    localStorage.setItem(DELETED_KEY, JSON.stringify(Array.from(deletedSet)))
  } catch {}

  // 2. Save locally in ascending order (1, 2, 3...)
  const updated = [...localList.filter((b) => b.id !== newBooking.id), newBooking].sort((a, b) => {
    const numA = parseInt(String(a.booking_number || a.id).replace(/\D/g, ''), 10) || 0
    const numB = parseInt(String(b.booking_number || b.id).replace(/\D/g, ''), 10) || 0
    return numA - numB
  })
  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  // Dispatch live sync event for immediate UI refresh across tabs
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  // 3. Trigger Notification (Internal Feed + Email + SMS/WhatsApp)
  addNotification({
    type: 'new_booking',
    title: 'New Booking Created',
    message: `Booking ${bookingNumber} for ${newBooking.vehicle_name} is PENDING approval.`,
    booking_id: newBooking.id,
  })

  // 4. SMS & Multi-channel integration dispatch
  sendBookingSmsNotification(newBooking, 'PENDING')
  sendCustomerNotification(newBooking, 'received')

  return newBooking
}

// Super Admin: Accept Booking
export async function acceptBooking(bookingId) {
  const localList = getLocalBookings()
  let targetBooking = null

  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = {
        ...b,
        status: 'confirmed',
        payment_status: 'paid',
        invoice_available: true,
      }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}
  if (typeof window !== 'undefined') {
    window.dispatchEvent(new CustomEvent('riderent-booking-updated', { detail: { id: bookingId, status: 'confirmed' } }))
  }

  // Sync with Laravel API
  try {
    await api.patch(`/admin/bookings/${bookingId}/status`, {
      status: 'confirmed',
      reason: 'Accepted and Confirmed by Super Admin',
    })
  } catch (err) {
    console.warn('Backend sync failed:', err)
  }

  if (targetBooking) {
    addNotification({
      type: 'booking_accepted',
      title: 'Booking Confirmed!',
      message: `Booking ${targetBooking.booking_number} has been ACCEPTED by Admin. Ready for handover.`,
      booking_id: targetBooking.id,
    })
    sendBookingSmsNotification(targetBooking, 'CONFIRMED')
    sendCustomerNotification(targetBooking, 'confirmed')
  }

  return targetBooking
}

// Super Admin: Reject Booking
export async function rejectBooking(bookingId, reason = 'Vehicle unavailable for requested slot') {
  const localList = getLocalBookings()
  let targetBooking = null

  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = { ...b, status: 'rejected', rejection_reason: reason, payment_status: 'refund_pending' }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  try {
    await api.patch(`/admin/bookings/${bookingId}/status`, {
      status: 'rejected',
      reason,
    })
  } catch (err) {
    console.warn('Backend sync failed:', err)
  }

  if (targetBooking) {
    addNotification({
      type: 'booking_rejected',
      title: 'Booking Rejected',
      message: `Booking ${targetBooking.booking_number} was rejected. Reason: ${reason}`,
      booking_id: targetBooking.id,
    })
    sendBookingSmsNotification(targetBooking, 'REJECTED')
    sendCustomerNotification(targetBooking, 'rejected', { reason })
  }

  return targetBooking
}

// Customer: Cancel Booking (if pending or confirmed)
export async function cancelBooking(bookingId, reason = 'Cancelled by Customer') {
  const localList = getLocalBookings()
  let targetBooking = null

  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = { ...b, status: 'cancelled', rejection_reason: reason, payment_status: 'refunded' }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  try {
    const idToCancel = targetBooking?.backend_id || bookingId
    await api.patch(`/bookings/${idToCancel}/cancel`, { reason })
  } catch (err) {
    console.warn('Backend sync failed:', err)
  }

  if (targetBooking) {
    addNotification({
      type: 'booking_cancelled',
      title: 'Booking Cancelled',
      message: `Booking ${targetBooking.booking_number} was cancelled by customer.`,
      booking_id: targetBooking.id,
    })
    sendBookingSmsNotification(targetBooking, 'CANCELLED')
  }

  return targetBooking
}

// Customer / Admin: Delete Booking
export async function deleteBooking(bookingOrId) {
  const bObj = typeof bookingOrId === 'object' && bookingOrId !== null ? bookingOrId : { id: bookingOrId }
  const bookingId = bObj.backend_id || bObj.id
  markBookingAsDeleted(bookingId, bObj.booking_number, bObj.booking_no)

  const cleanId = String(bookingId || '').replace(/\D/g, '')
  const localList = getLocalBookings()

  const updated = localList.filter((b) => {
    return (
      !isBookingDeleted(b) &&
      String(b.id) !== String(bookingId) &&
      String(b.backend_id) !== String(bookingId) &&
      String(b.booking_no) !== String(bookingId) &&
      String(b.booking_number) !== String(bookingId) &&
      (cleanId ? String(b.id).replace(/\D/g, '') !== cleanId : true) &&
      (cleanId ? String(b.booking_number).replace(/\D/g, '') !== cleanId : true)
    )
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  // Call API to delete in MySQL backend database (both bookings and payments)
  const idToDel = bObj.backend_id || bObj.id || cleanId || bookingId
  const deletePayload = {
    id: bObj.id,
    backend_id: bObj.backend_id,
    booking_no: bObj.booking_no,
    booking_number: bObj.booking_number,
    customer_name: bObj.customer_name,
    customer_email: bObj.customer_email,
    customer_phone: bObj.customer_phone,
    vehicle_id: bObj.vehicle_id,
    vehicle_name: bObj.vehicle_name,
  }

  try {
    await api.delete(`/my-bookings/${idToDel}`, { data: deletePayload, params: deletePayload })
  } catch (err) {
    try {
      await api.post('/my-bookings/delete', deletePayload)
    } catch (fallbackErr) {
      console.warn('Backend delete sync failed:', fallbackErr || err)
    }
  }

  if (typeof window !== 'undefined') {
    window.dispatchEvent(new CustomEvent('riderent-booking-updated', { detail: { deletedId: bookingId } }))
  }

  return resequenced
}

// Super Admin: Assign Sub Agent
export async function assignSubAgent(bookingId, agentId) {
  const localList = getLocalBookings()
  const agents = getLocalAgents()
  const agent = agents.find((a) => String(a.id) === String(agentId))
  const agentName = agent ? `${agent.name} (${agent.city})` : 'Assigned Agent'

  let targetBooking = null
  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = {
        ...b,
        assigned_agent_id: agentId,
        assigned_agent_name: agentName,
      }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}

  if (targetBooking) {
    addNotification({
      type: 'agent_assigned',
      title: 'Sub Agent Assigned',
      message: `Booking ${targetBooking.booking_number} assigned to ${agentName}.`,
      booking_id: targetBooking.id,
    })
  }

  return targetBooking
}

// Sub Agent: Mark Handover
export async function markVehicleHandover(bookingId) {
  const localList = getLocalBookings()
  let targetBooking = null

  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = {
        ...b,
        handover_done: true,
        status: 'in_progress',
        handover_at: new Date().toISOString(),
      }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}
  return targetBooking
}

// Sub Agent: Mark Return
export async function markVehicleReturn(bookingId) {
  const localList = getLocalBookings()
  let targetBooking = null

  const updated = localList.map((b) => {
    if (String(b.id) === String(bookingId) || String(b.booking_number) === String(bookingId)) {
      targetBooking = {
        ...b,
        return_done: true,
        status: 'completed',
        return_at: new Date().toISOString(),
      }
      return targetBooking
    }
    return b
  })

  // Resequence remaining bookings so numbering is always continuous: Ride 1, Ride 2, Ride 3...
  const resequenced = updated.map((b, idx) => ({
    ...b,
    booking_no: idx + 1,
    booking_number: `Ride ${idx + 1}`,
  }))

  saveLocalBookings(resequenced)
  try {
    window.dispatchEvent(new Event('riderent-booking-updated'))
    window.dispatchEvent(new Event('storage'))
  } catch {}
  return targetBooking
}
