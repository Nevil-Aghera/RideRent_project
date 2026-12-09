import React, { useState, useEffect } from 'react'

const API_BASE = 'http://127.0.0.1:8000/api'

export default function BookingModal({
  vehicle,
  onClose,
  currentUser,
  selectedCity,
  pickupLocation,
  pickupDateTime,
  returnDateTime,
  driverOption,
  onBookingSuccess,
}) {
  if (!vehicle) return null

  // Step 1: Trip, Step 2: Customer, Step 3: Price & Pay, Step 4: OTP
  const [step, setStep] = useState(1)

  // Booking form state
  const [formData, setFormData] = useState({
    pickup_location: pickupLocation || 'Central Branch Hub',
    drop_location: pickupLocation || 'Central Branch Hub',
    start_datetime: pickupDateTime,
    end_datetime: returnDateTime,
    drive_type: driverOption || 'without_driver',
    customer_name: '',
    customer_email: '',
    customer_phone: '',
    driving_licence_no: '',
    emergency_contact: '',
    payment_method: 'Online UPI / Card',
    pay_now: true,
    accept_terms: false,
  })

  // Live price calculation from backend
  const [priceData, setPriceData] = useState(null)
  const [calcLoading, setCalcLoading] = useState(false)
  const [errorMsg, setErrorMsg] = useState('')
  const [submitting, setSubmitting] = useState(false)

  // OTP state
  const [createdBooking, setCreatedBooking] = useState(null)
  const [otpCode, setOtpCode] = useState('')
  const [otpInput, setOtpInput] = useState('')
  const [otpVerifying, setOtpVerifying] = useState(false)
  const [otpTimer, setOtpTimer] = useState(60)

  // Fetch price calculation whenever dates or driver option change
  const fetchPriceCalculation = async () => {
    setCalcLoading(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/bookings/calculate-price`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          vehicle_id: vehicle.id,
          drive_type: formData.drive_type,
          start_datetime: formData.start_datetime,
          end_datetime: formData.end_datetime,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setPriceData(data.data)
      } else {
        setErrorMsg(data.message || 'Error calculating price. Please check rental dates.')
      }
    } catch (err) {
      setErrorMsg(`Server calculation error: ${err.message}`)
    } finally {
      setCalcLoading(false)
    }
  }

  useEffect(() => {
    fetchPriceCalculation()
  }, [formData.drive_type, formData.start_datetime, formData.end_datetime])

  // Handle Create Booking Submission
  const handleSubmitBooking = async (e) => {
    e.preventDefault()
    if (!formData.accept_terms) {
      alert('Please agree to the Rental Terms & Conditions.')
      return
    }

    if (!formData.driving_licence_no.trim()) {
      alert('Driving licence number is required.')
      return
    }

    setSubmitting(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/bookings`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          vehicle_id: vehicle.id,
          city_id: vehicle.city_id || parseInt(selectedCity, 10) || 1,
          start_datetime: formData.start_datetime,
          end_datetime: formData.end_datetime,
          drive_type: formData.drive_type,
          pickup_location: formData.pickup_location,
          drop_location: formData.drop_location,
          customer_name: formData.customer_name,
          customer_email: formData.customer_email,
          customer_phone: formData.customer_phone,
          driving_licence_no: formData.driving_licence_no,
          user_id: currentUser ? currentUser.id : null,
          payment_status: formData.pay_now ? 'paid' : 'unpaid',
          payment_method: formData.payment_method,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setCreatedBooking(data.data.booking)
        setOtpCode(data.data.otp_code)
        setOtpInput(data.data.otp_code) // Auto-populate for easiest testing
        setStep(4) // Move to OTP step
      } else {
        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message
        setErrorMsg(errors || 'Failed to submit booking request.')
      }
    } catch (err) {
      setErrorMsg(`Connection error: ${err.message}`)
    } finally {
      setSubmitting(false)
    }
  }

  // Handle OTP Verification
  const handleVerifyOtp = async (e) => {
    e.preventDefault()
    if (!createdBooking) return

    setOtpVerifying(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/bookings/${createdBooking.id}/verify-otp`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({ otp: otpInput }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        onBookingSuccess(data.data)
      } else {
        setErrorMsg(data.message || 'Invalid OTP code. Please try again.')
      }
    } catch (err) {
      setErrorMsg(`Verification error: ${err.message}`)
    } finally {
      setOtpVerifying(false)
    }
  }

  return (
    <div className="modal-overlay" onClick={onClose}>
      <div
        className="modal-content"
        style={{ maxWidth: '640px' }}
        onClick={(e) => e.stopPropagation()}
      >
        <div className="modal-header">
          <div>
            <span className="badge" style={{ margin: 0 }}>
              Step {step} of 4: {step === 1 ? 'Trip Setup' : step === 2 ? 'Customer Details' : step === 3 ? 'Review & Pay' : 'OTP Verification'}
            </span>
            <h3 className="modal-title" style={{ marginTop: '6px' }}>
              Booking: {vehicle.name}
            </h3>
          </div>
          <button className="modal-close" onClick={onClose}>&times;</button>
        </div>

        {errorMsg && (
          <div className="toast toast-error" style={{ marginBottom: '14px' }}>
            <span>⚠️ {errorMsg}</span>
          </div>
        )}

        {/* STEP 1: TRIP & DURATION */}
        {step === 1 && (
          <div>
            <div className="form-row">
              <div className="form-group">
                <label>📅 Pickup Date &amp; Time</label>
                <input
                  type="datetime-local"
                  className="form-control"
                  value={formData.start_datetime}
                  onChange={(e) => setFormData({ ...formData, start_datetime: e.target.value })}
                />
              </div>
              <div className="form-group">
                <label>🏁 Return Date &amp; Time</label>
                <input
                  type="datetime-local"
                  className="form-control"
                  value={formData.end_datetime}
                  onChange={(e) => setFormData({ ...formData, end_datetime: e.target.value })}
                />
              </div>
            </div>

            <div className="form-row">
              <div className="form-group">
                <label>📍 Pickup Location</label>
                <input
                  type="text"
                  className="form-control"
                  value={formData.pickup_location}
                  onChange={(e) => setFormData({ ...formData, pickup_location: e.target.value })}
                  placeholder="Branch or address"
                />
              </div>
              <div className="form-group">
                <label>📍 Drop-off Location</label>
                <input
                  type="text"
                  className="form-control"
                  value={formData.drop_location}
                  onChange={(e) => setFormData({ ...formData, drop_location: e.target.value })}
                  placeholder="Drop branch"
                />
              </div>
            </div>

            {/* Driver Option Selection */}
            <div className="form-group">
              <label>Driver Requirement</label>
              <div className="driver-pill-group">
                <button
                  type="button"
                  className={`driver-pill ${formData.drive_type === 'without_driver' ? 'active' : ''}`}
                  onClick={() => setFormData({ ...formData, drive_type: 'without_driver' })}
                >
                  👤 Self-Drive (Without Driver)
                </button>
                <button
                  type="button"
                  className={`driver-pill ${formData.drive_type === 'with_driver' ? 'active' : ''}`}
                  disabled={!vehicle.driver_available}
                  onClick={() => setFormData({ ...formData, drive_type: 'with_driver' })}
                >
                  🧑‍✈️ Chauffeur-Driven {vehicle.driver_available ? `(+₹${vehicle.driver_charge_per_hour || 150}/hr)` : '(Not Available)'}
                </button>
              </div>
            </div>

            {/* Quick estimates pill */}
            {priceData && (
              <div style={{ background: 'rgba(56, 189, 248, 0.1)', border: '1px solid rgba(56, 189, 248, 0.25)', padding: '12px', borderRadius: '10px', fontSize: '0.88rem', margin: '14px 0' }}>
                ⏱️ Duration: <strong>{priceData.total_hours} Hours ({priceData.total_days} Days)</strong> • Free Limit: <strong>{priceData.km_limit_total} km</strong> • Est. Total: <strong style={{ color: '#34d399' }}>₹{priceData.total_amount}</strong>
              </div>
            )}

            <div style={{ display: 'flex', justifyContent: 'flex-end', marginTop: '20px' }}>
              <button className="btn" style={{ width: 'auto' }} onClick={() => setStep(2)}>
                Next: Customer Details →
              </button>
            </div>
          </div>
        )}

        {/* STEP 2: CUSTOMER DETAILS */}
        {step === 2 && (
          <div>
            <div className="form-row">
              <div className="form-group">
                <label>Full Name *</label>
                <input
                  type="text"
                  className="form-control"
                  required
                  placeholder="Enter Full Name"
                  value={formData.customer_name}
                  onChange={(e) => setFormData({ ...formData, customer_name: e.target.value })}
                />
              </div>
              <div className="form-group">
                <label>Mobile Number (For OTP Verification) *</label>
                <input
                  type="tel"
                  className="form-control"
                  required
                  placeholder="Enter Mobile Number"
                  value={formData.customer_phone}
                  onChange={(e) => setFormData({ ...formData, customer_phone: e.target.value })}
                />
              </div>
            </div>

            <div className="form-row">
              <div className="form-group">
                <label>Email Address *</label>
                <input
                  type="email"
                  className="form-control"
                  required
                  placeholder="Enter Email Address"
                  value={formData.customer_email}
                  onChange={(e) => setFormData({ ...formData, customer_email: e.target.value })}
                />
              </div>
              <div className="form-group">
                <label>Emergency Contact</label>
                <input
                  type="tel"
                  className="form-control"
                  placeholder="Emergency phone"
                  value={formData.emergency_contact}
                  onChange={(e) => setFormData({ ...formData, emergency_contact: e.target.value })}
                />
              </div>
            </div>

            <div className="form-group">
              <label>Driving Licence Number (Required) *</label>
              <input
                type="text"
                className="form-control"
                required
                placeholder="e.g. GJ01 20210012345"
                value={formData.driving_licence_no}
                onChange={(e) => setFormData({ ...formData, driving_licence_no: e.target.value })}
              />
              <span style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                You will also be asked to present or upload a copy of this licence before taking delivery.
              </span>
            </div>

            <div style={{ display: 'flex', justifyContent: 'space-between', marginTop: '20px' }}>
              <button className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setStep(1)}>
                ← Back
              </button>
              <button
                className="btn"
                style={{ width: 'auto' }}
                disabled={!formData.customer_name || !formData.customer_phone || !formData.customer_email}
                onClick={() => setStep(3)}
              >
                Next: Review Price Breakdown →
              </button>
            </div>
          </div>
        )}

        {/* STEP 3: PRICE BREAKDOWN & PAYMENT SELECTION */}
        {step === 3 && (
          <div>
            <h4 style={{ margin: '0 0 10px', fontSize: '1rem', color: '#c7d2fe' }}>
              Dynamic Rental Price Breakdown
            </h4>

            {calcLoading ? (
              <div className="empty-state">Calculating verified rates...</div>
            ) : priceData ? (
              <div className="price-breakdown-card">
                <div className="price-row">
                  <span>Rental Duration:</span>
                  <span><strong>{priceData.total_hours} Hours ({priceData.total_days} Days)</strong></span>
                </div>
                <div className="price-row">
                  <span>Vehicle Rate (₹{priceData.rate_per_hour}/hr):</span>
                  <span>₹{priceData.base_amount.toFixed(2)}</span>
                </div>
                {priceData.driver_amount > 0 && (
                  <div className="price-row">
                    <span>Chauffeur (Driver) Charges:</span>
                    <span>₹{priceData.driver_amount.toFixed(2)}</span>
                  </div>
                )}
                <div className="price-row">
                  <span>Included Free Kilometres:</span>
                  <span style={{ color: '#38bdf8' }}>{priceData.km_limit_total} km (₹{priceData.extra_km_rate}/km extra)</span>
                </div>
                <div className="price-row">
                  <span>GST Taxes ({priceData.gst_percentage}%):</span>
                  <span>₹{priceData.tax_amount.toFixed(2)}</span>
                </div>
                <div className="price-row">
                  <span>Refundable Security Deposit:</span>
                  <span>₹{priceData.security_deposit.toFixed(2)}</span>
                </div>
                <div className="price-row total">
                  <span>Total Estimated Amount:</span>
                  <span>₹{priceData.total_amount.toFixed(2)}</span>
                </div>
              </div>
            ) : null}

            {/* Payment Mode Selection */}
            <div className="form-group" style={{ marginTop: '16px' }}>
              <label>Payment Mode</label>
              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '10px' }}>
                <button
                  type="button"
                  className={`driver-pill ${formData.pay_now ? 'active' : ''}`}
                  onClick={() => setFormData({ ...formData, pay_now: true, payment_method: 'Online UPI / Card' })}
                >
                  💳 Pay Online (Instant Advance)
                </button>
                <button
                  type="button"
                  className={`driver-pill ${!formData.pay_now ? 'active' : ''}`}
                  onClick={() => setFormData({ ...formData, pay_now: false, payment_method: 'Pay at Pickup' })}
                >
                  💵 Pay at Pickup Counter
                </button>
              </div>
            </div>

            {/* Terms and Conditions Checkbox */}
            <div style={{ margin: '18px 0', display: 'flex', alignItems: 'flex-start', gap: '10px' }}>
              <input
                type="checkbox"
                id="termsCheck"
                style={{ marginTop: '3px' }}
                checked={formData.accept_terms}
                onChange={(e) => setFormData({ ...formData, accept_terms: e.target.checked })}
              />
              <label htmlFor="termsCheck" style={{ fontSize: '0.85rem', color: '#cbd5e1', cursor: 'pointer' }}>
                I agree to the <strong>RideRent Terms of Service</strong>, fuel policy (full-to-full), speed limits, and understand that driving licence/ID verification is required prior to vehicle handover.
              </label>
            </div>

            <div style={{ display: 'flex', justifyContent: 'space-between', marginTop: '20px' }}>
              <button className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setStep(2)}>
                ← Back
              </button>
              <button
                className="btn"
                style={{ width: 'auto' }}
                disabled={submitting || !formData.accept_terms}
                onClick={handleSubmitBooking}
              >
                {submitting ? 'Submitting...' : 'Confirm & Request OTP Verification →'}
              </button>
            </div>
          </div>
        )}

        {/* STEP 4: 6-DIGIT OTP VERIFICATION */}
        {step === 4 && (
          <form onSubmit={handleVerifyOtp} className="otp-box-wrap">
            <span style={{ fontSize: '3rem' }}>📲</span>
            <h3 style={{ margin: '10px 0 6px' }}>Verify Your Mobile Number</h3>
            <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', maxWidth: '420px', margin: '0 auto 16px' }}>
              We have sent a 6-digit confirmation code to <strong>{formData.customer_phone}</strong> to confirm your booking for <strong>{vehicle.name}</strong>.
            </p>

            {otpCode && (
              <div style={{ background: 'rgba(99, 102, 241, 0.2)', border: '1px solid rgba(99, 102, 241, 0.4)', padding: '8px 14px', borderRadius: '8px', display: 'inline-block', fontSize: '0.85rem', color: '#c7d2fe', marginBottom: '14px' }}>
                ⚡ Test Code: <strong>{otpCode}</strong> (or master code: <strong>123456</strong>)
              </div>
            )}

            <div>
              <input
                type="text"
                maxLength={6}
                className="otp-digit-input"
                placeholder="000000"
                value={otpInput}
                onChange={(e) => setOtpInput(e.target.value)}
                autoFocus
                required
              />
            </div>

            <div style={{ display: 'flex', gap: '12px', justifyContent: 'center', marginTop: '20px' }}>
              <button
                type="button"
                className="btn btn-secondary"
                style={{ width: 'auto' }}
                onClick={() => setStep(3)}
              >
                ← Back
              </button>
              <button
                type="submit"
                className="btn"
                style={{ width: 'auto' }}
                disabled={otpVerifying || otpInput.length < 6}
              >
                {otpVerifying ? 'Verifying...' : 'Verify OTP & Confirm Booking ✓'}
              </button>
            </div>
          </form>
        )}
      </div>
    </div>
  )
}
