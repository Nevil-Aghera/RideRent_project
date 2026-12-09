import React, { useState, useEffect } from 'react'

const API_BASE = 'http://127.0.0.1:8000/api'

export default function AdminPanel({
  currentUser,
  onLogout,
  onOpenDiagnostics,
  cities,
}) {
  const [activeModule, setActiveModule] = useState('dashboard')
  const [toast, setToast] = useState(null)

  // 1. Dashboard State
  const [stats, setStats] = useState(null)
  const [statsLoading, setStatsLoading] = useState(false)

  // 2. Vehicles State
  const [vehicles, setVehicles] = useState([])
  const [vehiclesLoading, setVehiclesLoading] = useState(false)
  const [vehicleFilterType, setVehicleFilterType] = useState('all')
  const [showAddVehicleModal, setShowAddVehicleModal] = useState(false)
  const [editingVehicle, setEditingVehicle] = useState(null)
  const [vehicleForm, setVehicleForm] = useState({
    name: '',
    type: 'car',
    brand: '',
    model: '2024',
    year: 2024,
    registration_number: '',
    price_per_day: '',
    rate_per_hour: '',
    km_limit_per_hour: 12,
    extra_km_charge: 12.0,
    security_deposit: 3000.0,
    driver_available: true,
    driver_charge_per_hour: 150.0,
    fuel_type: 'Petrol',
    seating_capacity: 5,
    transmission: 'Manual',
    city_id: 1,
    image_url: '',
    status: 'available',
  })
  const [vehicleSubmitting, setVehicleSubmitting] = useState(false)

  // 3. Bookings State
  const [bookings, setBookings] = useState([])
  const [bookingsLoading, setBookingsLoading] = useState(false)
  const [bookingFilterStatus, setBookingFilterStatus] = useState('all')
  const [bookingSearch, setBookingSearch] = useState('')

  // 4. Owner Decision Modal
  const [ownerRejectModal, setOwnerRejectModal] = useState(null)
  const [rejectionReasonInput, setRejectionReasonInput] = useState('')
  const [ownerSubmitting, setOwnerSubmitting] = useState(false)

  // 5. Customers State
  const [customers, setCustomers] = useState([])
  const [customersLoading, setCustomersLoading] = useState(false)

  // 6. Employees State
  const [employees, setEmployees] = useState([])
  const [employeesLoading, setEmployeesLoading] = useState(false)
  const [showAddEmployeeModal, setShowAddEmployeeModal] = useState(false)
  const [employeeForm, setEmployeeForm] = useState({
    name: '',
    mobile: '',
    email: '',
    role: 'driver',
    licence_no: '',
    city_id: 1,
    status: 'active',
  })
  const [assignModalBooking, setAssignModalBooking] = useState(null)
  const [assignmentForm, setAssignmentForm] = useState({
    employee_id: '',
    task: 'driver',
    notes: '',
  })

  // 7. Documents State
  const [documents, setDocuments] = useState([])
  const [documentsLoading, setDocumentsLoading] = useState(false)
  const [docRejectModal, setDocRejectModal] = useState(null)
  const [docRejectReason, setDocRejectReason] = useState('')

  // 8. Payments State
  const [payments, setPayments] = useState([])
  const [paymentsLoading, setPaymentsLoading] = useState(false)

  // 9. Pickup & Return Modal State
  const [pickupModalBooking, setPickupModalBooking] = useState(null)
  const [pickupNotes, setPickupNotes] = useState('Vehicle inspected and handed over with full fuel tank.')
  const [returnModalBooking, setReturnModalBooking] = useState(null)
  const [returnForm, setReturnForm] = useState({
    extra_km_driven: 0,
    other_charges: 0,
    return_notes: 'Vehicle returned in good condition. Full fuel verified.',
  })

  // 10. Reports State
  const [revenueData, setRevenueData] = useState(null)
  const [utilisationData, setUtilisationData] = useState([])

  // 11. Settings State
  const [settings, setSettings] = useState({})
  const [settingsLoading, setSettingsLoading] = useState(false)
  const [settingsSaving, setSettingsSaving] = useState(false)

  const showToast = (type, message) => {
    setToast({ type, message })
    setTimeout(() => setToast(null), 5000)
  }

  // --- API Loaders ---
  const fetchDashboardStats = async () => {
    setStatsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/reports/dashboard-stats`)
      const data = await res.json()
      if (data.success) setStats(data.data)
    } catch (err) {
      console.error('Failed to load dashboard stats:', err)
    } finally {
      setStatsLoading(false)
    }
  }

  const fetchVehicles = async () => {
    setVehiclesLoading(true)
    try {
      const res = await fetch(`${API_BASE}/vehicles`)
      const data = await res.json()
      if (data.success) setVehicles(data.data || [])
    } catch (err) {
      console.error('Failed to load vehicles:', err)
    } finally {
      setVehiclesLoading(false)
    }
  }

  const fetchBookings = async () => {
    setBookingsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/bookings`)
      const data = await res.json()
      if (data.success) setBookings(data.data || [])
    } catch (err) {
      console.error('Failed to load bookings:', err)
    } finally {
      setBookingsLoading(false)
    }
  }

  const fetchCustomers = async () => {
    setCustomersLoading(true)
    try {
      const res = await fetch(`${API_BASE}/customers`)
      const data = await res.json()
      if (data.success) setCustomers(data.data || [])
    } catch (err) {
      console.error('Failed to load customers:', err)
    } finally {
      setCustomersLoading(false)
    }
  }

  const fetchEmployees = async () => {
    setEmployeesLoading(true)
    try {
      const res = await fetch(`${API_BASE}/employees`)
      const data = await res.json()
      if (data.success) setEmployees(data.data || [])
    } catch (err) {
      console.error('Failed to load employees:', err)
    } finally {
      setEmployeesLoading(false)
    }
  }

  const fetchDocuments = async () => {
    setDocumentsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/documents`)
      const data = await res.json()
      if (data.success) setDocuments(data.data || [])
    } catch (err) {
      console.error('Failed to load documents:', err)
    } finally {
      setDocumentsLoading(false)
    }
  }

  const fetchPayments = async () => {
    setPaymentsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/payments`)
      const data = await res.json()
      if (data.success) setPayments(data.data || [])
    } catch (err) {
      console.error('Failed to load payments:', err)
    } finally {
      setPaymentsLoading(false)
    }
  }

  const fetchReports = async () => {
    try {
      const [revRes, utilRes] = await Promise.all([
        fetch(`${API_BASE}/reports/revenue`),
        fetch(`${API_BASE}/reports/vehicle-utilisation`),
      ])
      const revData = await revRes.json()
      const utilData = await utilRes.json()
      if (revData.success) setRevenueData(revData.data)
      if (utilData.success) setUtilisationData(utilData.data)
    } catch (err) {
      console.error('Failed to load reports:', err)
    }
  }

  const fetchSettings = async () => {
    setSettingsLoading(true)
    try {
      const res = await fetch(`${API_BASE}/settings`)
      const data = await res.json()
      if (data.success) setSettings(data.data || {})
    } catch (err) {
      console.error('Failed to load settings:', err)
    } finally {
      setSettingsLoading(false)
    }
  }

  // Load appropriate data when module changes
  useEffect(() => {
    if (activeModule === 'dashboard') {
      fetchDashboardStats()
      fetchBookings()
    } else if (activeModule === 'vehicles') {
      fetchVehicles()
    } else if (activeModule === 'bookings' || activeModule === 'owner-approval') {
      fetchBookings()
    } else if (activeModule === 'customers') {
      fetchCustomers()
    } else if (activeModule === 'employees') {
      fetchEmployees()
      fetchBookings()
    } else if (activeModule === 'documents') {
      fetchDocuments()
    } else if (activeModule === 'payments') {
      fetchPayments()
    } else if (activeModule === 'pickup-return') {
      fetchBookings()
    } else if (activeModule === 'reports') {
      fetchReports()
    } else if (activeModule === 'settings') {
      fetchSettings()
    }
  }, [activeModule])

  // Initial load
  useEffect(() => {
    fetchDashboardStats()
    fetchBookings()
    fetchVehicles()
  }, [])

  // --- Handlers ---

  // Owner Approval / Rejection
  const handleOwnerDecision = async (bookingId, action, rejectionReason = '') => {
    setOwnerSubmitting(true)
    try {
      const res = await fetch(`${API_BASE}/bookings/${bookingId}/owner-decision`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          action,
          rejection_reason: rejectionReason,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', data.message)
        setOwnerRejectModal(null)
        setRejectionReasonInput('')
        fetchBookings()
        fetchDashboardStats()
      } else {
        showToast('error', data.message || 'Action failed.')
      }
    } catch (err) {
      showToast('error', `Error: ${err.message}`)
    } finally {
      setOwnerSubmitting(false)
    }
  }

  // Update Booking Status
  const handleUpdateBookingStatus = async (id, status) => {
    try {
      const res = await fetch(`${API_BASE}/bookings/${id}/status`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ booking_status: status }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', `Booking #${id} status changed to ${status}.`)
        fetchBookings()
        fetchVehicles()
      } else {
        showToast('error', data.message || 'Failed to update status.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Handover / Pickup
  const handleConfirmPickup = async (e) => {
    e.preventDefault()
    if (!pickupModalBooking) return
    try {
      const res = await fetch(`${API_BASE}/bookings/${pickupModalBooking.id}/pickup`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ pickup_notes: pickupNotes }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', 'Vehicle handover confirmed. Rental is now Ongoing!')
        setPickupModalBooking(null)
        fetchBookings()
        fetchVehicles()
      } else {
        showToast('error', data.message || 'Handover failed.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Vehicle Return
  const handleConfirmReturn = async (e) => {
    e.preventDefault()
    if (!returnModalBooking) return
    try {
      const res = await fetch(`${API_BASE}/bookings/${returnModalBooking.id}/return`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(returnForm),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', data.message)
        setReturnModalBooking(null)
        fetchBookings()
        fetchVehicles()
        fetchPayments()
      } else {
        showToast('error', data.message || 'Return failed.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Customer Block / Unblock
  const handleToggleBlockCustomer = async (id) => {
    try {
      const res = await fetch(`${API_BASE}/customers/${id}/toggle-block`, {
        method: 'PATCH',
        headers: { Accept: 'application/json' },
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', data.message)
        fetchCustomers()
      } else {
        showToast('error', data.message || 'Failed to toggle status.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Document Verification
  const handleVerifyDocument = async (id, status, reason = '') => {
    try {
      const res = await fetch(`${API_BASE}/documents/${id}/verify`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ status, reject_reason: reason }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', data.message)
        setDocRejectModal(null)
        setDocRejectReason('')
        fetchDocuments()
      } else {
        showToast('error', data.message || 'Verification failed.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Save Vehicle (Create or Edit)
  const handleSaveVehicle = async (e) => {
    e.preventDefault()
    setVehicleSubmitting(true)
    const url = editingVehicle ? `${API_BASE}/vehicles/${editingVehicle.id}` : `${API_BASE}/vehicles`
    const method = editingVehicle ? 'PUT' : 'POST'
    try {
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          ...vehicleForm,
          price_per_day: parseFloat(vehicleForm.price_per_day),
          rate_per_hour: parseFloat(vehicleForm.rate_per_hour || vehicleForm.price_per_day / 24),
          km_limit_per_hour: parseInt(vehicleForm.km_limit_per_hour, 10),
          extra_km_charge: parseFloat(vehicleForm.extra_km_charge),
          security_deposit: parseFloat(vehicleForm.security_deposit),
          driver_charge_per_hour: parseFloat(vehicleForm.driver_charge_per_hour),
          seating_capacity: parseInt(vehicleForm.seating_capacity, 10),
          city_id: parseInt(vehicleForm.city_id, 10),
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', `Vehicle ${editingVehicle ? 'updated' : 'created'} successfully!`)
        setShowAddVehicleModal(false)
        setEditingVehicle(null)
        fetchVehicles()
      } else {
        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message
        showToast('error', errors || 'Failed to save vehicle.')
      }
    } catch (err) {
      showToast('error', err.message)
    } finally {
      setVehicleSubmitting(false)
    }
  }

  // Toggle Vehicle Status (Available <-> Maintenance)
  const handleToggleVehicleStatus = async (vehicle) => {
    const nextStatus = vehicle.status === 'available' ? 'maintenance' : 'available'
    try {
      const res = await fetch(`${API_BASE}/vehicles/${vehicle.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ status: nextStatus }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', `Status updated to ${nextStatus}.`)
        fetchVehicles()
      } else {
        showToast('error', data.message || 'Failed.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Delete Vehicle
  const handleDeleteVehicle = async (id, name) => {
    if (!window.confirm(`Are you sure you want to delete vehicle "${name}"?`)) return
    try {
      const res = await fetch(`${API_BASE}/vehicles/${id}`, { method: 'DELETE' })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', data.message)
        fetchVehicles()
      } else {
        showToast('error', data.message || 'Cannot delete vehicle.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Add Employee
  const handleAddEmployee = async (e) => {
    e.preventDefault()
    try {
      const res = await fetch(`${API_BASE}/employees`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(employeeForm),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', 'Employee registered successfully.')
        setShowAddEmployeeModal(false)
        setEmployeeForm({
          name: '',
          mobile: '',
          email: '',
          role: 'driver',
          licence_no: '',
          city_id: 1,
          status: 'active',
        })
        fetchEmployees()
      } else {
        const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message
        showToast('error', errors || 'Failed to add employee.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Assign Employee to Booking
  const handleAssignEmployee = async (e) => {
    e.preventDefault()
    if (!assignModalBooking) return
    try {
      const res = await fetch(`${API_BASE}/employees/assignments`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          booking_id: assignModalBooking.id,
          employee_id: parseInt(assignmentForm.employee_id, 10),
          task: assignmentForm.task,
          notes: assignmentForm.notes,
        }),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', 'Employee assigned to booking duty.')
        setAssignModalBooking(null)
        fetchBookings()
      } else {
        showToast('error', data.message || 'Assignment failed.')
      }
    } catch (err) {
      showToast('error', err.message)
    }
  }

  // Save Settings
  const handleSaveSettings = async (e) => {
    e.preventDefault()
    setSettingsSaving(true)
    try {
      const res = await fetch(`${API_BASE}/settings`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(settings),
      })
      const data = await res.json()
      if (res.ok && data.success) {
        showToast('success', 'Settings updated successfully.')
      } else {
        showToast('error', data.message || 'Failed to update settings.')
      }
    } catch (err) {
      showToast('error', err.message)
    } finally {
      setSettingsSaving(false)
    }
  }

  // Filter Bookings
  const filteredBookings = bookings.filter((b) => {
    if (bookingFilterStatus !== 'all' && b.booking_status !== bookingFilterStatus) return false
    if (bookingSearch.trim()) {
      const q = bookingSearch.toLowerCase()
      const match =
        (b.booking_code && b.booking_code.toLowerCase().includes(q)) ||
        (b.user && b.user.name.toLowerCase().includes(q)) ||
        (b.vehicle && b.vehicle.name.toLowerCase().includes(q))
      if (!match) return false
    }
    return true
  })

  const pendingBookings = bookings.filter((b) => b.booking_status === 'pending')

  return (
    <div className="admin-wrapper">
      {/* Toast Notification */}
      {toast && (
        <div className={`toast toast-${toast.type}`} style={{ position: 'fixed', top: '20px', right: '20px', zIndex: 9999 }}>
          <span>{toast.message}</span>
          <button className="modal-close" onClick={() => setToast(null)}>&times;</button>
        </div>
      )}

      {/* Admin Sidebar Navigation */}
      <aside className="admin-sidebar">
        <div className="admin-sidebar-header">Main Modules</div>
        <button
          className={`sidebar-btn ${activeModule === 'dashboard' ? 'active' : ''}`}
          onClick={() => setActiveModule('dashboard')}
        >
          <span>📊</span> Dashboard
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'owner-approval' ? 'active' : ''}`}
          onClick={() => setActiveModule('owner-approval')}
        >
          <span>🛡️</span> Owner Approvals
          {pendingBookings.length > 0 && (
            <span className="sidebar-count" style={{ background: '#ef4444', color: '#fff' }}>
              {pendingBookings.length}
            </span>
          )}
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'vehicles' ? 'active' : ''}`}
          onClick={() => setActiveModule('vehicles')}
        >
          <span>🚗</span> Vehicle Fleet
          <span className="sidebar-count">{vehicles.length}</span>
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'bookings' ? 'active' : ''}`}
          onClick={() => setActiveModule('bookings')}
        >
          <span>📋</span> All Bookings
          <span className="sidebar-count">{bookings.length}</span>
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'pickup-return' ? 'active' : ''}`}
          onClick={() => setActiveModule('pickup-return')}
        >
          <span>🔄</span> Pickup &amp; Return
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'customers' ? 'active' : ''}`}
          onClick={() => setActiveModule('customers')}
        >
          <span>👥</span> Customers
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'employees' ? 'active' : ''}`}
          onClick={() => setActiveModule('employees')}
        >
          <span>🧑‍✈️</span> Employees &amp; Staff
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'documents' ? 'active' : ''}`}
          onClick={() => setActiveModule('documents')}
        >
          <span>📄</span> Document Verification
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'payments' ? 'active' : ''}`}
          onClick={() => setActiveModule('payments')}
        >
          <span>💳</span> Payments &amp; Deposits
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'reports' ? 'active' : ''}`}
          onClick={() => setActiveModule('reports')}
        >
          <span>📈</span> Reports &amp; Analytics
        </button>

        <button
          className={`sidebar-btn ${activeModule === 'settings' ? 'active' : ''}`}
          onClick={() => setActiveModule('settings')}
        >
          <span>⚙️</span> System Settings
        </button>

        <div className="admin-sidebar-header" style={{ marginTop: '16px' }}>Tools &amp; Session</div>
        <button className="sidebar-btn" onClick={onOpenDiagnostics}>
          <span>⚡</span> Diagnostics
        </button>
        <button className="sidebar-btn" onClick={onLogout} style={{ color: '#f87171' }}>
          <span>🚪</span> Logout Admin
        </button>
      </aside>

      {/* Main Content Area */}
      <main className="admin-main-content">
        {/* ===================================================
            MODULE 1: DASHBOARD
            =================================================== */}
        {activeModule === 'dashboard' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Executive Dashboard</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Live metrics directly connected to your MySQL database (riderent)
                </p>
              </div>

              {pendingBookings.length > 0 && (
                <button
                  className="btn"
                  style={{ width: 'auto', background: '#ef4444' }}
                  onClick={() => setActiveModule('owner-approval')}
                >
                  ⚠️ Review {pendingBookings.length} Pending Booking{pendingBookings.length > 1 ? 's' : ''} →
                </button>
              )}
            </div>

            {/* KPI Cards Grid */}
            {stats && (
              <div className="kpi-grid">
                <div className="kpi-card">
                  <div className="kpi-label">Total Revenue</div>
                  <div className="kpi-value" style={{ color: '#34d399' }}>
                    ₹{stats.financials.total_revenue.toLocaleString('en-IN')}
                  </div>
                  <div className="kpi-sub">Deposits held: ₹{stats.financials.deposits_held}</div>
                </div>

                <div className="kpi-card">
                  <div className="kpi-label">Total Fleet</div>
                  <div className="kpi-value">{stats.counts.total_vehicles}</div>
                  <div className="kpi-sub">
                    🚗 {stats.counts.cars} Cars • 🏍️ {stats.counts.bikes} Bikes
                  </div>
                </div>

                <div className="kpi-card">
                  <div className="kpi-label">Available Today</div>
                  <div className="kpi-value" style={{ color: '#38bdf8' }}>
                    {stats.counts.available_vehicles}
                  </div>
                  <div className="kpi-sub">
                    {stats.counts.booked_vehicles} booked • {stats.counts.maintenance_vehicles} in maintenance
                  </div>
                </div>

                <div className="kpi-card">
                  <div className="kpi-label">Pending Approvals</div>
                  <div className="kpi-value" style={{ color: stats.counts.pending_bookings > 0 ? '#fbbf24' : '#fff' }}>
                    {stats.counts.pending_bookings}
                  </div>
                  <div className="kpi-sub">Require Owner Decision</div>
                </div>

                <div className="kpi-card">
                  <div className="kpi-label">Active / Ongoing</div>
                  <div className="kpi-value" style={{ color: '#a78bfa' }}>
                    {stats.counts.ongoing_rentals}
                  </div>
                  <div className="kpi-sub">{stats.counts.confirmed_bookings} upcoming confirmed</div>
                </div>

                <div className="kpi-card">
                  <div className="kpi-label">Customers</div>
                  <div className="kpi-value">{stats.counts.customers}</div>
                  <div className="kpi-sub">Staff: {stats.counts.employees} employees</div>
                </div>
              </div>
            )}

            {/* Recent Bookings Table */}
            <div className="admin-card">
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '14px' }}>
                <h3 style={{ margin: 0, fontSize: '1.2rem' }}>Recent Booking Activity</h3>
                <button
                  className="btn btn-secondary btn-sm"
                  onClick={() => setActiveModule('bookings')}
                >
                  View All ({bookings.length}) →
                </button>
              </div>

              {bookingsLoading ? (
                <div className="empty-state">Loading booking records...</div>
              ) : bookings.length === 0 ? (
                <div className="empty-state">No bookings recorded yet.</div>
              ) : (
                <div className="table-responsive">
                  <table className="data-table">
                    <thead>
                      <tr>
                        <th>Code</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Dates</th>
                        <th>Plan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      {bookings.slice(0, 5).map((b) => (
                        <tr key={b.id}>
                          <td><strong>{b.booking_code || `RR-${b.id}`}</strong></td>
                          <td>{b.user?.name || 'Customer'}</td>
                          <td>{b.vehicle?.name || 'Vehicle'}</td>
                          <td>
                            {b.start_datetime ? new Date(b.start_datetime).toLocaleDateString() : b.start_date}
                          </td>
                          <td>{b.drive_type === 'with_driver' ? '🧑‍✈️ With Driver' : '👤 Self-Drive'}</td>
                          <td style={{ color: '#34d399', fontWeight: 600 }}>
                            ₹{Number(b.total_amount || b.total_price || 0).toFixed(2)}
                          </td>
                          <td>
                            <span className={`status-badge status-${b.booking_status}`}>
                              {b.booking_status}
                            </span>
                          </td>
                          <td>
                            <span className={`status-badge status-${b.payment_status === 'paid' ? 'confirmed' : 'pending'}`}>
                              {b.payment_status}
                            </span>
                          </td>
                          <td>
                            {b.booking_status === 'pending' ? (
                              <button
                                className="btn-approve"
                                onClick={() => setActiveModule('owner-approval')}
                              >
                                Review
                              </button>
                            ) : (
                              <span style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>Logged</span>
                            )}
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}
            </div>
          </div>
        )}

        {/* ===================================================
            MODULE 2: OWNER APPROVAL & REJECTION
            =================================================== */}
        {activeModule === 'owner-approval' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">🛡️ Owner Approval &amp; Decision Workflow</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Permission-controlled approval system. Review customer details, licence validity, and dates before approval or rejection.
                </p>
              </div>
            </div>

            <h3 style={{ margin: '0 0 14px', fontSize: '1.2rem', color: '#fbbf24' }}>
              Pending Owner Decision ({pendingBookings.length})
            </h3>

            {pendingBookings.length === 0 ? (
              <div className="admin-card empty-state" style={{ padding: '40px' }}>
                <div className="card-icon">✓</div>
                <h3>All Caught Up!</h3>
                <p>No bookings are currently pending owner approval.</p>
              </div>
            ) : (
              <div style={{ display: 'flex', flexDirection: 'column', gap: '16px', marginBottom: '30px' }}>
                {pendingBookings.map((b) => (
                  <div key={b.id} className="admin-card" style={{ borderLeft: '4px solid #fbbf24', padding: '20px' }}>
                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', flexWrap: 'wrap', gap: '12px' }}>
                      <div>
                        <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
                          <span style={{ fontSize: '1.25rem', fontWeight: 800, color: '#38bdf8' }}>
                            {b.booking_code || `RR-${b.id}`}
                          </span>
                          <span className="status-badge status-pending">Pending Owner Review</span>
                          <span className="rate-badge-item">
                            {b.drive_type === 'with_driver' ? '🧑‍✈️ Chauffeur Requested' : '👤 Self-Drive'}
                          </span>
                        </div>
                        <h4 style={{ margin: '8px 0 4px', fontSize: '1.2rem' }}>
                          Customer: {b.user?.name} (Mobile: {b.user?.mobile || b.user?.phone || 'N/A'} • {b.user?.email})
                        </h4>
                        <p style={{ margin: 0, fontSize: '0.88rem', color: 'var(--text-muted)' }}>
                          Vehicle Requested: <strong>{b.vehicle?.name}</strong> ({b.vehicle?.registration_number}) • City: {b.city?.name || 'Ahmedabad'}
                        </p>
                      </div>

                      <div style={{ textAlign: 'right' }}>
                        <div style={{ fontSize: '1.6rem', fontWeight: 800, color: '#34d399' }}>
                          ₹{Number(b.total_amount || b.total_price || 0).toFixed(2)}
                        </div>
                        <span style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                          {b.total_hours || (b.total_days * 24)} Hours ({b.total_days} Days)
                        </span>
                      </div>
                    </div>

                    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(200px, 1fr))', gap: '12px', background: 'rgba(0,0,0,0.25)', padding: '12px', borderRadius: '8px', margin: '14px 0', fontSize: '0.85rem' }}>
                      <div>📍 Pickup: <strong>{b.pickup_location}</strong></div>
                      <div>🏁 Drop-off: <strong>{b.drop_location}</strong></div>
                      <div>📅 Start: <strong>{b.start_datetime ? new Date(b.start_datetime).toLocaleString() : b.start_date}</strong></div>
                      <div>📅 Return: <strong>{b.end_datetime ? new Date(b.end_datetime).toLocaleString() : b.end_date}</strong></div>
                      <div>🛡️ Security Deposit: <strong>₹{Number(b.deposit_amount || 0).toFixed(2)}</strong></div>
                      <div>📲 OTP Verification: <strong>{b.otp_verified ? '✓ Verified' : 'Pending'}</strong></div>
                    </div>

                    {/* Owner Action Buttons */}
                    <div className="owner-action-box">
                      <span style={{ fontSize: '0.9rem', color: '#fde68a' }}>
                        Owner Approval Required: Approving confirms vehicle reservation. Rejecting requires a mandatory reason.
                      </span>

                      <div style={{ display: 'flex', gap: '10px' }}>
                        <button
                          className="btn-approve"
                          style={{ padding: '8px 18px', fontSize: '0.9rem' }}
                          disabled={ownerSubmitting}
                          onClick={() => handleOwnerDecision(b.id, 'approved')}
                        >
                          ✓ Approve Booking
                        </button>
                        <button
                          className="btn-reject"
                          style={{ padding: '8px 18px', fontSize: '0.9rem' }}
                          disabled={ownerSubmitting}
                          onClick={() => {
                            setOwnerRejectModal(b)
                            setRejectionReasonInput('')
                          }}
                        >
                          ✕ Reject Booking
                        </button>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            )}

            {/* Decided Bookings History */}
            <h3 style={{ margin: '24px 0 14px', fontSize: '1.2rem' }}>Decision History &amp; Rejection Records</h3>
            <div className="table-responsive">
              <table className="data-table">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Decision Status</th>
                    <th>Owner Rejection Reason</th>
                    <th>Dates</th>
                  </tr>
                </thead>
                <tbody>
                  {bookings.filter((b) => ['approved', 'rejected', 'confirmed'].includes(b.booking_status)).map((b) => (
                    <tr key={b.id}>
                      <td><strong>{b.booking_code || `RR-${b.id}`}</strong></td>
                      <td>{b.user?.name}</td>
                      <td>{b.vehicle?.name}</td>
                      <td>
                        <span className={`status-badge status-${b.booking_status}`}>
                          {b.booking_status}
                        </span>
                      </td>
                      <td>
                        {b.rejection_reason ? (
                          <span style={{ color: '#f87171' }}>⚠️ {b.rejection_reason}</span>
                        ) : (
                          <span style={{ color: '#34d399' }}>✓ Approved by Owner</span>
                        )}
                      </td>
                      <td>{b.start_date} to {b.end_date}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {/* ===================================================
            MODULE 3: VEHICLE FLEET MANAGEMENT
            =================================================== */}
        {activeModule === 'vehicles' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Vehicle Fleet Management</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Manage rates per hour, km limits, extra distance charges, and driver options
                </p>
              </div>

              <button
                className="btn"
                style={{ width: 'auto' }}
                onClick={() => {
                  setEditingVehicle(null)
                  setVehicleForm({
                    name: '',
                    type: 'car',
                    brand: '',
                    model: '2024',
                    year: 2024,
                    registration_number: '',
                    price_per_day: '',
                    rate_per_hour: '',
                    km_limit_per_hour: 12,
                    extra_km_charge: 12.0,
                    security_deposit: 3000.0,
                    driver_available: true,
                    driver_charge_per_hour: 150.0,
                    fuel_type: 'Petrol',
                    seating_capacity: 5,
                    transmission: 'Manual',
                    city_id: 1,
                    image_url: '',
                    status: 'available',
                  })
                  setShowAddVehicleModal(true)
                }}
              >
                + Add New Vehicle
              </button>
            </div>

            {/* Filter buttons */}
            <div style={{ display: 'flex', gap: '10px', marginBottom: '20px' }}>
              <button
                className={`filter-chip ${vehicleFilterType === 'all' ? 'active' : ''}`}
                onClick={() => setVehicleFilterType('all')}
              >
                All Fleet ({vehicles.length})
              </button>
              <button
                className={`filter-chip ${vehicleFilterType === 'car' ? 'active' : ''}`}
                onClick={() => setVehicleFilterType('car')}
              >
                Cars ({vehicles.filter(v => v.type === 'car').length})
              </button>
              <button
                className={`filter-chip ${vehicleFilterType === 'bike' ? 'active' : ''}`}
                onClick={() => setVehicleFilterType('bike')}
              >
                Bikes ({vehicles.filter(v => v.type === 'bike').length})
              </button>
            </div>

            {vehiclesLoading ? (
              <div className="empty-state">Loading vehicle fleet...</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Image</th>
                      <th>Vehicle &amp; Brand</th>
                      <th>Type</th>
                      <th>Reg. Number</th>
                      <th>Rate / Hour</th>
                      <th>Rate / Day</th>
                      <th>Free Km / Hr</th>
                      <th>Deposit</th>
                      <th>Driver</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {vehicles
                      .filter((v) => vehicleFilterType === 'all' || v.type === vehicleFilterType)
                      .map((v) => (
                        <tr key={v.id}>
                          <td>
                            <img
                              src={v.image_url || 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'}
                              alt={v.name}
                              style={{ width: '50px', height: '36px', objectFit: 'cover', borderRadius: '4px' }}
                            />
                          </td>
                          <td>
                            <strong>{v.name}</strong>
                            <div style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                              {v.brand} ({v.model || v.year})
                            </div>
                          </td>
                          <td>
                            <span className={`vehicle-badge ${v.type === 'car' ? 'badge-car' : 'badge-bike'}`}>
                              {v.type}
                            </span>
                          </td>
                          <td><code>{v.registration_number}</code></td>
                          <td style={{ color: '#38bdf8', fontWeight: 600 }}>₹{v.rate_per_hour || Math.round(v.price_per_day / 24)}/hr</td>
                          <td style={{ color: '#34d399', fontWeight: 600 }}>₹{v.price_per_day}/day</td>
                          <td>{v.km_limit_per_hour || 10} km</td>
                          <td>₹{v.security_deposit || 2000}</td>
                          <td>{v.driver_available ? `Yes (₹${v.driver_charge_per_hour || 150}/hr)` : 'No'}</td>
                          <td>
                            <span className={`status-badge status-${v.status}`}>
                              {v.status}
                            </span>
                          </td>
                          <td>
                            <div className="action-btns">
                              <button
                                className="btn-approve"
                                title="Toggle Maintenance"
                                onClick={() => handleToggleVehicleStatus(v)}
                              >
                                {v.status === 'available' ? '🔧 Maint' : '✓ Activate'}
                              </button>
                              <button
                                className="btn-delete"
                                onClick={() => {
                                  setEditingVehicle(v)
                                  setVehicleForm({ ...v })
                                  setShowAddVehicleModal(true)
                                }}
                              >
                                Edit
                              </button>
                              <button
                                className="btn-delete"
                                onClick={() => handleDeleteVehicle(v.id, v.name)}
                              >
                                Del
                              </button>
                            </div>
                          </td>
                        </tr>
                      ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* ===================================================
            MODULE 4: BOOKING MANAGEMENT
            =================================================== */}
        {activeModule === 'bookings' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Booking Management</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Complete booking lifecycle: Pending → Approved → Confirmed → Ongoing → Completed
                </p>
              </div>

              <div style={{ display: 'flex', gap: '10px' }}>
                <input
                  type="text"
                  className="form-control"
                  style={{ width: '220px', padding: '6px 12px' }}
                  placeholder="🔍 Search booking/customer..."
                  value={bookingSearch}
                  onChange={(e) => setBookingSearch(e.target.value)}
                />

                <select
                  className="form-control"
                  style={{ width: '160px', padding: '6px 10px' }}
                  value={bookingFilterStatus}
                  onChange={(e) => setBookingFilterStatus(e.target.value)}
                >
                  <option value="all">All Statuses ({bookings.length})</option>
                  <option value="pending">Pending ({bookings.filter(b => b.booking_status === 'pending').length})</option>
                  <option value="approved">Approved</option>
                  <option value="confirmed">Confirmed</option>
                  <option value="ongoing">Ongoing</option>
                  <option value="completed">Completed</option>
                  <option value="cancelled">Cancelled</option>
                  <option value="rejected">Rejected</option>
                </select>
              </div>
            </div>

            {bookingsLoading ? (
              <div className="empty-state">Loading bookings...</div>
            ) : filteredBookings.length === 0 ? (
              <div className="empty-state">No bookings match the selected criteria.</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Code</th>
                      <th>Customer Details</th>
                      <th>Vehicle</th>
                      <th>Rental Period</th>
                      <th>Locations</th>
                      <th>Amount</th>
                      <th>Status</th>
                      <th>Payment</th>
                      <th>Lifecycle Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredBookings.map((b) => (
                      <tr key={b.id}>
                        <td><strong>{b.booking_code || `RR-${b.id}`}</strong></td>
                        <td>
                          <strong>{b.user?.name}</strong>
                          <div style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                            {b.user?.mobile || b.user?.phone} • {b.user?.email}
                          </div>
                        </td>
                        <td>
                          {b.vehicle?.name}
                          <div style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                            {b.drive_type === 'with_driver' ? '🧑‍✈️ With Driver' : '👤 Self-Drive'}
                          </div>
                        </td>
                        <td>
                          {b.start_datetime ? new Date(b.start_datetime).toLocaleDateString() : b.start_date}
                          <br />
                          <small style={{ color: 'var(--text-muted)' }}>
                            {b.total_hours || (b.total_days * 24)}h ({b.total_days}d)
                          </small>
                        </td>
                        <td>
                          <small>{b.pickup_location}</small>
                        </td>
                        <td style={{ color: '#34d399', fontWeight: 600 }}>
                          ₹{Number(b.total_amount || b.total_price || 0).toFixed(2)}
                        </td>
                        <td>
                          <span className={`status-badge status-${b.booking_status}`}>
                            {b.booking_status}
                          </span>
                        </td>
                        <td>
                          <span className={`status-badge status-${b.payment_status === 'paid' ? 'confirmed' : 'pending'}`}>
                            {b.payment_status}
                          </span>
                        </td>
                        <td>
                          <div className="action-btns" style={{ flexWrap: 'wrap' }}>
                            {b.booking_status === 'confirmed' && (
                              <button
                                className="btn-approve"
                                onClick={() => setPickupModalBooking(b)}
                              >
                                Handover
                              </button>
                            )}

                            {b.booking_status === 'ongoing' && (
                              <button
                                className="btn-approve"
                                style={{ background: '#3b82f6', borderColor: '#60a5fa', color: '#fff' }}
                                onClick={() => {
                                  setReturnModalBooking(b)
                                  setReturnForm({
                                    extra_km_driven: 0,
                                    other_charges: 0,
                                    return_notes: 'Vehicle returned in good condition. Full fuel verified.',
                                  })
                                }}
                              >
                                Return
                              </button>
                            )}

                            <button
                              className="btn-delete"
                              onClick={() => setAssignModalBooking(b)}
                            >
                              Staff Duty
                            </button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* ===================================================
            MODULE 5: PICKUP & RETURN MANAGEMENT
            =================================================== */}
        {activeModule === 'pickup-return' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Pickup &amp; Return Handover Center</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Record vehicle condition, starting &amp; ending odometer readings, extra distance charges, and security deposit refunds
                </p>
              </div>
            </div>

            <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '20px', marginBottom: '24px' }}>
              {/* Ready for Pickup Card */}
              <div className="admin-card">
                <h3 style={{ margin: '0 0 12px', fontSize: '1.2rem', color: '#38bdf8' }}>
                  Ready for Pickup Handover ({bookings.filter(b => b.booking_status === 'confirmed').length})
                </h3>
                {bookings.filter(b => b.booking_status === 'confirmed').length === 0 ? (
                  <div className="empty-state">No bookings waiting for handover.</div>
                ) : (
                  bookings.filter(b => b.booking_status === 'confirmed').map(b => (
                    <div key={b.id} style={{ background: 'rgba(0,0,0,0.3)', padding: '14px', borderRadius: '10px', marginBottom: '10px', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                      <div>
                        <strong>{b.booking_code}</strong> — {b.vehicle?.name}
                        <div style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                          Customer: {b.user?.name} ({b.user?.mobile || b.user?.phone})
                        </div>
                      </div>
                      <button className="btn-approve" onClick={() => setPickupModalBooking(b)}>
                        Handover Vehicle →
                      </button>
                    </div>
                  ))
                )}
              </div>

              {/* Ongoing Rentals awaiting Return */}
              <div className="admin-card">
                <h3 style={{ margin: '0 0 12px', fontSize: '1.2rem', color: '#34d399' }}>
                  Ongoing Rentals Awaiting Return ({bookings.filter(b => b.booking_status === 'ongoing').length})
                </h3>
                {bookings.filter(b => b.booking_status === 'ongoing').length === 0 ? (
                  <div className="empty-state">No ongoing rentals currently out on the road.</div>
                ) : (
                  bookings.filter(b => b.booking_status === 'ongoing').map(b => (
                    <div key={b.id} style={{ background: 'rgba(0,0,0,0.3)', padding: '14px', borderRadius: '10px', marginBottom: '10px', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                      <div>
                        <strong>{b.booking_code}</strong> — {b.vehicle?.name}
                        <div style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                          Plan: {b.drive_type} • Deposit: ₹{b.deposit_amount || 0}
                        </div>
                      </div>
                      <button
                        className="btn-approve"
                        style={{ background: '#3b82f6', borderColor: '#60a5fa', color: '#fff' }}
                        onClick={() => {
                          setReturnModalBooking(b)
                          setReturnForm({
                            extra_km_driven: 0,
                            other_charges: 0,
                            return_notes: 'Vehicle returned in good condition. Full fuel verified.',
                          })
                        }}
                      >
                        Receive Return &amp; Refund →
                      </button>
                    </div>
                  ))
                )}
              </div>
            </div>
          </div>
        )}

        {/* ===================================================
            MODULE 6: CUSTOMER MANAGEMENT
            =================================================== */}
        {activeModule === 'customers' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Customer Management</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Customer profiles, total reservations, and access control (block/unblock)
                </p>
              </div>
            </div>

            {customersLoading ? (
              <div className="empty-state">Loading customer records...</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Customer Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                      <th>Driving Licence No</th>
                      <th>Total Bookings</th>
                      <th>Account Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {customers.map((c) => (
                      <tr key={c.id}>
                        <td><strong>{c.name}</strong></td>
                        <td>{c.email}</td>
                        <td>{c.mobile || c.phone || 'N/A'}</td>
                        <td><code>{c.driving_licence_no || 'Not on file'}</code></td>
                        <td>
                          <span className="badge" style={{ margin: 0 }}>
                            {c.bookings_count || (c.bookings ? c.bookings.length : 0)} Bookings
                          </span>
                        </td>
                        <td>
                          <span className={`status-badge status-${c.status === 'active' ? 'available' : 'cancelled'}`}>
                            {c.status}
                          </span>
                        </td>
                        <td>
                          <button
                            className={c.status === 'active' ? 'btn-reject' : 'btn-approve'}
                            onClick={() => handleToggleBlockCustomer(c.id)}
                          >
                            {c.status === 'active' ? '🚫 Block' : '✓ Unblock'}
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* ===================================================
            MODULE 7: EMPLOYEE & STAFF MANAGEMENT
            =================================================== */}
        {activeModule === 'employees' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Staff &amp; Driver Management</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Manage drivers, counter staff, and managers; assign duty for pickups, returns, and chauffeur duties
                </p>
              </div>

              <button
                className="btn"
                style={{ width: 'auto' }}
                onClick={() => setShowAddEmployeeModal(true)}
              >
                + Register Employee
              </button>
            </div>

            {employeesLoading ? (
              <div className="empty-state">Loading staff directory...</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Role</th>
                      <th>Mobile</th>
                      <th>Licence No (Drivers)</th>
                      <th>Base City</th>
                      <th>Status</th>
                      <th>Current Assignments</th>
                    </tr>
                  </thead>
                  <tbody>
                    {employees.map((emp) => (
                      <tr key={emp.id}>
                        <td><strong>{emp.name}</strong></td>
                        <td>
                          <span className="badge" style={{ margin: 0, textTransform: 'capitalize' }}>
                            {emp.role === 'driver' ? '🧑‍✈️ Driver' : emp.role === 'staff' ? '👨‍💼 Staff' : '👔 Manager'}
                          </span>
                        </td>
                        <td>{emp.mobile}</td>
                        <td><code>{emp.licence_no || 'N/A'}</code></td>
                        <td>{emp.city?.name || 'Ahmedabad'}</td>
                        <td>
                          <span className={`status-badge status-${emp.status === 'active' ? 'available' : 'cancelled'}`}>
                            {emp.status}
                          </span>
                        </td>
                        <td>
                          <span style={{ fontSize: '0.85rem' }}>
                            {emp.assignments ? emp.assignments.length : 0} duties assigned
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* ===================================================
            MODULE 8: DOCUMENT VERIFICATION
            =================================================== */}
        {activeModule === 'documents' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Customer &amp; Vehicle Document Verification</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Review driving licences, Aadhaar/Passport ID proofs, and RC books
                </p>
              </div>
            </div>

            {documentsLoading ? (
              <div className="empty-state">Loading documents...</div>
            ) : documents.length === 0 ? (
              <div className="empty-state">No documents submitted yet.</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Customer</th>
                      <th>Document Type</th>
                      <th>Document Reference / File</th>
                      <th>Status</th>
                      <th>Rejection Reason</th>
                      <th>Submitted On</th>
                      <th>Verification Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {documents.map((doc) => (
                      <tr key={doc.id}>
                        <td>
                          <strong>{doc.user?.name}</strong>
                          <div style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                            {doc.user?.mobile || doc.user?.phone}
                          </div>
                        </td>
                        <td>
                          <span className="badge" style={{ margin: 0 }}>
                            {doc.doc_type.replace('_', ' ').toUpperCase()}
                          </span>
                        </td>
                        <td>{doc.file_name || doc.file_path}</td>
                        <td>
                          <span className={`status-badge status-${doc.status}`}>
                            {doc.status}
                          </span>
                        </td>
                        <td>
                          {doc.reject_reason ? (
                            <span style={{ color: '#f87171' }}>⚠️ {doc.reject_reason}</span>
                          ) : (
                            <span style={{ color: 'var(--text-muted)' }}>—</span>
                          )}
                        </td>
                        <td>{new Date(doc.created_at).toLocaleDateString()}</td>
                        <td>
                          <div className="action-btns">
                            <button
                              className="btn-approve"
                              onClick={() => handleVerifyDocument(doc.id, 'approved')}
                            >
                              ✓ Approve
                            </button>
                            <button
                              className="btn-reject"
                              onClick={() => {
                                setDocRejectModal(doc)
                                setDocRejectReason('')
                              }}
                            >
                              ✕ Reject
                            </button>
                          </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        )}

        {/* ===================================================
            MODULE 9: PAYMENT MANAGEMENT
            =================================================== */}
        {activeModule === 'payments' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Payment &amp; Refund Transactions</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Audit log of advance payments, total rental amounts, security deposits, and refunds
                </p>
              </div>
            </div>

            {paymentsLoading ? (
              <div className="empty-state">Loading transactions...</div>
            ) : payments.length === 0 ? (
              <div className="empty-state">No payment transactions found.</div>
            ) : (
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Txn ID</th>
                      <th>Booking Code</th>
                      <th>Customer</th>
                      <th>Amount</th>
                      <th>Deposit</th>
                      <th>Refunded</th>
                      <th>Method</th>
                      <th>Status</th>
                      <th>Timestamp</th>
                    </tr>
                  </thead>
                  <tbody>
                    {payments.map((p) => (
                      <tr key={p.id}>
                        <td><code>{p.transaction_id}</code></td>
                        <td><strong>{p.booking?.booking_code || `Booking #${p.booking_id}`}</strong></td>
                        <td>{p.user?.name}</td>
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

        {/* ===================================================
            MODULE 10: REPORTS & ANALYTICS
            =================================================== */}
        {activeModule === 'reports' && (
          <div>
            <div className="admin-page-header">
              <div>
                <h2 className="admin-page-title">Reports &amp; Business Intelligence</h2>
                <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
                  Rental revenue analytics, vehicle fleet utilisation, and printable reports
                </p>
              </div>

              <button className="btn btn-secondary btn-sm" onClick={() => window.print()}>
                🖨️ Print / Export Report
              </button>
            </div>

            {revenueData && (
              <div className="kpi-grid">
                <div className="kpi-card">
                  <div className="kpi-label">Today's Revenue</div>
                  <div className="kpi-value" style={{ color: '#34d399' }}>₹{revenueData.today.toLocaleString()}</div>
                </div>
                <div className="kpi-card">
                  <div className="kpi-label">This Week's Revenue</div>
                  <div className="kpi-value" style={{ color: '#38bdf8' }}>₹{revenueData.this_week.toLocaleString()}</div>
                </div>
                <div className="kpi-card">
                  <div className="kpi-label">This Month's Revenue</div>
                  <div className="kpi-value" style={{ color: '#818cf8' }}>₹{revenueData.this_month.toLocaleString()}</div>
                </div>
                <div className="kpi-card">
                  <div className="kpi-label">Car vs Bike Breakdown</div>
                  <div className="kpi-sub" style={{ fontSize: '0.9rem', marginTop: '8px' }}>
                    🚗 Cars: ₹{revenueData.car_revenue.toLocaleString()}
                    <br />
                    🏍️ Bikes: ₹{revenueData.bike_revenue.toLocaleString()}
                  </div>
                </div>
              </div>
            )}

            <div className="admin-card">
              <h3 style={{ margin: '0 0 14px', fontSize: '1.2rem' }}>Fleet Utilisation &amp; Trip Counts</h3>
              <div className="table-responsive">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Vehicle</th>
                      <th>Type</th>
                      <th>Registration</th>
                      <th>Rate / Day</th>
                      <th>Status</th>
                      <th>Active Bookings</th>
                      <th>Completed Trips</th>
                    </tr>
                  </thead>
                  <tbody>
                    {utilisationData.map((v) => (
                      <tr key={v.id}>
                        <td><strong>{v.name}</strong> ({v.brand})</td>
                        <td>{v.type}</td>
                        <td><code>{v.registration_number}</code></td>
                        <td>₹{v.price_per_day}</td>
                        <td>
                          <span className={`status-badge status-${v.status}`}>
                            {v.status}
                          </span>
                        </td>
                        <td>{v.active_count || 0}</td>
                        <td><strong>{v.completed_count || 0} trips</strong></td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        )}

        {/* ===================================================
            MODULE 11: SYSTEM SETTINGS
            =================================================== */}
        {activeModule === 'settings' && (
          <div className="admin-card" style={{ maxWidth: '680px' }}>
            <h2 style={{ fontSize: '1.4rem', margin: '0 0 8px' }}>System Configuration &amp; Policies</h2>
            <p style={{ color: 'var(--text-muted)', fontSize: '0.88rem', margin: '0 0 20px' }}>
              Dynamic platform policies saved in MySQL (settings table) without code changes
            </p>

            {settingsLoading ? (
              <div className="empty-state">Loading settings...</div>
            ) : (
              <form onSubmit={handleSaveSettings}>
                <div className="form-group">
                  <label>Company Legal Name</label>
                  <input
                    type="text"
                    className="form-control"
                    value={settings.company_name || ''}
                    onChange={(e) => setSettings({ ...settings, company_name: e.target.value })}
                  />
                </div>

                <div className="form-row">
                  <div className="form-group">
                    <label>Tax Rate (GST %)</label>
                    <input
                      type="number"
                      className="form-control"
                      value={settings.gst_percentage || 18}
                      onChange={(e) => setSettings({ ...settings, gst_percentage: e.target.value })}
                    />
                  </div>
                  <div className="form-group">
                    <label>Late Return Charge (₹ / Hour)</label>
                    <input
                      type="number"
                      className="form-control"
                      value={settings.late_return_charge_hourly || 200}
                      onChange={(e) => setSettings({ ...settings, late_return_charge_hourly: e.target.value })}
                    />
                  </div>
                </div>

                <div className="form-row">
                  <div className="form-group">
                    <label>Support Phone</label>
                    <input
                      type="text"
                      className="form-control"
                      value={settings.support_phone || ''}
                      onChange={(e) => setSettings({ ...settings, support_phone: e.target.value })}
                    />
                  </div>
                  <div className="form-group">
                    <label>Support Email</label>
                    <input
                      type="email"
                      className="form-control"
                      value={settings.support_email || ''}
                      onChange={(e) => setSettings({ ...settings, support_email: e.target.value })}
                    />
                  </div>
                </div>

                <div className="form-group">
                  <label>Fuel Policy Description</label>
                  <textarea
                    className="form-control"
                    rows={2}
                    value={settings.fuel_policy || ''}
                    onChange={(e) => setSettings({ ...settings, fuel_policy: e.target.value })}
                  />
                </div>

                <div className="form-group">
                  <label>Cancellation Policy Terms</label>
                  <textarea
                    className="form-control"
                    rows={2}
                    value={settings.cancellation_policy || ''}
                    onChange={(e) => setSettings({ ...settings, cancellation_policy: e.target.value })}
                  />
                </div>

                <button className="btn" style={{ width: 'auto' }} disabled={settingsSaving}>
                  {settingsSaving ? 'Saving Settings...' : 'Save Settings Changes'}
                </button>
              </form>
            )}
          </div>
        )}
      </main>

      {/* ===================================================
          MODALS
          =================================================== */}

      {/* 1. Add / Edit Vehicle Modal */}
      {showAddVehicleModal && (
        <div className="modal-overlay" onClick={() => setShowAddVehicleModal(false)}>
          <div className="modal-content" style={{ maxWidth: '640px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title">{editingVehicle ? 'Edit Vehicle Details' : 'Add New Car or Bike'}</h3>
              <button className="modal-close" onClick={() => setShowAddVehicleModal(false)}>&times;</button>
            </div>

            <form onSubmit={handleSaveVehicle}>
              <div className="form-row">
                <div className="form-group">
                  <label>Vehicle Name *</label>
                  <input
                    type="text"
                    className="form-control"
                    required
                    placeholder="e.g. Hyundai Creta"
                    value={vehicleForm.name}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, name: e.target.value })}
                  />
                </div>
                <div className="form-group">
                  <label>Vehicle Category *</label>
                  <select
                    className="form-control"
                    value={vehicleForm.type}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, type: e.target.value })}
                  >
                    <option value="car">🚗 Car</option>
                    <option value="bike">🏍️ Bike</option>
                  </select>
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Brand *</label>
                  <input
                    type="text"
                    className="form-control"
                    required
                    placeholder="e.g. Hyundai"
                    value={vehicleForm.brand}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, brand: e.target.value })}
                  />
                </div>
                <div className="form-group">
                  <label>Registration Number *</label>
                  <input
                    type="text"
                    className="form-control"
                    required
                    placeholder="DL-01-AB-1234"
                    value={vehicleForm.registration_number}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, registration_number: e.target.value })}
                  />
                </div>
              </div>

              {/* Pricing row */}
              <div className="form-row">
                <div className="form-group">
                  <label>Full Day Rate (₹ / Day) *</label>
                  <input
                    type="number"
                    className="form-control"
                    required
                    placeholder="2500"
                    value={vehicleForm.price_per_day}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, price_per_day: e.target.value })}
                  />
                </div>
                <div className="form-group">
                  <label>Hourly Rate (₹ / Hour)</label>
                  <input
                    type="number"
                    className="form-control"
                    placeholder="150"
                    value={vehicleForm.rate_per_hour}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, rate_per_hour: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Free Km Allowance (Km / Hour)</label>
                  <input
                    type="number"
                    className="form-control"
                    value={vehicleForm.km_limit_per_hour}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, km_limit_per_hour: e.target.value })}
                  />
                </div>
                <div className="form-group">
                  <label>Extra Distance Charge (₹ / Km)</label>
                  <input
                    type="number"
                    className="form-control"
                    value={vehicleForm.extra_km_charge}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, extra_km_charge: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Refundable Security Deposit (₹)</label>
                  <input
                    type="number"
                    className="form-control"
                    value={vehicleForm.security_deposit}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, security_deposit: e.target.value })}
                  />
                </div>
                <div className="form-group">
                  <label>Chauffeur Driver Rate (₹ / Hour)</label>
                  <input
                    type="number"
                    className="form-control"
                    value={vehicleForm.driver_charge_per_hour}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, driver_charge_per_hour: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Fuel Type</label>
                  <select
                    className="form-control"
                    value={vehicleForm.fuel_type}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, fuel_type: e.target.value })}
                  >
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                  </select>
                </div>
                <div className="form-group">
                  <label>Transmission</label>
                  <select
                    className="form-control"
                    value={vehicleForm.transmission}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, transmission: e.target.value })}
                  >
                    <option value="Manual">Manual</option>
                    <option value="Automatic">Automatic</option>
                  </select>
                </div>
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Base City</label>
                  <select
                    className="form-control"
                    value={vehicleForm.city_id}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, city_id: e.target.value })}
                  >
                    {cities.map((c) => (
                      <option key={c.id} value={c.id}>{c.name}</option>
                    ))}
                  </select>
                </div>
                <div className="form-group">
                  <label>Status</label>
                  <select
                    className="form-control"
                    value={vehicleForm.status}
                    onChange={(e) => setVehicleForm({ ...vehicleForm, status: e.target.value })}
                  >
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                    <option value="maintenance">Maintenance</option>
                  </select>
                </div>
              </div>

              <div className="form-group">
                <label>Image URL</label>
                <input
                  type="text"
                  className="form-control"
                  placeholder="https://..."
                  value={vehicleForm.image_url}
                  onChange={(e) => setVehicleForm({ ...vehicleForm, image_url: e.target.value })}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '16px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setShowAddVehicleModal(false)}>
                  Cancel
                </button>
                <button type="submit" className="btn" style={{ width: 'auto' }} disabled={vehicleSubmitting}>
                  {vehicleSubmitting ? 'Saving...' : 'Save Vehicle to Database'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 2. Owner Rejection Modal */}
      {ownerRejectModal && (
        <div className="modal-overlay" onClick={() => setOwnerRejectModal(null)}>
          <div className="modal-content" style={{ maxWidth: '480px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title" style={{ color: '#f87171' }}>Reject Booking Request</h3>
              <button className="modal-close" onClick={() => setOwnerRejectModal(null)}>&times;</button>
            </div>

            <p style={{ fontSize: '0.88rem', color: 'var(--text-muted)' }}>
              Booking: <strong>{ownerRejectModal.booking_code}</strong> for <strong>{ownerRejectModal.vehicle?.name}</strong>.
              <br />
              Please provide the official rejection reason which will be displayed in the customer dashboard:
            </p>

            <form onSubmit={(e) => {
              e.preventDefault()
              handleOwnerDecision(ownerRejectModal.id, 'rejected', rejectionReasonInput)
            }}>
              <div className="form-group">
                <label>Rejection Reason *</label>
                <textarea
                  className="form-control"
                  required
                  rows={3}
                  placeholder="e.g. Vehicle scheduled for urgent technical maintenance. Please pick another vehicle."
                  value={rejectionReasonInput}
                  onChange={(e) => setRejectionReasonInput(e.target.value)}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '14px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setOwnerRejectModal(null)}>
                  Cancel
                </button>
                <button type="submit" className="btn-reject" style={{ padding: '8px 16px' }} disabled={ownerSubmitting}>
                  {ownerSubmitting ? 'Rejecting...' : 'Confirm Rejection'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 3. Document Rejection Modal */}
      {docRejectModal && (
        <div className="modal-overlay" onClick={() => setDocRejectModal(null)}>
          <div className="modal-content" style={{ maxWidth: '480px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title" style={{ color: '#f87171' }}>Reject Customer Document</h3>
              <button className="modal-close" onClick={() => setDocRejectModal(null)}>&times;</button>
            </div>

            <form onSubmit={(e) => {
              e.preventDefault()
              handleVerifyDocument(docRejectModal.id, 'rejected', docRejectReason)
            }}>
              <div className="form-group">
                <label>Reason for Document Rejection *</label>
                <textarea
                  className="form-control"
                  required
                  rows={3}
                  placeholder="e.g. Driving licence expired on 12/2023 or image unreadable."
                  value={docRejectReason}
                  onChange={(e) => setDocRejectReason(e.target.value)}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '14px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setDocRejectModal(null)}>
                  Cancel
                </button>
                <button type="submit" className="btn-reject" style={{ padding: '8px 16px' }}>
                  Confirm Rejection
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 4. Handover / Pickup Modal */}
      {pickupModalBooking && (
        <div className="modal-overlay" onClick={() => setPickupModalBooking(null)}>
          <div className="modal-content" style={{ maxWidth: '480px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title">Confirm Vehicle Handover</h3>
              <button className="modal-close" onClick={() => setPickupModalBooking(null)}>&times;</button>
            </div>

            <form onSubmit={handleConfirmPickup}>
              <p style={{ fontSize: '0.88rem', color: 'var(--text-muted)' }}>
                Handing over <strong>{pickupModalBooking.vehicle?.name}</strong> to <strong>{pickupModalBooking.user?.name}</strong>.
              </p>

              <div className="form-group">
                <label>Starting Checklist &amp; Odometer / Fuel Notes</label>
                <textarea
                  className="form-control"
                  rows={3}
                  value={pickupNotes}
                  onChange={(e) => setPickupNotes(e.target.value)}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '14px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setPickupModalBooking(null)}>
                  Cancel
                </button>
                <button type="submit" className="btn" style={{ width: 'auto' }}>
                  Confirm Handover (Mark Ongoing)
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 5. Return Modal */}
      {returnModalBooking && (
        <div className="modal-overlay" onClick={() => setReturnModalBooking(null)}>
          <div className="modal-content" style={{ maxWidth: '520px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title">Record Vehicle Return &amp; Settle Deposit</h3>
              <button className="modal-close" onClick={() => setReturnModalBooking(null)}>&times;</button>
            </div>

            <form onSubmit={handleConfirmReturn}>
              <div className="form-row">
                <div className="form-group">
                  <label>Extra Kilometres Driven Beyond Limit</label>
                  <input
                    type="number"
                    className="form-control"
                    min="0"
                    value={returnForm.extra_km_driven}
                    onChange={(e) => setReturnForm({ ...returnForm, extra_km_driven: e.target.value })}
                  />
                  <span style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                    Charged at ₹{returnModalBooking.vehicle?.extra_km_charge || 12}/km
                  </span>
                </div>

                <div className="form-group">
                  <label>Damage / Late Fee (₹)</label>
                  <input
                    type="number"
                    className="form-control"
                    min="0"
                    value={returnForm.other_charges}
                    onChange={(e) => setReturnForm({ ...returnForm, other_charges: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-group">
                <label>Inspection Notes</label>
                <textarea
                  className="form-control"
                  rows={2}
                  value={returnForm.return_notes}
                  onChange={(e) => setReturnForm({ ...returnForm, return_notes: e.target.value })}
                />
              </div>

              {/* Deposit Settlement Preview */}
              <div style={{ background: 'rgba(56, 189, 248, 0.1)', padding: '12px', borderRadius: '8px', fontSize: '0.88rem', margin: '14px 0' }}>
                Deposit Held: <strong>₹{Number(returnModalBooking.deposit_amount || 0).toFixed(2)}</strong>
                <br />
                Extra Deductions: <strong>₹{(returnForm.extra_km_driven * (returnModalBooking.vehicle?.extra_km_charge || 12) + Number(returnForm.other_charges)).toFixed(2)}</strong>
                <br />
                Net Refund to Customer: <strong style={{ color: '#34d399' }}>₹{Math.max(0, Number(returnModalBooking.deposit_amount || 0) - (returnForm.extra_km_driven * (returnModalBooking.vehicle?.extra_km_charge || 12) + Number(returnForm.other_charges))).toFixed(2)}</strong>
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '14px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setReturnModalBooking(null)}>
                  Cancel
                </button>
                <button type="submit" className="btn" style={{ width: 'auto' }}>
                  Complete Return &amp; Process Refund
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 6. Employee Registration Modal */}
      {showAddEmployeeModal && (
        <div className="modal-overlay" onClick={() => setShowAddEmployeeModal(false)}>
          <div className="modal-content" style={{ maxWidth: '480px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title">Register Employee / Staff / Driver</h3>
              <button className="modal-close" onClick={() => setShowAddEmployeeModal(false)}>&times;</button>
            </div>

            <form onSubmit={handleAddEmployee}>
              <div className="form-group">
                <label>Full Name *</label>
                <input
                  type="text"
                  className="form-control"
                  required
                  placeholder="e.g. Ramesh Patel"
                  value={employeeForm.name}
                  onChange={(e) => setEmployeeForm({ ...employeeForm, name: e.target.value })}
                />
              </div>

              <div className="form-row">
                <div className="form-group">
                  <label>Role *</label>
                  <select
                    className="form-control"
                    value={employeeForm.role}
                    onChange={(e) => setEmployeeForm({ ...employeeForm, role: e.target.value })}
                  >
                    <option value="driver">🧑‍✈️ Chauffeur Driver</option>
                    <option value="staff">👨‍💼 Counter / Pickup Staff</option>
                    <option value="manager">👔 Branch Manager</option>
                  </select>
                </div>
                <div className="form-group">
                  <label>Mobile Number *</label>
                  <input
                    type="tel"
                    className="form-control"
                    required
                    placeholder="9825012345"
                    value={employeeForm.mobile}
                    onChange={(e) => setEmployeeForm({ ...employeeForm, mobile: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-group">
                <label>Commercial Driving Licence (Required for Drivers)</label>
                <input
                  type="text"
                  className="form-control"
                  placeholder="GJ01-2019-001234"
                  value={employeeForm.licence_no}
                  onChange={(e) => setEmployeeForm({ ...employeeForm, licence_no: e.target.value })}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '16px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setShowAddEmployeeModal(false)}>
                  Cancel
                </button>
                <button type="submit" className="btn" style={{ width: 'auto' }}>
                  Register Employee
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* 7. Duty Assignment Modal */}
      {assignModalBooking && (
        <div className="modal-overlay" onClick={() => setAssignModalBooking(null)}>
          <div className="modal-content" style={{ maxWidth: '480px' }} onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3 className="modal-title">Assign Staff to Booking Duty</h3>
              <button className="modal-close" onClick={() => setAssignModalBooking(null)}>&times;</button>
            </div>

            <form onSubmit={handleAssignEmployee}>
              <p style={{ fontSize: '0.88rem', color: 'var(--text-muted)' }}>
                Booking: <strong>{assignModalBooking.booking_code}</strong> for <strong>{assignModalBooking.vehicle?.name}</strong>.
              </p>

              <div className="form-group">
                <label>Select Staff / Driver *</label>
                <select
                  className="form-control"
                  required
                  value={assignmentForm.employee_id}
                  onChange={(e) => setAssignmentForm({ ...assignmentForm, employee_id: e.target.value })}
                >
                  <option value="">-- Choose Employee --</option>
                  {employees.filter(e => e.status === 'active').map((emp) => (
                    <option key={emp.id} value={emp.id}>
                      {emp.name} ({emp.role}) - {emp.mobile}
                    </option>
                  ))}
                </select>
              </div>

              <div className="form-group">
                <label>Assignment Task</label>
                <select
                  className="form-control"
                  value={assignmentForm.task}
                  onChange={(e) => setAssignmentForm({ ...assignmentForm, task: e.target.value })}
                >
                  <option value="driver">Chauffeur Driver Duty</option>
                  <option value="pickup">Pickup Handover Officer</option>
                  <option value="return">Return Inspection Officer</option>
                </select>
              </div>

              <div className="form-group">
                <label>Duty Notes / Shift Instructions</label>
                <input
                  type="text"
                  className="form-control"
                  placeholder="Report 30 mins early at pickup branch"
                  value={assignmentForm.notes}
                  onChange={(e) => setAssignmentForm({ ...assignmentForm, notes: e.target.value })}
                />
              </div>

              <div style={{ display: 'flex', gap: '10px', justifyContent: 'flex-end', marginTop: '16px' }}>
                <button type="button" className="btn btn-secondary" style={{ width: 'auto' }} onClick={() => setAssignModalBooking(null)}>
                  Cancel
                </button>
                <button type="submit" className="btn" style={{ width: 'auto' }} disabled={!assignmentForm.employee_id}>
                  Assign Duty
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
