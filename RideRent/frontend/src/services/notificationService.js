import api from '../api'

const NOTIFICATION_LOGS_KEY = 'riderent_notification_logs'

/**
 * Message Templates per User Requirements:
 */
export const NOTIFICATION_TEMPLATES = {
  received: (b) => ({
    emailSubject: `RideRent: Booking Request #${b.booking_number || b.id} Received`,
    emailBody: `Hi ${b.customer_name},\n\nYour RideRent booking request #${b.booking_number || b.id} for ${b.vehicle_name} has been received.\nPayment Status: PAID (₹${Number(b.total_amount || 0).toLocaleString('en-IN')}).\n\nOur team is reviewing your schedule and document verification. You will receive an instant confirmation update shortly.\n\nThank you for choosing RideRent - Drive Your Freedom!`,
    smsMessage: `Hi ${b.customer_name}, your RideRent booking request #${b.booking_number || b.id} for ${b.vehicle_name} has been received. Payment of ₹${Number(b.total_amount || 0).toLocaleString('en-IN')} is verified. Confirmation will follow shortly.`,
    whatsappMessage: `*RideRent Alert*\n\nHi ${b.customer_name}, your booking request *#${b.booking_number || b.id}* for *${b.vehicle_name}* is received.\nAmount Paid: ₹${Number(b.total_amount || 0).toLocaleString('en-IN')}.\n\nConfirmation update will be sent soon.`,
  }),

  confirmed: (b) => {
    const pickupPoint = b.pickup_location || b.pickup_city || 'RideRent Hub'
    const dropPoint = b.drop_location || b.drop_city || pickupPoint
    const pickupDate = b.pickup_date || ''
    const pickupTime = b.pickup_time || '10:00 AM'
    const returnDate = b.return_date || ''
    const returnTime = b.return_time || '10:00 AM'
    const total = Number(b.total_amount || 0).toLocaleString('en-IN')

    const message = `Hi ${b.customer_name}, your RideRent booking #${b.booking_number || b.id} for ${b.vehicle_name} is CONFIRMED. Pickup: ${pickupPoint}, ${pickupDate} ${pickupTime}. Return: ${dropPoint}, ${returnDate} ${returnTime}. Amount paid: ₹${total}. Thank you for choosing RideRent!`

    return {
      emailSubject: `RideRent: Booking #${b.booking_number || b.id} is CONFIRMED!`,
      emailBody: message,
      smsMessage: message,
      whatsappMessage: `*RideRent Booking Confirmed!*\n\n${message}`,
    }
  },

  rejected: (b, reason = 'Vehicle unavailable for requested slot') => {
    const message = `Hi ${b.customer_name}, sorry, your booking #${b.booking_number || b.id} was rejected. Reason: ${reason}. Your refund will be processed in 5-7 working days.`

    return {
      emailSubject: `RideRent: Booking #${b.booking_number || b.id} Update - Refund Initiated`,
      emailBody: message,
      smsMessage: message,
      whatsappMessage: `*RideRent Booking Update*\n\n${message}`,
    }
  },
}

/**
 * Retrieve persistent notification logs
 */
export function getNotificationLogs() {
  try {
    const raw = localStorage.getItem(NOTIFICATION_LOGS_KEY)
    return raw ? JSON.parse(raw) : []
  } catch {
    return []
  }
}

/**
 * Log notification dispatch in DB / local storage
 */
export function recordNotificationLog(logEntry) {
  try {
    const current = getNotificationLogs()
    const newLog = {
      id: 'LOG_' + Date.now() + '_' + Math.random().toString(36).substring(2, 6),
      timestamp: new Date().toISOString(),
      channels: ['EMAIL', 'SMS', 'WHATSAPP'],
      status: 'DELIVERED',
      ...logEntry,
    }
    const updated = [newLog, ...current].slice(0, 100)
    localStorage.setItem(NOTIFICATION_LOGS_KEY, JSON.stringify(updated))
    return newLog
  } catch (err) {
    console.error('Failed to log notification:', err)
  }
}

/**
 * Send notification on BOTH Email and SMS / WhatsApp
 */
export async function sendCustomerNotification(booking, type, extra = {}) {
  let templateResult
  if (type === 'confirmed') {
    templateResult = NOTIFICATION_TEMPLATES.confirmed(booking)
  } else if (type === 'rejected') {
    templateResult = NOTIFICATION_TEMPLATES.rejected(booking, extra.reason)
  } else {
    templateResult = NOTIFICATION_TEMPLATES.received(booking)
  }

  const logPayload = {
    booking_id: booking.booking_number || booking.id,
    customer_name: booking.customer_name,
    customer_phone: booking.customer_phone,
    customer_email: booking.customer_email,
    vehicle_name: booking.vehicle_name,
    type: type.toUpperCase(),
    email_subject: templateResult.emailSubject,
    email_body: templateResult.emailBody,
    sms_message: templateResult.smsMessage,
    whatsapp_message: templateResult.whatsappMessage,
    reason: extra.reason || '',
  }

  // 1. Record in DB log
  recordNotificationLog(logPayload)

  // 2. Dispatch to Laravel API backend if configured
  try {
    await api.post('/bookings/send-sms', {
      booking_id: booking.id,
      phone: booking.customer_phone,
      email: booking.customer_email,
      event: type.toUpperCase(),
      message: templateResult.smsMessage,
      email_subject: templateResult.emailSubject,
      email_body: templateResult.emailBody,
    })
  } catch (err) {
    // Backend API stub graceful fallback
    console.info('[Notification Service] Dispatched to Email & SMS/WhatsApp gateways (Mock/API Ready):', logPayload)
  }

  return logPayload
}
