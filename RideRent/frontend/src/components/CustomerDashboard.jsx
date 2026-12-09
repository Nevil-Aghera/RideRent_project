import React, { useState, useEffect } from 'react'

const API_BASE = 'http://127.0.0.1:8000/api'

export default function CustomerDashboard({
  currentUser,
  onOpenReceipt,
  onRefreshUser,
  onRentVehicle,
}) {
  const [activeTab, setActiveTab] = useState('bookings') // 'bookings' | 'documents' | 'profile' | 'payments'
  const [bookings, setBookings] = useState([])
  const [bookingsLoading, setBookingsLoading] = useState(false)
  const [documents, setDocuments] = useState([])
  const [docsLoading, setDocsLoading] = useState(false)
  const [payments, setPayments] = useState([])
  const [paymentsLoading, setPaymentsLoading] = useState(false)

  // Document upload state
  const [uploadDocType, setUploadDocType] = useState('driving_licence')
  const [docFileUrl, setDocFileUrl] = useState('')
  const [uploading, setUploading] = useState(false)

  // Profile form state
  const [profileForm, setProfileForm] = useState({
    name: currentUser ? currentUser.name : '',
    phone: currentUser ? (currentUser.mobile || currentUser.phone || '') : '',
    driving_licence_no: currentUser ? (currentUser.driving_licence_no || '') : '',
    address: currentUser ? (currentUser.address || '') : '',
  })
  const [profileSaving, setProfileSaving] = useState(false)
  const [statusMsg, setStatusMsg] = useState(null)

  const fetchCustomerBookings = async () => {
    if (!currentUser) return
    setBookingsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/bookings?user_id=${currentUser.id}`, {
        headers: { Accept: 'application/json' },
      })
      const data = await res.json()
      if (data.success) {
        setBookings(data.data || [])
      }
    } catch (err) {
      console.error('Failed to load customer bookings:', err)
    } finally {
      setBookingsLoading(false)
    }
  }

  const fetchCustomerDocuments = async () => {
    if (!currentUser) return
    setDocsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/documents?user_id=${currentUser.id}`, {
        headers: { Accept: 'application/json' },
      })
      const data = await res.json()
      if (data.success) {
        setDocuments(data.data || [])
      }
    } catch (err) {
      console.error('Failed to load documents:', err)
    } finally {
      setDocsLoading(false)
    }
  }

  const fetchCustomerPayments = async () => {
    if (!currentUser) return
    setPaymentsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/payments?user_id=${currentUser.id}`, {
        headers: { Accept: 'application/json' },
      })
      const data = await res.json()
      if (data.success) {
        setPayments(data.data || [])
      }
    } catch (err) {
      console.error('Failed to load payments:', err)
    } finally {
      setPaymentsLoading(false)
    }
  }

  useEffect(() => {
    fetchCustomerBookings()
    fetchCustomerDocuments()
    fetchCustomerPayments()
  }, [currentUser])

  // Cancel booking
  const handleCancelBooking = async (id) => {
    const reason = prompt('Please enter the reason for cancellation:')
    if (!reason) return
    try {
      const res = await fetch(`${API_BASE}/bookings/${id}/cancel`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({ reason }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setStatusMsg({ type: 'success', text: 'Booking cancelled successfully.' })
        fetchCustomerBookings()
      } else {
        setStatusMsg({ type: 'error', text: data.message || 'Failed to cancel booking.' })
      }
    } catch (err) {
      setStatusMsg({ type: 'error', text: err.message })
    }
  }

  // Upload document
  const handleUploadDocument = async (e) => {
    e.preventDefault()
    setUploading(true)
    setStatusMsg(null)
    try {
      const res = await fetch(`${API_BASE}/documents`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          user_id: currentUser.id,
          doc_type: uploadDocType,
          file_name: `${uploadDocType}_${currentUser.name.replace(/\s+/g, '')}.pdf`,
          file_url: docFileUrl || `uploads/documents/${uploadDocType}_${Date.now()}.pdf`,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setStatusMsg({ type: 'success', text: `${uploadDocType} uploaded successfully for verification.` })
        setDocFileUrl('')
        fetchCustomerDocuments()
      } else {
        setStatusMsg({ type: 'error', text: data.message || 'Upload failed.' })
      }
    } catch (err) {
      setStatusMsg({ type: 'error', text: err.message })
    } finally {
      setUploading(false)
    }
  }

  // Save profile
  const handleSaveProfile = async (e) => {
    e.preventDefault()
    setProfileSaving(true)
    setStatusMsg(null)
    try {
      const res = await fetch(`${API_BASE}/auth/profile`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-API-TOKEN': currentUser.api_token || '',
        },
        body: JSON.stringify({
          user_id: currentUser.id,
          ...profileForm,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setStatusMsg({ type: 'success', text: 'Profile details updated successfully.' })
        if (onRefreshUser) onRefreshUser(data.data)
      } else {
        setStatusMsg({ type: 'error', text: data.message || 'Failed to update profile.' })
      }
    } catch (err) {
      setStatusMsg({ type: 'error', text: err.message })
    } finally {
      setProfileSaving(false)
    }
  }

  return (
    <div style={{ maxWidth: '1050px', margin: '0 auto', padding: '30px 20px 60px' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '24px', flexWrap: 'wrap', gap: '16px' }}>
        <div>
          <span className="badge">Customer Account Area</span>
          <h2 style={{ margin: '6px 0 0', fontSize: '1.8rem', fontWeight: 800 }}>
            Welcome, {currentUser ? currentUser.name : 'Customer'}
          </h2>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem' }}>
            {currentUser ? currentUser.email : ''} • Mobile: {currentUser ? (currentUser.mobile || currentUser.phone || 'N/A') : ''}
          </p>
        </div>

        <button className="btn" style={{ width: 'auto' }} onClick={onRentVehicle}>
          🚗 Browse &amp; Rent Vehicles
        </button>
      </div>

      {statusMsg && (
        <div className={`toast toast-${statusMsg.type}`} style={{ marginBottom: '20px' }}>
          <span>{statusMsg.text}</span>
          <button className="modal-close" onClick={() => setStatusMsg(null)}>&times;</button>
        </div>
      )}

      {/* Tabs */}
      <nav className="tabs-nav" style={{ justifyContent: 'flex-start', margin: '0 0 24px' }}>
        <button
          className={`tab-btn ${activeTab === 'bookings' ? 'active' : ''}`}
          onClick={() => setActiveTab('bookings')}
        >
          📋 My Bookings ({bookings.length})
        </button>
        <button
          className={`tab-btn ${activeTab === 'documents' ? 'active' : ''}`}
          onClick={() => setActiveTab('documents')}
        >
          📄 My Documents ({documents.length})
        </button>
        <button
          className={`tab-btn ${activeTab === 'payments' ? 'active' : ''}`}
          onClick={() => setActiveTab('payments')}
        >
          💳 Payments &amp; Refunds ({payments.length})
        </button>
        <button
          className={`tab-btn ${activeTab === 'profile' ? 'active' : ''}`}
          onClick={() => setActiveTab('profile')}
        >
          ⚙️ Profile Settings
        </button>
      </nav>

      {/* TAB 1: BOOKINGS */}
      {activeTab === 'bookings' && (
        <div>
          {bookingsLoading ? (
            <div className="empty-state">Loading your booking history...</div>
          ) : bookings.length === 0 ? (
            <div className="empty-state">
              <div className="card-icon">🚗</div>
              <h3>No bookings found</h3>
              <p>You haven't reserved any vehicles yet. Explore our cars and bikes!</p>
              <button className="btn btn-sm" style={{ width: 'auto', marginTop: '12px' }} onClick={onRentVehicle}>
                Rent Your First Ride →
              </button>
            </div>
          ) : (
            <div style={{ display: 'flex', flexDirection: 'column', gap: '16px' }}>
              {bookings.map((b) => {
                const vehicle = b.vehicle || {}
                const isRejected = b.booking_status === 'rejected'
                const canCancel = ['pending', 'approved', 'confirmed'].includes(b.booking_status)

                return (
                  <div key={b.id} className="admin-card" style={{ padding: '20px', marginBottom: 0 }}>
                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', flexWrap: 'wrap', gap: '12px' }}>
                      <div>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                          <span style={{ fontSize: '1.2rem', fontWeight: 800, color: '#38bdf8' }}>
                            {b.booking_code || `RR-BK-${b.id}`}
                          </span>
                          <span className={`status-badge status-${b.booking_status}`}>
                            {b.booking_status}
                          </span>
                          <span className={`status-badge status-${b.payment_status === 'paid' ? 'confirmed' : 'pending'}`}>
                            Payment: {b.payment_status}
                          </span>
                        </div>
                        <h4 style={{ margin: '8px 0 4px', fontSize: '1.2rem' }}>
                          {vehicle.name || 'Vehicle'} ({vehicle.brand} • {vehicle.type === 'car' ? 'Car' : 'Bike'})
                        </h4>
                        <span style={{ fontSize: '0.85rem', color: 'var(--text-muted)' }}>
                          📍 Pickup: {b.pickup_location || 'Central Branch'} • Plan: {b.drive_type === 'with_driver' ? '🧑‍✈️ With Driver' : '👤 Self-Drive'}
                        </span>
                      </div>

                      <div style={{ textAlign: 'right' }}>
                        <div style={{ fontSize: '1.4rem', fontWeight: 800, color: '#34d399' }}>
                          ₹{Number(b.total_amount || b.total_price || 0).toFixed(2)}
                        </div>
                        <span style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                          {b.total_hours || (b.total_days * 24)} Hours • {b.km_limit_total || 240} km limit
                        </span>
                      </div>
                    </div>

                    {/* OWNER REJECTION NOTICE */}
                    {isRejected && (
                      <div style={{ background: 'rgba(239, 68, 68, 0.15)', border: '1px solid rgba(239, 68, 68, 0.4)', borderRadius: '10px', padding: '12px 16px', margin: '14px 0 6px', color: '#fca5a5', fontSize: '0.88rem' }}>
                        <strong>⚠️ Booking Rejected by Owner:</strong> {b.rejection_reason || 'Vehicle unavailable or document requirements not met. Please contact support.'}
                      </div>
                    )}

                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginTop: '16px', paddingTop: '14px', borderTop: '1px solid var(--card-border)', flexWrap: 'wrap', gap: '10px' }}>
                      <span style={{ fontSize: '0.82rem', color: 'var(--text-muted)' }}>
                        Dates: {b.start_datetime ? new Date(b.start_datetime).toLocaleDateString() : b.start_date} to {b.end_datetime ? new Date(b.end_datetime).toLocaleDateString() : b.end_date}
                      </span>

                      <div style={{ display: 'flex', gap: '10px' }}>
                        <button
                          className="btn btn-secondary btn-sm"
                          onClick={() => onOpenReceipt(b)}
                        >
                          📄 View / Print Receipt
                        </button>
                        {canCancel && (
                          <button
                            className="btn-reject"
                            onClick={() => handleCancelBooking(b.id)}
                          >
                            Cancel Booking
                          </button>
                        )}
                      </div>
                    </div>
                  </div>
                )
              })}
            </div>
          )}
        </div>
      )}

      {/* TAB 2: DOCUMENTS */}
      {activeTab === 'documents' && (
        <div>
          <div className="admin-card" style={{ marginBottom: '24px' }}>
            <h3 style={{ margin: '0 0 12px', fontSize: '1.2rem' }}>Upload ID Proof or Driving Licence</h3>
            <p style={{ color: 'var(--text-muted)', fontSize: '0.88rem', margin: '0 0 16px' }}>
              Upload your documents once. Approved documents apply automatically to all your upcoming self-drive and chauffeur rentals.
            </p>

            <form onSubmit={handleUploadDocument}>
              <div className="form-row">
                <div className="form-group">
                  <label>Document Type *</label>
                  <select
                    className="form-control"
                    value={uploadDocType}
                    onChange={(e) => setUploadDocType(e.target.value)}
                  >
                    <option value="driving_licence">Driving Licence (Required for Self-Drive)</option>
                    <option value="aadhar_card">Aadhaar Card (Govt ID Proof)</option>
                    <option value="passport">Passport (Govt ID Proof)</option>
                    <option value="voter_id">Voter ID</option>
                  </select>
                </div>

                <div className="form-group">
                  <label>Document Reference / File Link (or upload simulator)</label>
                  <input
                    type="text"
                    className="form-control"
                    placeholder="e.g. DL-GJ01-2023-XXXX or File Name"
                    value={docFileUrl}
                    onChange={(e) => setDocFileUrl(e.target.value)}
                  />
                </div>
              </div>

              <button className="btn btn-sm" style={{ width: 'auto' }} disabled={uploading}>
                {uploading ? 'Uploading...' : '📤 Submit Document for Verification'}
              </button>
            </form>
          </div>

          <h3 style={{ fontSize: '1.2rem', margin: '0 0 14px' }}>Uploaded Verification Records ({documents.length})</h3>

          {docsLoading ? (
            <div className="empty-state">Loading document records...</div>
          ) : documents.length === 0 ? (
            <div className="empty-state">No documents uploaded yet. Upload your driving licence above.</div>
          ) : (
            <div className="table-responsive">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Document Reference</th>
                    <th>Verification Status</th>
                    <th>Admin / Owner Notes</th>
                    <th>Uploaded Date</th>
                  </tr>
                </thead>
                <tbody>
                  {documents.map((d) => (
                    <tr key={d.id}>
                      <td>
                        <strong>{d.doc_type.replace('_', ' ').toUpperCase()}</strong>
                      </td>
                      <td>{d.file_name || d.file_path}</td>
                      <td>
                        <span className={`status-badge status-${d.status}`}>
                          {d.status}
                        </span>
                      </td>
                      <td>
                        {d.reject_reason ? (
                          <span style={{ color: '#f87171' }}>⚠️ Rejected: {d.reject_reason}</span>
                        ) : d.status === 'approved' ? (
                          <span style={{ color: '#34d399' }}>✓ Verified by Staff</span>
                        ) : (
                          <span style={{ color: '#fbbf24' }}>Pending Review</span>
                        )}
                      </td>
                      <td>{new Date(d.created_at).toLocaleDateString()}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      )}

      {/* TAB 3: PAYMENTS */}
      {activeTab === 'payments' && (
        <div className="admin-card">
          <h3 style={{ margin: '0 0 14px', fontSize: '1.2rem' }}>Payment Transactions &amp; Deposit Refunds</h3>

          {paymentsLoading ? (
            <div className="empty-state">Loading transactions...</div>
          ) : payments.length === 0 ? (
            <div className="empty-state">No payment records found yet.</div>
          ) : (
            <div className="table-responsive">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Txn ID</th>
                    <th>Booking Code</th>
                    <th>Amount Paid</th>
                    <th>Security Deposit</th>
                    <th>Refunded</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  {payments.map((p) => (
                    <tr key={p.id}>
                      <td><strong>{p.transaction_id}</strong></td>
                      <td>{p.booking?.booking_code || `Booking #${p.booking_id}`}</td>
                      <td style={{ color: '#34d399', fontWeight: 600 }}>₹{Number(p.amount).toFixed(2)}</td>
                      <td>₹{Number(p.security_deposit || 0).toFixed(2)}</td>
                      <td style={{ color: '#38bdf8' }}>₹{Number(p.refund_amount || 0).toFixed(2)}</td>
                      <td>{p.method}</td>
                      <td>
                        <span className={`status-badge status-${p.status === 'paid' ? 'confirmed' : p.status === 'refunded' ? 'available' : 'pending'}`}>
                          {p.status}
                        </span>
                      </td>
                      <td>{p.paid_at ? new Date(p.paid_at).toLocaleString() : 'N/A'}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      )}

      {/* TAB 4: PROFILE SETTINGS */}
      {activeTab === 'profile' && (
        <div className="admin-card" style={{ maxWidth: '650px' }}>
          <h3 style={{ margin: '0 0 14px', fontSize: '1.2rem' }}>Manage Your Profile</h3>

          <form onSubmit={handleSaveProfile}>
            <div className="form-group">
              <label>Full Name</label>
              <input
                type="text"
                className="form-control"
                value={profileForm.name}
                onChange={(e) => setProfileForm({ ...profileForm, name: e.target.value })}
                required
              />
            </div>

            <div className="form-group">
              <label>Mobile Number (For booking SMS &amp; OTP)</label>
              <input
                type="tel"
                className="form-control"
                value={profileForm.phone}
                onChange={(e) => setProfileForm({ ...profileForm, phone: e.target.value })}
                required
              />
            </div>

            <div className="form-group">
              <label>Driving Licence Number</label>
              <input
                type="text"
                className="form-control"
                placeholder="e.g. GJ01-2022-004321"
                value={profileForm.driving_licence_no}
                onChange={(e) => setProfileForm({ ...profileForm, driving_licence_no: e.target.value })}
              />
            </div>

            <div className="form-group">
              <label>Residential / Delivery Address</label>
              <textarea
                className="form-control"
                rows={3}
                placeholder="Enter address"
                value={profileForm.address}
                onChange={(e) => setProfileForm({ ...profileForm, address: e.target.value })}
              />
            </div>

            <button className="btn" style={{ width: 'auto' }} disabled={profileSaving}>
              {profileSaving ? 'Saving Changes...' : 'Save Profile Details'}
            </button>
          </form>
        </div>
      )}
    </div>
  )
}
