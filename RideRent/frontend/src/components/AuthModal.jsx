import React, { useState } from 'react'

const API_BASE = 'http://127.0.0.1:8000/api'

export default function AuthModal({ onClose, onAuthSuccess, initialMode = 'login' }) {
  const [mode, setMode] = useState(initialMode) // 'login' | 'register' | 'otp-login'
  const [errorMsg, setErrorMsg] = useState('')
  const [loading, setLoading] = useState(false)

  // Login form
  const [loginInput, setLoginInput] = useState('')
  const [passwordInput, setPasswordInput] = useState('')

  // Register form
  const [regForm, setRegForm] = useState({
    name: '',
    email: '',
    mobile: '',
    password: '',
    driving_licence_no: '',
    address: '',
  })

  // OTP Login form
  const [otpMobile, setOtpMobile] = useState('')
  const [otpSent, setOtpSent] = useState(false)
  const [otpCode, setOtpCode] = useState('')
  const [otpInput, setOtpInput] = useState('')

  // Handle standard Login
  const handleLogin = async (e) => {
    e.preventDefault()
    setLoading(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/auth/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ login: loginInput, password: passwordInput }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        onAuthSuccess(data.data.user, data.data.token)
        onClose()
      } else {
        setErrorMsg(data.message || 'Login failed. Check your credentials.')
      }
    } catch (err) {
      setErrorMsg(`Connection error: ${err.message}`)
    } finally {
      setLoading(false)
    }
  }

  // Handle Register
  const handleRegister = async (e) => {
    e.preventDefault()
    setLoading(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/auth/register`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(regForm),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        onAuthSuccess(data.data.user, data.data.token)
        onClose()
      } else {
        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message
        setErrorMsg(errors || 'Registration failed.')
      }
    } catch (err) {
      setErrorMsg(`Connection error: ${err.message}`)
    } finally {
      setLoading(false)
    }
  }

  // Handle Send OTP for mobile login
  const handleSendOtp = async (e) => {
    e.preventDefault()
    if (!otpMobile || otpMobile.length < 10) {
      setErrorMsg('Please enter a valid 10-digit mobile number.')
      return
    }
    setLoading(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/auth/send-otp`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ mobile: otpMobile, purpose: 'login' }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        setOtpSent(true)
        setOtpCode(data.data.otp_code)
        setOtpInput(data.data.otp_code) // Auto fill for immediate ease of testing
      } else {
        setErrorMsg(data.message || 'Failed to send OTP.')
      }
    } catch (err) {
      setErrorMsg(`Error: ${err.message}`)
    } finally {
      setLoading(false)
    }
  }

  // Handle Verify OTP for mobile login
  const handleVerifyOtp = async (e) => {
    e.preventDefault()
    setLoading(true)
    setErrorMsg('')
    try {
      const res = await fetch(`${API_BASE}/auth/verify-otp`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ mobile: otpMobile, otp: otpInput, purpose: 'login' }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        onAuthSuccess(data.data.user, data.data.token)
        onClose()
      } else {
        setErrorMsg(data.message || 'Invalid OTP.')
      }
    } catch (err) {
      setErrorMsg(`Error: ${err.message}`)
    } finally {
      setLoading(false)
    }
  }

  // Demo login helper
  const handleQuickLogin = (email, pass) => {
    setLoginInput(email)
    setPasswordInput(pass)
  }

  return (
    <div className="modal-overlay" onClick={onClose}>
      <div
        className="modal-content"
        style={{ maxWidth: '480px' }}
        onClick={(e) => e.stopPropagation()}
      >
        <div className="modal-header">
          <div>
            <h3 className="modal-title">
              {mode === 'login' ? '🔑 Customer & Admin Login' : mode === 'register' ? '✨ Create RideRent Account' : '📲 Login with Mobile OTP'}
            </h3>
            <span style={{ fontSize: '0.82rem', color: 'var(--text-muted)' }}>
              Access vehicle reservations, verification status &amp; documents
            </span>
          </div>
          <button className="modal-close" onClick={onClose}>&times;</button>
        </div>

        {errorMsg && (
          <div className="toast toast-error" style={{ marginBottom: '14px' }}>
            <span>⚠️ {errorMsg}</span>
          </div>
        )}

        {/* Switch tabs */}
        <div style={{ display: 'flex', gap: '8px', marginBottom: '20px' }}>
          <button
            type="button"
            className={`tab-btn ${mode === 'login' ? 'active' : ''}`}
            style={{ flex: 1, padding: '8px' }}
            onClick={() => { setMode('login'); setErrorMsg('') }}
          >
            Password Login
          </button>
          <button
            type="button"
            className={`tab-btn ${mode === 'otp-login' ? 'active' : ''}`}
            style={{ flex: 1, padding: '8px' }}
            onClick={() => { setMode('otp-login'); setErrorMsg('') }}
          >
            Mobile OTP
          </button>
          <button
            type="button"
            className={`tab-btn ${mode === 'register' ? 'active' : ''}`}
            style={{ flex: 1, padding: '8px' }}
            onClick={() => { setMode('register'); setErrorMsg('') }}
          >
            Register
          </button>
        </div>

        {/* MODE 1: PASSWORD LOGIN */}
        {mode === 'login' && (
          <form onSubmit={handleLogin}>
            <div className="form-group">
              <label>Email or Mobile Number</label>
              <input
                type="text"
                className="form-control"
                required
                placeholder="name@example.com or 9876543210"
                value={loginInput}
                onChange={(e) => setLoginInput(e.target.value)}
              />
            </div>

            <div className="form-group">
              <label>Password</label>
              <input
                type="password"
                className="form-control"
                required
                placeholder="••••••••"
                value={passwordInput}
                onChange={(e) => setPasswordInput(e.target.value)}
              />
            </div>

            <button className="btn" style={{ marginTop: '12px' }} disabled={loading}>
              {loading ? 'Logging in...' : 'Sign In to Account →'}
            </button>

            {/* Quick Demo Logins for Pair Programming / Review */}
            <div style={{ marginTop: '20px', paddingTop: '16px', borderTop: '1px solid var(--card-border)', textAlign: 'center' }}>
              <span style={{ fontSize: '0.78rem', color: 'var(--text-muted)', display: 'block', marginBottom: '8px' }}>
                ⚡ Quick 1-Click Demo Logins:
              </span>
              <div style={{ display: 'flex', gap: '8px', justifyContent: 'center' }}>
                <button
                  type="button"
                  className="btn btn-secondary btn-sm"
                  onClick={() => handleQuickLogin('john@example.com', 'password123')}
                >
                  👤 Customer (John)
                </button>
                <button
                  type="button"
                  className="btn btn-secondary btn-sm"
                  onClick={() => handleQuickLogin('admin@riderent.com', 'password123')}
                >
                  🛡️ Admin Account
                </button>
              </div>
            </div>
          </form>
        )}

        {/* MODE 2: MOBILE OTP LOGIN */}
        {mode === 'otp-login' && (
          <div>
            {!otpSent ? (
              <form onSubmit={handleSendOtp}>
                <div className="form-group">
                  <label>Mobile Number</label>
                  <input
                    type="tel"
                    className="form-control"
                    required
                    placeholder="10-digit mobile number"
                    value={otpMobile}
                    onChange={(e) => setOtpMobile(e.target.value)}
                  />
                  <span style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                    A 6-digit one-time code will be sent to this number.
                  </span>
                </div>
                <button className="btn" style={{ marginTop: '12px' }} disabled={loading}>
                  {loading ? 'Sending OTP...' : 'Send 6-Digit OTP →'}
                </button>
              </form>
            ) : (
              <form onSubmit={handleVerifyOtp} style={{ textAlign: 'center' }}>
                <p style={{ fontSize: '0.9rem', color: 'var(--text-muted)', margin: '0 0 12px' }}>
                  Enter the code sent to <strong>{otpMobile}</strong>
                </p>
                {otpCode && (
                  <div style={{ background: 'rgba(99, 102, 241, 0.2)', padding: '6px 12px', borderRadius: '6px', fontSize: '0.85rem', color: '#c7d2fe', display: 'inline-block', marginBottom: '14px' }}>
                    Test OTP: <strong>{otpCode}</strong>
                  </div>
                )}
                <div>
                  <input
                    type="text"
                    maxLength={6}
                    className="otp-digit-input"
                    value={otpInput}
                    onChange={(e) => setOtpInput(e.target.value)}
                    required
                  />
                </div>
                <div style={{ display: 'flex', gap: '10px', marginTop: '14px' }}>
                  <button type="button" className="btn btn-secondary btn-sm" onClick={() => setOtpSent(false)}>
                    Change Number
                  </button>
                  <button type="submit" className="btn btn-sm" disabled={loading || otpInput.length < 6}>
                    {loading ? 'Verifying...' : 'Verify & Log In ✓'}
                  </button>
                </div>
              </form>
            )}
          </div>
        )}

        {/* MODE 3: REGISTRATION */}
        {mode === 'register' && (
          <form onSubmit={handleRegister}>
            <div className="form-group">
              <label>Full Name *</label>
              <input
                type="text"
                className="form-control"
                required
                placeholder="Enter Full Name"
                value={regForm.name}
                onChange={(e) => setRegForm({ ...regForm, name: e.target.value })}
              />
            </div>

            <div className="form-row">
              <div className="form-group">
                <label>Email *</label>
                <input
                  type="email"
                  className="form-control"
                  required
                  placeholder="Enter Email Address"
                  value={regForm.email}
                  onChange={(e) => setRegForm({ ...regForm, email: e.target.value })}
                />
              </div>
              <div className="form-group">
                <label>Mobile Number *</label>
                <input
                  type="tel"
                  className="form-control"
                  required
                  placeholder="Enter Mobile Number"
                  value={regForm.mobile}
                  onChange={(e) => setRegForm({ ...regForm, mobile: e.target.value })}
                />
              </div>
            </div>

            <div className="form-group">
              <label>Password (min. 6 characters) *</label>
              <input
                type="password"
                className="form-control"
                required
                minLength={6}
                placeholder="••••••••"
                value={regForm.password}
                onChange={(e) => setRegForm({ ...regForm, password: e.target.value })}
              />
            </div>

            <div className="form-group">
              <label>Driving Licence Number (Optional, for self-drive)</label>
              <input
                type="text"
                className="form-control"
                placeholder="GJ01-2022-004321"
                value={regForm.driving_licence_no}
                onChange={(e) => setRegForm({ ...regForm, driving_licence_no: e.target.value })}
              />
            </div>

            <button className="btn" style={{ marginTop: '12px' }} disabled={loading}>
              {loading ? 'Creating Account...' : 'Complete Registration →'}
            </button>
          </form>
        )}
      </div>
    </div>
  )
}
