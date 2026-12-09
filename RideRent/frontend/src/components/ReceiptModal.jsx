import React from 'react'

export default function ReceiptModal({ booking, onClose, onGoToDashboard }) {
  if (!booking) return null

  const vehicle = booking.vehicle || {}
  const user = booking.user || {}

  const handlePrint = () => {
    window.print()
  }

  return (
    <div className="modal-overlay" onClick={onClose}>
      <div
        className="modal-content"
        style={{ maxWidth: '640px', background: '#0b1120', padding: '24px' }}
        onClick={(e) => e.stopPropagation()}
      >
        <div style={{ display: 'flex', justifyContent: 'flex-end', marginBottom: '10px' }}>
          <button className="modal-close" onClick={onClose}>&times;</button>
        </div>

        {/* Printable Voucher Paper Card */}
        <div className="receipt-container">
          <div className="receipt-header">
            <h2 className="receipt-logo">🚗 RideRent</h2>
            <p style={{ margin: 0, fontSize: '0.82rem', color: '#64748b' }}>
              Car &amp; Bike Rental Booking Confirmation &amp; Tax Invoice
            </p>
            <div style={{ marginTop: '8px', display: 'flex', justifyContent: 'center', gap: '8px' }}>
              <span style={{ background: '#ecfdf5', color: '#059669', border: '1px solid #a7f3d0', padding: '2px 8px', borderRadius: '4px', fontSize: '0.78rem', fontWeight: 700 }}>
                ✓ OTP Verified
              </span>
              <span style={{ background: '#eff6ff', color: '#2563eb', border: '1px solid #bfdbfe', padding: '2px 8px', borderRadius: '4px', fontSize: '0.78rem', fontWeight: 700 }}>
                Status: {(booking.booking_status || 'confirmed').toUpperCase()}
              </span>
            </div>
          </div>

          <table className="receipt-table">
            <tbody>
              <tr>
                <td>Booking Code:</td>
                <td style={{ color: '#4f46e5', fontWeight: 800 }}>{booking.booking_code || `RR-BK-${booking.id}`}</td>
              </tr>
              <tr>
                <td>Customer Name:</td>
                <td>{user.name || booking.customer_name || 'Customer'}</td>
              </tr>
              <tr>
                <td>Mobile &amp; Email:</td>
                <td>{user.mobile || user.phone || 'N/A'} • {user.email || 'N/A'}</td>
              </tr>
              <tr>
                <td>Vehicle Reserved:</td>
                <td><strong>{vehicle.name || 'Vehicle'}</strong> ({vehicle.brand} • {vehicle.type === 'car' ? 'Car' : 'Bike'})</td>
              </tr>
              <tr>
                <td>Registration No:</td>
                <td>{vehicle.registration_number || 'Confirmed at Counter'}</td>
              </tr>
              <tr>
                <td>Rental Plan:</td>
                <td>{booking.drive_type === 'with_driver' ? '🧑‍✈️ Chauffeur (With Driver)' : '👤 Self-Drive (Without Driver)'}</td>
              </tr>
              <tr>
                <td>Pickup Point:</td>
                <td>{booking.pickup_location || 'Central Branch Hub'}</td>
              </tr>
              <tr>
                <td>Pickup Time:</td>
                <td>{booking.start_datetime ? new Date(booking.start_datetime).toLocaleString() : booking.start_date}</td>
              </tr>
              <tr>
                <td>Return Time:</td>
                <td>{booking.end_datetime ? new Date(booking.end_datetime).toLocaleString() : booking.end_date}</td>
              </tr>
              <tr>
                <td>Duration / Allowance:</td>
                <td>{booking.total_hours || (booking.total_days * 24)} Hours • {booking.km_limit_total || 240} Free Kilometres</td>
              </tr>
              <tr>
                <td>Vehicle Base Charges:</td>
                <td>₹{Number(booking.base_amount || booking.total_price || 0).toFixed(2)}</td>
              </tr>
              {Number(booking.driver_amount) > 0 && (
                <tr>
                  <td>Driver Charges:</td>
                  <td>₹{Number(booking.driver_amount).toFixed(2)}</td>
                </tr>
              )}
              {Number(booking.tax_amount) > 0 && (
                <tr>
                  <td>Taxes (GST 18%):</td>
                  <td>₹{Number(booking.tax_amount).toFixed(2)}</td>
                </tr>
              )}
              {Number(booking.deposit_amount) > 0 && (
                <tr>
                  <td>Refundable Deposit:</td>
                  <td>₹{Number(booking.deposit_amount).toFixed(2)}</td>
                </tr>
              )}
              <tr style={{ background: '#f8fafc', borderTop: '2px solid #e2e8f0', fontSize: '1.05rem' }}>
                <td style={{ fontWeight: 800 }}>Total Payable:</td>
                <td style={{ color: '#059669', fontWeight: 900 }}>₹{Number(booking.total_amount || booking.total_price || 0).toFixed(2)}</td>
              </tr>
              <tr>
                <td>Payment Status:</td>
                <td><strong style={{ color: booking.payment_status === 'paid' ? '#059669' : '#d97706' }}>{(booking.payment_status || 'unpaid').toUpperCase()}</strong></td>
              </tr>
            </tbody>
          </table>

          <div className="receipt-footer">
            <p>Please present this confirmation alongside your original driving licence and Govt ID proof at pickup.</p>
            <p>Support Helpline: +91 98765 43210 • support@riderent.com</p>
          </div>
        </div>

        {/* Modal Button Actions */}
        <div style={{ display: 'flex', gap: '12px', justifyContent: 'center', marginTop: '20px' }}>
          <button className="btn btn-secondary" style={{ width: 'auto' }} onClick={handlePrint}>
            🖨️ Print / Save PDF Receipt
          </button>
          {onGoToDashboard && (
            <button className="btn" style={{ width: 'auto' }} onClick={onGoToDashboard}>
              📁 View in My Bookings →
            </button>
          )}
        </div>
      </div>
    </div>
  )
}
