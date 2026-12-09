import React, { useState } from 'react'

export default function CustomerHome({
  vehicles,
  vehiclesLoading,
  cities,
  selectedCity,
  setSelectedCity,
  pickupLocation,
  setPickupLocation,
  pickupDateTime,
  setPickupDateTime,
  returnDateTime,
  setReturnDateTime,
  driverOption,
  setDriverOption,
  selectedCategory,
  setSelectedCategory,
  onOpenDetails,
  onOpenBooking,
}) {
  const [filterType, setFilterType] = useState('all') // 'all' | 'car' | 'bike'
  const [filterFuel, setFilterFuel] = useState('all')
  const [filterTrans, setFilterTrans] = useState('all')
  const [searchQuery, setSearchQuery] = useState('')
  const [sortBy, setSortBy] = useState('recommended')

  // Find current city object to get branches
  const activeCityObj = cities.find(c => c.id === parseInt(selectedCity, 10)) || cities[0]
  const branches = activeCityObj && Array.isArray(activeCityObj.pickup_locations)
    ? activeCityObj.pickup_locations
    : (activeCityObj && typeof activeCityObj.pickup_locations === 'string'
        ? JSON.parse(activeCityObj.pickup_locations || '[]')
        : ['Central Branch Hub', 'Airport Terminal', 'Railway Station Hub'])

  // Filter vehicles
  const filteredVehicles = vehicles.filter(v => {
    // Category from hero tab or filter
    if (selectedCategory !== 'all' && v.type !== selectedCategory) return false
    if (filterType !== 'all' && v.type !== filterType) return false
    if (filterFuel !== 'all' && v.fuel_type !== filterFuel) return false
    if (filterTrans !== 'all' && v.transmission !== filterTrans) return false
    if (selectedCity && v.city_id && v.city_id !== parseInt(selectedCity, 10)) {
      // If city matches or vehicle is general
      // Note: allow city filter
    }
    if (searchQuery.trim()) {
      const q = searchQuery.toLowerCase()
      const match =
        v.name.toLowerCase().includes(q) ||
        v.brand.toLowerCase().includes(q) ||
        (v.model && v.model.toLowerCase().includes(q)) ||
        (v.registration_number && v.registration_number.toLowerCase().includes(q))
      if (!match) return false
    }
    return true
  }).sort((a, b) => {
    if (sortBy === 'price-low') return a.price_per_day - b.price_per_day
    if (sortBy === 'price-high') return b.price_per_day - a.price_per_day
    if (sortBy === 'rate-low') return a.rate_per_hour - b.rate_per_hour
    return a.id - b.id
  })

  return (
    <div>
      {/* Hero & Search Section */}
      <section className="hero-section">
        <h2 className="hero-title">Rent Cars &amp; Bikes On Your Terms</h2>
        <p className="hero-subtitle">
          Transparent hourly &amp; daily rates with included kilometre allowance. Choose self-drive or chauffeur-driven options with fast OTP verification.
        </p>

        <div className="search-box-card">
          {/* Main Car & Bike Options */}
          <div className="category-switch-tabs">
            <button
              className={`cat-tab-btn ${selectedCategory === 'car' ? 'active' : ''}`}
              onClick={() => {
                setSelectedCategory('car')
                setFilterType('car')
              }}
            >
              <span>🚗</span> Rent a Car
            </button>
            <button
              className={`cat-tab-btn ${selectedCategory === 'bike' ? 'active' : ''}`}
              onClick={() => {
                setSelectedCategory('bike')
                setFilterType('bike')
              }}
            >
              <span>🏍️</span> Rent a Bike
            </button>
            <button
              className={`cat-tab-btn ${selectedCategory === 'all' ? 'active' : ''}`}
              onClick={() => {
                setSelectedCategory('all')
                setFilterType('all')
              }}
            >
              <span>✨</span> All Fleet
            </button>
          </div>

          {/* Search Inputs */}
          <div className="search-inputs-grid">
            <div className="form-group" style={{ margin: 0 }}>
              <label>📍 Select City</label>
              <select
                className="form-control"
                value={selectedCity}
                onChange={(e) => {
                  setSelectedCity(e.target.value)
                  const newCity = cities.find(c => c.id === parseInt(e.target.value, 10))
                  if (newCity && newCity.pickup_locations) {
                    const locs = Array.isArray(newCity.pickup_locations)
                      ? newCity.pickup_locations
                      : JSON.parse(newCity.pickup_locations || '[]')
                    if (locs.length > 0) setPickupLocation(locs[0])
                  }
                }}
              >
                {cities.map((city) => (
                  <option key={city.id} value={city.id}>
                    {city.name}, {city.state}
                  </option>
                ))}
              </select>
            </div>

            <div className="form-group" style={{ margin: 0 }}>
              <label>🏢 Pickup &amp; Return Branch</label>
              <select
                className="form-control"
                value={pickupLocation}
                onChange={(e) => setPickupLocation(e.target.value)}
              >
                {branches.map((b, idx) => (
                  <option key={idx} value={b}>
                    {b}
                  </option>
                ))}
              </select>
            </div>

            <div className="form-group" style={{ margin: 0 }}>
              <label>📅 Pickup Date &amp; Time</label>
              <input
                type="datetime-local"
                className="form-control"
                value={pickupDateTime}
                onChange={(e) => setPickupDateTime(e.target.value)}
              />
            </div>

            <div className="form-group" style={{ margin: 0 }}>
              <label>🏁 Return Date &amp; Time</label>
              <input
                type="datetime-local"
                className="form-control"
                value={returnDateTime}
                onChange={(e) => setReturnDateTime(e.target.value)}
              />
            </div>
          </div>

          {/* Driver Requirement: With Driver vs Self-Drive */}
          <div className="driver-option-toggle">
            <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
              <span style={{ fontSize: '0.9rem', fontWeight: 600, color: 'var(--text-muted)' }}>
                Driver Requirement:
              </span>
              <div className="driver-pill-group">
                <button
                  type="button"
                  className={`driver-pill ${driverOption === 'without_driver' ? 'active' : ''}`}
                  onClick={() => setDriverOption('without_driver')}
                >
                  👤 Self-Drive (Without Driver)
                </button>
                <button
                  type="button"
                  className={`driver-pill ${driverOption === 'with_driver' ? 'active' : ''}`}
                  onClick={() => setDriverOption('with_driver')}
                >
                  🧑‍✈️ Chauffeur (With Driver)
                </button>
              </div>
            </div>

            <span style={{ fontSize: '0.82rem', color: '#94a3b8' }}>
              {driverOption === 'without_driver'
                ? 'ℹ️ Driving licence & ID required • Refundable security deposit applies'
                : 'ℹ️ Professional driver included • Only ID proof required (no customer licence needed)'}
            </span>
          </div>
        </div>
      </section>

      {/* Catalog & Filter Section */}
      <section className="vehicles-section" style={{ maxWidth: '1100px', margin: '0 auto', padding: '0 20px 60px' }}>
        <div className="catalog-header">
          <div>
            <h3 className="catalog-title">
              Available Fleet in {activeCityObj ? activeCityObj.name : 'All Cities'} ({filteredVehicles.length})
            </h3>
            <p style={{ color: 'var(--text-muted)', fontSize: '0.9rem', margin: '4px 0 0' }}>
              Showing {selectedCategory === 'all' ? 'cars and bikes' : selectedCategory + 's'} ready for instant booking
            </p>
          </div>

          {/* Filters Bar */}
          <div className="filters-bar">
            <input
              type="text"
              className="form-control"
              style={{ width: '200px', padding: '6px 12px' }}
              placeholder="🔍 Search model/brand..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
            />

            <select
              className="form-control"
              style={{ width: '130px', padding: '6px 10px' }}
              value={filterFuel}
              onChange={(e) => setFilterFuel(e.target.value)}
            >
              <option value="all">Fuel: All</option>
              <option value="Petrol">Petrol</option>
              <option value="Diesel">Diesel</option>
              <option value="Electric">Electric</option>
            </select>

            <select
              className="form-control"
              style={{ width: '140px', padding: '6px 10px' }}
              value={filterTrans}
              onChange={(e) => setFilterTrans(e.target.value)}
            >
              <option value="all">Gear: All</option>
              <option value="Manual">Manual</option>
              <option value="Automatic">Automatic</option>
            </select>

            <select
              className="form-control"
              style={{ width: '150px', padding: '6px 10px' }}
              value={sortBy}
              onChange={(e) => setSortBy(e.target.value)}
            >
              <option value="recommended">Sort: Default</option>
              <option value="price-low">Price: Low to High</option>
              <option value="price-high">Price: High to Low</option>
              <option value="rate-low">Hourly: Low to High</option>
            </select>
          </div>
        </div>

        {vehiclesLoading ? (
          <div className="empty-state">
            <div className="card-icon">⏳</div>
            <p>Loading available vehicles from database...</p>
          </div>
        ) : filteredVehicles.length === 0 ? (
          <div className="empty-state">
            <div className="card-icon">🚗</div>
            <h3>No vehicles match your search</h3>
            <p>Try resetting filters or choosing another city.</p>
            <button
              className="btn btn-secondary btn-sm"
              style={{ width: 'auto', marginTop: '12px' }}
              onClick={() => {
                setFilterType('all')
                setFilterFuel('all')
                setFilterTrans('all')
                setSearchQuery('')
                setSelectedCategory('all')
              }}
            >
              Reset Filters
            </button>
          </div>
        ) : (
          <div className="vehicles-grid">
            {filteredVehicles.map((vehicle) => {
              const isAvailable = vehicle.status === 'available'
              return (
                <div key={vehicle.id} className="vehicle-card">
                  <div className="vehicle-img-wrap">
                    <img
                      src={
                        vehicle.image_url ||
                        (vehicle.type === 'car'
                          ? 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'
                          : 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80')
                      }
                      alt={vehicle.name}
                      onError={(e) => {
                        e.target.src =
                          vehicle.type === 'car'
                            ? 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'
                            : 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=800&q=80'
                      }}
                    />
                    <div className="vehicle-badges">
                      <span className={`vehicle-badge ${vehicle.type === 'car' ? 'badge-car' : 'badge-bike'}`}>
                        {vehicle.type === 'car' ? '🚗 Car' : '🏍️ Bike'}
                      </span>
                      <span className={`status-badge status-${vehicle.status}`}>
                        {vehicle.status}
                      </span>
                    </div>
                  </div>

                  <div className="vehicle-card-body">
                    <h4 className="vehicle-name">{vehicle.name}</h4>
                    <p className="vehicle-sub">
                      {vehicle.brand} • {vehicle.model || vehicle.year || '2024'} • Reg: {vehicle.registration_number}
                    </p>

                    {/* Specs Grid */}
                    <div className="vehicle-specs">
                      <div className="spec-item">
                        ⛽ Fuel: <strong>{vehicle.fuel_type || 'Petrol'}</strong>
                      </div>
                      <div className="spec-item">
                        ⚙️ Gear: <strong>{vehicle.transmission || 'Manual'}</strong>
                      </div>
                      <div className="spec-item">
                        👥 Seats: <strong>{vehicle.seating_capacity || (vehicle.type === 'car' ? 5 : 2)}</strong>
                      </div>
                      <div className="spec-item">
                        📍 City: <strong>{vehicle.city?.name || 'Ahmedabad'}</strong>
                      </div>
                    </div>

                    {/* Rates & Km Allowance Badges */}
                    <div className="rate-features-row">
                      <span className="rate-badge-item">
                        ⚡ ₹{vehicle.rate_per_hour || Math.round(vehicle.price_per_day / 24)}/hr
                      </span>
                      <span className="rate-badge-item">
                        🛣️ {vehicle.km_limit_per_hour || 10} km/hr free
                      </span>
                      <span className="rate-badge-item">
                        🛡️ Deposit: ₹{vehicle.security_deposit || 2000}
                      </span>
                      {vehicle.driver_available && (
                        <span className="rate-badge-item" style={{ color: '#38bdf8' }}>
                          🧑‍✈️ Driver: ₹{vehicle.driver_charge_per_hour || 150}/hr
                        </span>
                      )}
                    </div>

                    <div className="vehicle-footer">
                      <div>
                        <div className="vehicle-price">
                          ₹{vehicle.price_per_day} <span>/day</span>
                        </div>
                        <span style={{ fontSize: '0.78rem', color: 'var(--text-muted)' }}>
                          +₹{vehicle.extra_km_charge || 12}/km extra
                        </span>
                      </div>

                      <div style={{ display: 'flex', gap: '8px' }}>
                        <button
                          className="btn btn-secondary btn-sm"
                          onClick={() => onOpenDetails(vehicle)}
                        >
                          Specs
                        </button>
                        <button
                          className="btn btn-sm"
                          disabled={!isAvailable}
                          onClick={() => onOpenBooking(vehicle)}
                        >
                          {isAvailable ? 'Book Now' : 'Unavailable'}
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              )
            })}
          </div>
        )}
      </section>
    </div>
  )
}
