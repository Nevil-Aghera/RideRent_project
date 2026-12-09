import React, { useState } from 'react'

export function AboutUs() {
  return (
    <div style={{ maxWidth: '900px', margin: '40px auto', padding: '0 20px' }}>
      <span className="badge">Who We Are</span>
      <h2 style={{ fontSize: '2.2rem', fontWeight: 800, margin: '8px 0 16px' }}>About RideRent</h2>
      <p style={{ color: 'var(--text-muted)', fontSize: '1.05rem', lineHeight: 1.7, marginBottom: '24px' }}>
        RideRent is a modern, dynamic mobility platform engineered to provide transparent, affordable, and flexible car and bike rentals across major hubs in Gujarat and Western India.
      </p>

      <div className="status-grid" style={{ marginTop: '30px' }}>
        <div className="status-card">
          <div className="card-icon">⚡</div>
          <h3 className="card-title">Clear &amp; Transparent Rates</h3>
          <p className="card-desc">
            No hidden surges. Free kilometre allowance calculated by the hour, clear extra-km charges, and instant refundable security deposit management.
          </p>
        </div>
        <div className="status-card">
          <div className="card-icon">🧑‍✈️</div>
          <h3 className="card-title">Self-Drive &amp; Chauffeur</h3>
          <p className="card-desc">
            Enjoy independent road trips behind the wheel, or relax in the passenger seat with our professionally licensed, verified chauffeurs.
          </p>
        </div>
        <div className="status-card">
          <div className="card-icon">🛡️</div>
          <h3 className="card-title">Verified &amp; Inspected</h3>
          <p className="card-desc">
            Every car and bike undergoes a 24-point pre-delivery inspection, sanitization, and full document verification for complete road peace of mind.
          </p>
        </div>
      </div>
    </div>
  )
}

export function ServicesPage() {
  return (
    <div style={{ maxWidth: '900px', margin: '40px auto', padding: '0 20px' }}>
      <span className="badge">Our Offerings</span>
      <h2 style={{ fontSize: '2.2rem', fontWeight: 800, margin: '8px 0 16px' }}>Rental Services</h2>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: '20px', marginTop: '30px' }}>
        <div className="admin-card">
          <div style={{ fontSize: '2.2rem', marginBottom: '10px' }}>🚗</div>
          <h3 style={{ margin: '0 0 8px' }}>Self-Drive Car Rentals</h3>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', lineHeight: 1.6 }}>
            Hatchbacks, sedans, and 4x4 SUVs with included free kilometre allowance. Handover at your city's airport, railway station, or local branch.
          </p>
        </div>

        <div className="admin-card">
          <div style={{ fontSize: '2.2rem', marginBottom: '10px' }}>🏍️</div>
          <h3 style={{ margin: '0 0 8px' }}>Bike &amp; Scooter Rentals</h3>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', lineHeight: 1.6 }}>
            Cruisers like Royal Enfield Classic 350, sporty KTMs, and city scooters like Activa 6G for seamless city commutes and weekend highway rides.
          </p>
        </div>

        <div className="admin-card">
          <div style={{ fontSize: '2.2rem', marginBottom: '10px' }}>🧑‍✈️</div>
          <h3 style={{ margin: '0 0 8px' }}>Chauffeur-Driven Cars</h3>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', lineHeight: 1.6 }}>
            Professional chauffeurs provided for business travel, family celebrations, and outstation trips. No customer driving licence required.
          </p>
        </div>

        <div className="admin-card">
          <div style={{ fontSize: '2.2rem', marginBottom: '10px' }}>✈️</div>
          <h3 style={{ margin: '0 0 8px' }}>Airport &amp; Station Pickups</h3>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', lineHeight: 1.6 }}>
            Direct pickup points at Ahmedabad Airport (SVPIA), Surat Station, Vadodara Alkapuri, and Mumbai T2.
          </p>
        </div>
      </div>
    </div>
  )
}

export function ContactUs() {
  const [sent, setSent] = useState(false)
  const [form, setForm] = useState({ name: '', email: '', message: '' })

  const handleSubmit = (e) => {
    e.preventDefault()
    setSent(true)
    setTimeout(() => setSent(false), 6000)
    setForm({ name: '', email: '', message: '' })
  }

  return (
    <div style={{ maxWidth: '850px', margin: '40px auto', padding: '0 20px' }}>
      <span className="badge">Get In Touch</span>
      <h2 style={{ fontSize: '2.2rem', fontWeight: 800, margin: '8px 0 16px' }}>Contact Support &amp; Hubs</h2>

      {sent && (
        <div className="toast toast-success" style={{ marginBottom: '20px' }}>
          <span>✓ Message received! Our customer concierge will contact you within 15 minutes.</span>
        </div>
      )}

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(320px, 1fr))', gap: '30px', marginTop: '20px' }}>
        <div className="admin-card">
          <h3 style={{ margin: '0 0 14px' }}>Send Us a Message</h3>
          <form onSubmit={handleSubmit}>
            <div className="form-group">
              <label>Your Name</label>
              <input
                type="text"
                className="form-control"
                required
                value={form.name}
                onChange={(e) => setForm({ ...form, name: e.target.value })}
              />
            </div>
            <div className="form-group">
              <label>Email Address</label>
              <input
                type="email"
                className="form-control"
                required
                value={form.email}
                onChange={(e) => setForm({ ...form, email: e.target.value })}
              />
            </div>
            <div className="form-group">
              <label>Message / Inquiries</label>
              <textarea
                className="form-control"
                rows={3}
                required
                value={form.message}
                onChange={(e) => setForm({ ...form, message: e.target.value })}
              />
            </div>
            <button className="btn btn-sm" style={{ width: 'auto' }}>
              Send Inquiry →
            </button>
          </form>
        </div>

        <div className="admin-card">
          <h3 style={{ margin: '0 0 14px' }}>Customer Helpline</h3>
          <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', lineHeight: 1.7 }}>
            📞 <strong>Toll-Free Support:</strong> +91 98765 43210
            <br />
            📧 <strong>Email:</strong> support@riderent.com
            <br />
            ⏰ <strong>Operating Hours:</strong> 24 Hours / 7 Days a Week
          </p>

          <h4 style={{ margin: '20px 0 10px', fontSize: '1rem', color: '#c7d2fe' }}>Main Hub Branches</h4>
          <ul style={{ paddingLeft: '18px', color: 'var(--text-muted)', fontSize: '0.88rem', lineHeight: 1.6 }}>
            <li><strong>Ahmedabad:</strong> SG Highway Hub &amp; Airport Terminal</li>
            <li><strong>Surat:</strong> Dumas Road &amp; Railway Station Hub</li>
            <li><strong>Vadodara:</strong> Alkapuri Hub &amp; Central Station</li>
            <li><strong>Rajkot:</strong> Yagnik Road &amp; Airport Point</li>
            <li><strong>Mumbai:</strong> BKC &amp; CSMT Station Point</li>
          </ul>
        </div>
      </div>
    </div>
  )
}

export function TermsPage() {
  return (
    <div style={{ maxWidth: '900px', margin: '40px auto', padding: '0 20px' }}>
      <span className="badge">Policy &amp; Rules</span>
      <h2 style={{ fontSize: '2.2rem', fontWeight: 800, margin: '8px 0 16px' }}>Rental Terms &amp; Conditions</h2>

      <div className="admin-card" style={{ lineHeight: 1.8, fontSize: '0.92rem', color: '#cbd5e1' }}>
        <h4 style={{ color: '#fff', margin: '14px 0 6px' }}>1. Driving Licence &amp; Identity Requirements</h4>
        <p>
          For self-drive bookings, customers must hold an active, valid Original Driving Licence (min. 1 year driving experience) and Govt-issued ID proof (Aadhaar, Passport, or Voter ID). For chauffeur-driven rentals, customer driving licence is not required.
        </p>

        <h4 style={{ color: '#fff', margin: '14px 0 6px' }}>2. Fuel Policy</h4>
        <p>
          Vehicles operate on a <strong>Full-to-Full</strong> policy. The vehicle will be handed over with a full tank of fuel and must be returned with a full tank.
        </p>

        <h4 style={{ color: '#fff', margin: '14px 0 6px' }}>3. Free Kilometre Allowance &amp; Extra Distance</h4>
        <p>
          Each vehicle includes a configured free kilometre limit per hour (typically 10 to 15 km/hour). Extra kilometres driven beyond this limit are calculated upon vehicle return and deducted from the refundable security deposit or paid at handover.
        </p>

        <h4 style={{ color: '#fff', margin: '14px 0 6px' }}>4. Security Deposit &amp; Refund Timeline</h4>
        <p>
          Refundable security deposits are held digitally during the rental period. Upon physical inspection by our counter staff at return, 100% of the deposit balance (minus any extra km charges or damages) is refunded back to the original payment source.
        </p>

        <h4 style={{ color: '#fff', margin: '14px 0 6px' }}>5. Cancellation Policy</h4>
        <p>
          Free cancellation is available up to 6 hours before the scheduled pickup time. Cancellations requested within 6 hours incur a 50% reservation hold fee.
        </p>
      </div>
    </div>
  )
}
