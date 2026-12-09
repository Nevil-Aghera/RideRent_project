import { useState, useEffect, useMemo } from 'react'
import {
  Car,
  Search,
  Plus,
  Edit2,
  Trash2,
  Check,
  X,
  MapPin,
  Sparkles,
  ToggleLeft,
  ToggleRight,
  Upload,
  Image as ImageIcon,
  Zap,
  ArrowLeft,
  Camera,
} from 'lucide-react'
import api, { resolveImageUrl } from '../../api'
import ConfirmationModal from '../../components/ConfirmationModal'
import { TableSkeleton } from '../../components/LoadingSkeleton'
import toast from 'react-hot-toast'
import { VEHICLES_CATALOG, AVAILABLE_CITIES } from '../../data/vehicleCatalog'

const INITIAL_FORM = {
  name: '',
  brand: '',
  model_variant: '',
  category: 'Car (Sedan/SUV/Hatchback)',
  type: 'car',
  city: 'Rajkot',
  price_per_hour: '',
  daily_price: '',
  security_deposit: '1000',
  km_per_hour_included: '10',
  seats: '5',
  fuel_type: 'Petrol',
  transmission: 'Automatic',
  colour: '',
  manufacturing_year: '2026',
  registration_number: '',
  // Electric specs
  battery_capacity: '',
  battery_type: 'Lithium-ion',
  battery_voltage: '48V',
  charging_time: '',
  range_per_charge: '',
  charging_connector_type: 'Normal 5A / 15A Home Socket',
  top_speed: '',
  motor_power: '',
  // Images
  main_image: '',
  front_image: '',
  side_image: '',
  rear_image: '',
  interior_image: '',
  dashboard_image: '',
  battery_image: '',
  charging_port_image: '',
  charging_image: '',
  image_url: '',
  images: [],
  description: '',
  is_featured: false,
  available: true,
}

export default function AdminVehicles() {
  const [vehicles, setVehicles] = useState(VEHICLES_CATALOG)
  const [loading, setLoading] = useState(false)
  const [search, setSearch] = useState('')
  const [currentPage, setCurrentPage] = useState(1)
  const itemsPerPage = 10

  // Form View State for Add / Edit (Matches Reference Image 1)
  const [modalOpen, setModalOpen] = useState(false)
  const [editingVehicle, setEditingVehicle] = useState(null)
  const [formData, setFormData] = useState(INITIAL_FORM)
  const [formErrors, setFormErrors] = useState({})
  const [formSubmitting, setFormSubmitting] = useState(false)

  // Delete confirmation
  const [deletingVehicle, setDeletingVehicle] = useState(null)
  const [deleteLoading, setDeleteLoading] = useState(false)

  const [cities, setCities] = useState(AVAILABLE_CITIES)

  const fetchVehicles = async () => {
    try {
      const res = await api.get('/admin/vehicles?per_page=150')
      if (res.data?.data && Array.isArray(res.data.data)) {
        const serverList = res.data.data
        const existingNames = new Set(serverList.map((v) => (v.name || '').toLowerCase().trim()))
        const missingFromCatalog = VEHICLES_CATALOG.filter(
          (cv) => !existingNames.has((cv.name || '').toLowerCase().trim())
        )
        setVehicles([...serverList, ...missingFromCatalog])
      }
    } catch {
      // In case API is unreachable, keep VEHICLES_CATALOG loaded
      setVehicles(VEHICLES_CATALOG)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchVehicles()
    api
      .get('/cities')
      .then((res) => {
        const list = Array.isArray(res.data)
          ? res.data.map((c) => (typeof c === 'string' ? c : c.name))
          : Array.isArray(res.data?.data)
          ? res.data.data.map((c) => (typeof c === 'string' ? c : c.name))
          : []
        if (list.length > 0) {
          setCities(Array.from(new Set([...list, ...AVAILABLE_CITIES])))
        }
      })
      .catch(() => {})
  }, [])

  const openAddModal = () => {
    setEditingVehicle(null)
    setFormData(INITIAL_FORM)
    setFormErrors({})
    setModalOpen(true)
  }

  const openEditModal = (veh) => {
    setEditingVehicle(veh)
    const existingImages =
      Array.isArray(veh.images) && veh.images.length > 0
        ? veh.images
        : veh.image_url
        ? [veh.image_url]
        : []

    setFormData({
      name: veh.name || '',
      brand: veh.brand || '',
      model_variant: veh.model_variant || '',
      category: veh.category || (veh.type === 'bike' ? 'Bike' : 'Car (Sedan/SUV/Hatchback)'),
      type: veh.type || 'car',
      city: veh.city || 'Rajkot',
      price_per_hour: veh.price_per_hour || '',
      daily_price: veh.daily_price || veh.price_per_day || '',
      security_deposit: veh.security_deposit || '1000',
      km_per_hour_included: veh.km_per_hour_included || '10',
      seats: veh.seats || '5',
      fuel_type: veh.fuel_type || 'Petrol',
      transmission: veh.transmission || 'Automatic',
      colour: veh.colour || '',
      manufacturing_year: veh.manufacturing_year || '2026',
      registration_number: veh.registration_number || '',
      battery_capacity: veh.battery_capacity || '',
      battery_type: veh.battery_type || 'Lithium-ion',
      battery_voltage: veh.battery_voltage || '48V',
      charging_time: veh.charging_time || '',
      range_per_charge: veh.range_per_charge || '',
      charging_connector_type: veh.charging_connector_type || 'Normal 5A / 15A Home Socket',
      top_speed: veh.top_speed || '',
      motor_power: veh.motor_power || '',
      main_image: veh.main_image || veh.image_url || '',
      front_image: veh.front_image || '',
      side_image: veh.side_image || '',
      rear_image: veh.rear_image || '',
      interior_image: veh.interior_image || '',
      dashboard_image: veh.dashboard_image || '',
      battery_image: veh.battery_image || '',
      charging_port_image: veh.charging_port_image || '',
      charging_image: veh.charging_image || '',
      image_url: veh.image_url || existingImages[0] || '',
      images: existingImages,
      description: veh.description || '',
      is_featured: !!veh.is_featured,
      available: veh.available !== undefined ? !!veh.available : true,
    })
    setFormErrors({})
    setModalOpen(true)
  }

  // Handle local image file selection with preview
  const handleImageFileChange = (field, file) => {
    if (!file) return
    const reader = new FileReader()
    reader.onload = (e) => {
      const dataUrl = e.target.result
      setFormData((prev) => {
        const next = { ...prev, [field]: dataUrl }
        if (field === 'main_image') {
          next.image_url = dataUrl
          if (!next.images.includes(dataUrl)) {
            next.images = [dataUrl, ...next.images]
          }
        } else if (!next.images.includes(dataUrl)) {
          next.images = [...next.images, dataUrl]
        }
        return next
      })
    }
    reader.readAsDataURL(file)
  }

  const handleFormSubmit = async (e) => {
    e.preventDefault()
    setFormSubmitting(true)
    setFormErrors({})

    const isEV =
      formData.fuel_type === 'Electric' || formData.category === 'Electric Scooter'

    const payload = {
      ...formData,
      type: formData.category === 'Car (Sedan/SUV/Hatchback)' ? 'car' : 'bike',
      fuel_type: isEV ? 'Electric' : formData.fuel_type,
      category: isEV ? 'Electric Scooter' : formData.category,
      transmission: formData.transmission || (isEV ? 'Auto' : 'Manual'),
      daily_price: formData.daily_price || Math.round(Number(formData.price_per_hour || 50) * 7.5),
      image_url: formData.main_image || formData.image_url || formData.images[0] || '',
      images: formData.images.length > 0 ? formData.images : formData.main_image ? [formData.main_image] : [],
    }

    try {
      if (editingVehicle) {
        await api.put(`/admin/vehicles/${editingVehicle.id}`, payload)
        toast.success('Vehicle updated successfully')
      } else {
        await api.post('/admin/vehicles', payload)
        toast.success('Vehicle registered successfully')
      }
      setModalOpen(false)
      fetchVehicles()
    } catch (err) {
      if (err.response?.status === 422) {
        setFormErrors(err.response.data?.errors || {})
        toast.error('Please fix validation errors')
      } else {
        toast.error(err.response?.data?.message || 'Save operation failed')
      }
    } finally {
      setFormSubmitting(false)
    }
  }

  const handleDeleteConfirm = async () => {
    if (!deletingVehicle) return
    setDeleteLoading(true)
    try {
      await api.delete(`/admin/vehicles/${deletingVehicle.id}`)
      toast.success('Vehicle deleted successfully')
      setDeletingVehicle(null)
      fetchVehicles()
    } catch (err) {
      toast.error(err.response?.data?.message || 'Delete operation failed')
    } finally {
      setDeleteLoading(false)
    }
  }

  const handleToggleAvailability = async (veh) => {
    try {
      const updated = {
        name: veh.name,
        brand: veh.brand,
        type: veh.type,
        city: veh.city,
        price_per_hour: veh.price_per_hour,
        daily_price: veh.daily_price,
        km_per_hour_included: veh.km_per_hour_included,
        seats: veh.seats,
        fuel_type: veh.fuel_type,
        transmission: veh.transmission,
        available: !veh.available,
      }
      await api.put(`/admin/vehicles/${veh.id}`, updated)
      toast.success(`Vehicle marked as ${!veh.available ? 'Available' : 'Unavailable'}`)
      fetchVehicles()
    } catch {
      toast.error('Failed to toggle status')
    }
  }

  const filteredVehicles = useMemo(() => {
    const q = search.toLowerCase()
    return vehicles.filter((v) => {
      return (
        v.name?.toLowerCase().includes(q) ||
        v.brand?.toLowerCase().includes(q) ||
        v.city?.toLowerCase().includes(q) ||
        v.type?.toLowerCase().includes(q) ||
        v.category?.toLowerCase().includes(q) ||
        v.fuel_type?.toLowerCase().includes(q)
      )
    })
  }, [vehicles, search])

  const totalPages = Math.ceil(filteredVehicles.length / itemsPerPage) || 1
  const startIndex = (currentPage - 1) * itemsPerPage
  const paginatedVehicles = filteredVehicles.slice(startIndex, startIndex + itemsPerPage)

  const isEVSelected =
    formData.fuel_type === 'Electric' || formData.category === 'Electric Scooter'

  return (
    <div className="space-y-6">
      {/* Top Banner / Actions Bar */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl shadow-xs border border-gray-100">
        <div>
          <h1 className="text-2xl font-black text-[#0B1F3A] tracking-tight">
            Fleet Management
          </h1>
          <p className="text-xs text-gray-500 mt-1">
            Manage cars, bikes, electric activa scooters, pricing, and availability
          </p>
        </div>
        <button
          onClick={openAddModal}
          className="inline-flex items-center justify-center gap-2 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] px-5 py-2.5 rounded-xl font-bold text-xs shadow-xs transition cursor-pointer shrink-0"
        >
          <Plus className="w-4 h-4" />
          <span>Add New Vehicle</span>
        </button>
      </div>

      {/* Search & Filter Bar */}
      <div className="bg-white p-4 rounded-2xl shadow-xs border border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div className="relative w-full sm:w-80">
          <Search className="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
          <input
            type="text"
            placeholder="Search by vehicle, city, EV..."
            value={search}
            onChange={(e) => {
              setSearch(e.target.value)
              setCurrentPage(1)
            }}
            className="w-full bg-[#F5F7FA] pl-10 pr-4 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
          />
        </div>
        <div className="text-xs text-gray-500 font-medium self-end sm:self-center">
          Total Vehicles: <span className="font-bold text-[#0B1F3A]">{filteredVehicles.length}</span>
        </div>
      </div>

      {/* Vehicles Table */}
      <div className="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        {loading ? (
          <TableSkeleton rows={5} />
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-gray-100 bg-[#FAFCFF] text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                  <th className="px-6 py-4">Vehicle</th>
                  <th className="px-6 py-4">Category & Fuel</th>
                  <th className="px-6 py-4">City Hub</th>
                  <th className="px-6 py-4">Hourly / Daily</th>
                  <th className="px-6 py-4">Status</th>
                  <th className="px-6 py-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 text-xs">
                {paginatedVehicles.length > 0 ? (
                  paginatedVehicles.map((v) => (
                    <tr key={v.id} className="hover:bg-gray-50/60 transition">
                      {/* Vehicle Info & Thumbnail */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-3">
                          <div className="w-12 h-12 rounded-xl bg-gray-50 border border-gray-100 p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img
                              src={resolveImageUrl(v.main_image || v.image_url || v.side_image)}
                              alt={v.name}
                              className="max-h-full max-w-full object-contain"
                              onError={(e) => {
                                e.target.onerror = null
                                e.target.src = '/images/vehicles/vehicle-placeholder.svg'
                              }}
                            />
                          </div>
                          <div>
                            <span className="font-extrabold text-[#0B1F3A] text-sm block">
                              {v.name}
                            </span>
                            <span className="text-[11px] text-gray-400 font-medium">
                              {v.brand} {v.model_variant ? `• ${v.model_variant}` : ''}
                            </span>
                          </div>
                        </div>
                      </td>

                      {/* Category & Fuel */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-1.5 flex-wrap">
                          <span className="px-2.5 py-0.5 rounded-full font-bold text-[10px] bg-blue-50 text-blue-700">
                            {v.category || (v.type === 'bike' ? 'Bike' : 'Car')}
                          </span>
                          {v.fuel_type === 'Electric' || v.category === 'Electric Scooter' ? (
                            <span className="px-2 py-0.5 rounded-full font-bold text-[10px] bg-emerald-100 text-emerald-800 flex items-center gap-1">
                              <Zap className="w-3 h-3 text-emerald-600" />
                              EV {v.battery_capacity ? `(${v.battery_capacity})` : ''}
                            </span>
                          ) : (
                            <span className="px-2 py-0.5 rounded-full font-bold text-[10px] bg-gray-100 text-gray-600">
                              {v.fuel_type || 'Petrol'}
                            </span>
                          )}
                        </div>
                      </td>

                      {/* City Hub */}
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-1 text-gray-700 font-medium">
                          <MapPin className="w-3.5 h-3.5 text-[#FFC21A]" />
                          <span>{v.city || 'Rajkot'}</span>
                        </div>
                      </td>

                      {/* Hourly & Daily Price */}
                      <td className="px-6 py-4">
                        <div className="text-gray-900 font-extrabold">
                          ₹{v.daily_price || v.price_per_day || Math.round((v.price_per_hour || 50) * 7.5)}
                          <span className="text-[10px] text-gray-400 font-normal"> /day</span>
                        </div>
                        <div className="text-[11px] text-gray-400 font-medium">
                          ₹{v.price_per_hour}/hr
                        </div>
                      </td>

                      {/* Status */}
                      <td className="px-6 py-4">
                        <button
                          type="button"
                          onClick={() => handleToggleAvailability(v)}
                          title="Click to toggle status"
                          className="cursor-pointer"
                        >
                          {v.available ? (
                            <span className="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 flex items-center gap-1">
                              <span className="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse" />
                              Active
                            </span>
                          ) : (
                            <span className="px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-500">
                              Inactive
                            </span>
                          )}
                        </button>
                      </td>

                      {/* Actions */}
                      <td className="px-6 py-4 text-right">
                        <div className="flex items-center justify-end gap-2">
                          <button
                            onClick={() => openEditModal(v)}
                            className="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition cursor-pointer"
                            title="Edit vehicle"
                          >
                            <Edit2 className="w-4 h-4" />
                          </button>
                          <button
                            onClick={() => setDeletingVehicle(v)}
                            className="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition cursor-pointer"
                            title="Delete vehicle"
                          >
                            <Trash2 className="w-4 h-4" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="6" className="px-6 py-10 text-center text-gray-400">
                      No vehicles matching "{search}"
                    </td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* ==============================================================
          REGISTER / EDIT VEHICLE MODAL (Exact match to Reference Image 1)
         ============================================================== */}
      {modalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/60 backdrop-blur-sm overflow-y-auto">
          <div className="bg-white rounded-3xl max-w-4xl w-full p-6 sm:p-9 shadow-2xl border border-gray-100 my-8 max-h-[92vh] overflow-y-auto">
            {/* Top Bar matching Reference Image 1 */}
            <div className="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
              <div>
                <h1 className="text-2xl font-black text-[#0B1F3A] tracking-tight">
                  {editingVehicle ? 'Edit Vehicle Details' : 'Register New Vehicle'}
                </h1>
                <p className="text-xs text-gray-400 mt-0.5">
                  {editingVehicle
                    ? 'Update specifications, pricing, battery details, and images'
                    : 'Add a new car or bike to the fleet with pricing and specifications'}
                </p>
              </div>
              <button
                type="button"
                onClick={() => setModalOpen(false)}
                className="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 flex items-center gap-1.5 shadow-2xs transition cursor-pointer"
              >
                <ArrowLeft className="w-3.5 h-3.5" />
                <span>Back to Fleet</span>
              </button>
            </div>

            <form onSubmit={handleFormSubmit} className="space-y-6">
              {/* 2-Column Grid matching Reference Image 1 */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {/* VEHICLE MODEL NAME */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Vehicle Model Name *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    placeholder="e.g. Toyota Corolla Altis"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                  {formErrors.name && (
                    <p className="text-xs text-red-500 mt-1">{formErrors.name[0]}</p>
                  )}
                </div>

                {/* BRAND / MANUFACTURER */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Brand / Manufacturer *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.brand}
                    onChange={(e) => setFormData({ ...formData, brand: e.target.value })}
                    placeholder="e.g. Toyota"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                </div>

                {/* VEHICLE CATEGORY */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Vehicle Category *
                  </label>
                  <select
                    value={formData.category}
                    onChange={(e) => {
                      const val = e.target.value
                      const isEV = val === 'Electric Scooter'
                      const isB = val === 'Bike' || isEV
                      setFormData({
                        ...formData,
                        category: val,
                        type: isB ? 'bike' : 'car',
                        fuel_type: isEV ? 'Electric' : formData.fuel_type === 'Electric' ? 'Petrol' : formData.fuel_type,
                        transmission: isEV ? 'Automatic' : formData.transmission,
                        seats: isB ? '2' : '5',
                      })
                    }}
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  >
                    <option value="Car (Sedan/SUV/Hatchback)">Car (Sedan/SUV/Hatchback)</option>
                    <option value="Bike">Bike</option>
                    <option value="Electric Scooter">Electric Scooter</option>
                  </select>
                </div>

                {/* CITY HUB */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    City Hub *
                  </label>
                  <select
                    value={formData.city}
                    onChange={(e) => setFormData({ ...formData, city: e.target.value })}
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  >
                    {cities.map((c) => (
                      <option key={c} value={c}>
                        {c}
                      </option>
                    ))}
                  </select>
                </div>

                {/* HOURLY RENTAL RATE (₹/HR) */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Hourly Rental Rate (₹/HR) *
                  </label>
                  <input
                    type="number"
                    step="0.01"
                    required
                    value={formData.price_per_hour}
                    onChange={(e) => {
                      const hr = e.target.value
                      setFormData({
                        ...formData,
                        price_per_hour: hr,
                        daily_price: formData.daily_price || (hr ? Math.round(hr * 7.5) : ''),
                      })
                    }}
                    placeholder="1200"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                </div>

                {/* DAILY RENTAL RATE (₹/DAY) */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Daily Rental Rate (₹/DAY)
                  </label>
                  <input
                    type="number"
                    step="0.01"
                    value={formData.daily_price}
                    onChange={(e) => setFormData({ ...formData, daily_price: e.target.value })}
                    placeholder="e.g. 250"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                </div>

                {/* SEATING CAPACITY */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Seating Capacity *
                  </label>
                  <input
                    type="number"
                    required
                    value={formData.seats}
                    onChange={(e) => setFormData({ ...formData, seats: e.target.value })}
                    placeholder="5"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                </div>

                {/* TRANSMISSION */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Transmission *
                  </label>
                  <select
                    value={formData.transmission}
                    onChange={(e) => setFormData({ ...formData, transmission: e.target.value })}
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  >
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                  </select>
                </div>

                {/* FUEL TYPE */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Fuel Type *
                  </label>
                  <select
                    value={formData.fuel_type}
                    onChange={(e) => {
                      const val = e.target.value
                      setFormData({
                        ...formData,
                        fuel_type: val,
                        category: val === 'Electric' ? 'Electric Scooter' : formData.category,
                      })
                    }}
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  >
                    <option value="Petrol">Petrol</option>
                    <option value="Electric">Electric</option>
                    <option value="CNG">CNG</option>
                    <option value="Diesel">Diesel</option>
                  </select>
                </div>

                {/* REGISTRATION NUMBER */}
                <div>
                  <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Registration Number
                  </label>
                  <input
                    type="text"
                    value={formData.registration_number || ''}
                    onChange={(e) =>
                      setFormData({ ...formData, registration_number: e.target.value })
                    }
                    placeholder="e.g. GJ03 EV 2026"
                    className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                  />
                </div>
              </div>

              {/* ELECTRIC SPECIFICATIONS SECTION (Shown when Electric or Category is Electric Scooter) */}
              {isEVSelected && (
                <div className="bg-sky-50/60 rounded-2xl p-5 border border-sky-100 space-y-4">
                  <div className="flex items-center gap-2 text-sky-950 font-black text-sm">
                    <Zap className="w-4 h-4 text-emerald-600 fill-emerald-600" />
                    <span>Electric Vehicle & Battery Specifications</span>
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Battery Capacity (kWh) *
                      </label>
                      <input
                        type="text"
                        value={formData.battery_capacity || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, battery_capacity: e.target.value })
                        }
                        placeholder="e.g. 3.0 kWh"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Battery Type
                      </label>
                      <select
                        value={formData.battery_type || 'Lithium-ion'}
                        onChange={(e) =>
                          setFormData({ ...formData, battery_type: e.target.value })
                        }
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      >
                        <option value="Lithium-ion">Lithium-ion</option>
                        <option value="LFP (Lithium Iron Phosphate)">
                          LFP (Lithium Iron Phosphate)
                        </option>
                        <option value="Lithium-ion NMC">Lithium-ion NMC</option>
                        <option value="Dual Swappable Lithium-ion">
                          Dual Swappable Lithium-ion
                        </option>
                      </select>
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Battery Voltage
                      </label>
                      <input
                        type="text"
                        value={formData.battery_voltage || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, battery_voltage: e.target.value })
                        }
                        placeholder="e.g. 60V / 72V"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Charging Time
                      </label>
                      <input
                        type="text"
                        value={formData.charging_time || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, charging_time: e.target.value })
                        }
                        placeholder="e.g. 4.0 hours"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Estimated Driving Range (KM) *
                      </label>
                      <input
                        type="number"
                        value={formData.range_per_charge || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, range_per_charge: e.target.value })
                        }
                        placeholder="e.g. 105"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Charging Connector Type
                      </label>
                      <input
                        type="text"
                        value={formData.charging_connector_type || ''}
                        onChange={(e) =>
                          setFormData({
                            ...formData,
                            charging_connector_type: e.target.value,
                          })
                        }
                        placeholder="e.g. Fast Charge AC Socket"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Top Speed
                      </label>
                      <input
                        type="text"
                        value={formData.top_speed || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, top_speed: e.target.value })
                        }
                        placeholder="e.g. 70 km/h"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Motor Power
                      </label>
                      <input
                        type="text"
                        value={formData.motor_power || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, motor_power: e.target.value })
                        }
                        placeholder="e.g. 4.5 kW"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>

                    <div>
                      <label className="block text-[10px] font-bold text-gray-600 uppercase mb-1">
                        Security Deposit (₹)
                      </label>
                      <input
                        type="number"
                        value={formData.security_deposit || ''}
                        onChange={(e) =>
                          setFormData({ ...formData, security_deposit: e.target.value })
                        }
                        placeholder="1000"
                        className="w-full bg-white px-3 py-2 text-xs rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#FFC21A]"
                      />
                    </div>
                  </div>
                </div>
              )}

              {/* ==============================================================
                  VEHICLE IMAGES SECTION (Matching Reference Image 1)
                 ============================================================== */}
              <div className="space-y-3">
                <h3 className="text-sm font-black text-[#0B1F3A] uppercase tracking-wider">
                  Vehicle images
                </h3>

                {/* MAIN VEHICLE PHOTO (Large dashed rectangle) */}
                <div>
                  <label className="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                    MAIN VEHICLE PHOTO *
                  </label>
                  <div className="border-2 border-dashed border-gray-200 rounded-2xl p-5 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[170px] relative hover:border-[#FFC21A] transition">
                    {formData.main_image ? (
                      <div className="relative group max-h-36 max-w-md w-full flex items-center justify-center">
                        <img
                          src={resolveImageUrl(formData.main_image)}
                          alt="Main preview"
                          className="max-h-32 object-contain rounded-xl"
                        />
                        <button
                          type="button"
                          onClick={() => setFormData({ ...formData, main_image: '' })}
                          className="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full shadow hover:bg-red-600 transition"
                        >
                          <X className="w-3.5 h-3.5" />
                        </button>
                      </div>
                    ) : (
                      <>
                        <div className="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-2 text-gray-300">
                          <Car className="w-6 h-6" />
                        </div>
                        <div className="flex items-center gap-2">
                          <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-xs font-bold px-4 py-2 rounded-xl transition flex items-center gap-1.5 shadow-2xs">
                            <Upload className="w-3.5 h-3.5 text-[#FFC21A]" />
                            <span>Choose File</span>
                            <input
                              type="file"
                              accept="image/*"
                              className="hidden"
                              onChange={(e) =>
                                handleImageFileChange('main_image', e.target.files[0])
                              }
                            />
                          </label>
                          <span className="text-xs text-gray-400">No file chosen</span>
                        </div>
                      </>
                    )}
                  </div>
                </div>

                {/* 4 Multi-Angle Views in a Row */}
                <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                  {/* FRONT VIEW */}
                  <div>
                    <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                      FRONT VIEW
                    </label>
                    <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                      {formData.front_image ? (
                        <div className="relative group">
                          <img
                            src={resolveImageUrl(formData.front_image)}
                            alt="Front"
                            className="max-h-20 object-contain rounded-lg"
                          />
                          <button
                            type="button"
                            onClick={() => setFormData({ ...formData, front_image: '' })}
                            className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                          >
                            <X className="w-3 h-3" />
                          </button>
                        </div>
                      ) : (
                        <>
                          <Camera className="w-5 h-5 text-gray-300 mb-1.5" />
                          <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                            <Upload className="w-3 h-3 text-[#FFC21A]" />
                            <span>Choose File</span>
                            <input
                              type="file"
                              accept="image/*"
                              className="hidden"
                              onChange={(e) =>
                                handleImageFileChange('front_image', e.target.files[0])
                              }
                            />
                          </label>
                          <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                        </>
                      )}
                    </div>
                  </div>

                  {/* SIDE VIEW */}
                  <div>
                    <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                      SIDE VIEW
                    </label>
                    <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                      {formData.side_image ? (
                        <div className="relative group">
                          <img
                            src={resolveImageUrl(formData.side_image)}
                            alt="Side"
                            className="max-h-20 object-contain rounded-lg"
                          />
                          <button
                            type="button"
                            onClick={() => setFormData({ ...formData, side_image: '' })}
                            className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                          >
                            <X className="w-3 h-3" />
                          </button>
                        </div>
                      ) : (
                        <>
                          <Car className="w-5 h-5 text-gray-300 mb-1.5" />
                          <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                            <Upload className="w-3 h-3 text-[#FFC21A]" />
                            <span>Choose File</span>
                            <input
                              type="file"
                              accept="image/*"
                              className="hidden"
                              onChange={(e) =>
                                handleImageFileChange('side_image', e.target.files[0])
                              }
                            />
                          </label>
                          <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                        </>
                      )}
                    </div>
                  </div>

                  {/* REAR VIEW */}
                  <div>
                    <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                      REAR VIEW
                    </label>
                    <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                      {formData.rear_image ? (
                        <div className="relative group">
                          <img
                            src={resolveImageUrl(formData.rear_image)}
                            alt="Rear"
                            className="max-h-20 object-contain rounded-lg"
                          />
                          <button
                            type="button"
                            onClick={() => setFormData({ ...formData, rear_image: '' })}
                            className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                          >
                            <X className="w-3 h-3" />
                          </button>
                        </div>
                      ) : (
                        <>
                          <ImageIcon className="w-5 h-5 text-gray-300 mb-1.5" />
                          <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                            <Upload className="w-3 h-3 text-[#FFC21A]" />
                            <span>Choose File</span>
                            <input
                              type="file"
                              accept="image/*"
                              className="hidden"
                              onChange={(e) =>
                                handleImageFileChange('rear_image', e.target.files[0])
                              }
                            />
                          </label>
                          <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                        </>
                      )}
                    </div>
                  </div>

                  {/* INTERIOR VIEW */}
                  <div>
                    <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                      INTERIOR VIEW
                    </label>
                    <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                      {formData.interior_image ? (
                        <div className="relative group">
                          <img
                            src={resolveImageUrl(formData.interior_image)}
                            alt="Interior"
                            className="max-h-20 object-contain rounded-lg"
                          />
                          <button
                            type="button"
                            onClick={() => setFormData({ ...formData, interior_image: '' })}
                            className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                          >
                            <X className="w-3 h-3" />
                          </button>
                        </div>
                      ) : (
                        <>
                          <ImageIcon className="w-5 h-5 text-gray-300 mb-1.5" />
                          <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                            <Upload className="w-3 h-3 text-[#FFC21A]" />
                            <span>Choose File</span>
                            <input
                              type="file"
                              accept="image/*"
                              className="hidden"
                              onChange={(e) =>
                                handleImageFileChange('interior_image', e.target.files[0])
                              }
                            />
                          </label>
                          <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                        </>
                      )}
                    </div>
                  </div>
                </div>

                {/* Additional EV Views (Dashboard, Battery, Charging Port, Charging View) */}
                {isEVSelected && (
                  <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    {/* DASHBOARD VIEW */}
                    <div>
                      <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        DASHBOARD VIEW
                      </label>
                      <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                        {formData.dashboard_image ? (
                          <div className="relative group">
                            <img
                              src={resolveImageUrl(formData.dashboard_image)}
                              alt="Dashboard"
                              className="max-h-20 object-contain rounded-lg"
                            />
                            <button
                              type="button"
                              onClick={() => setFormData({ ...formData, dashboard_image: '' })}
                              className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                            >
                              <X className="w-3 h-3" />
                            </button>
                          </div>
                        ) : (
                          <>
                            <Camera className="w-5 h-5 text-gray-300 mb-1.5" />
                            <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                              <Upload className="w-3 h-3 text-[#FFC21A]" />
                              <span>Choose File</span>
                              <input
                                type="file"
                                accept="image/*"
                                className="hidden"
                                onChange={(e) =>
                                  handleImageFileChange('dashboard_image', e.target.files[0])
                                }
                              />
                            </label>
                            <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                          </>
                        )}
                      </div>
                    </div>

                    {/* BATTERY VIEW */}
                    <div>
                      <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        BATTERY VIEW
                      </label>
                      <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                        {formData.battery_image ? (
                          <div className="relative group">
                            <img
                              src={resolveImageUrl(formData.battery_image)}
                              alt="Battery"
                              className="max-h-20 object-contain rounded-lg"
                            />
                            <button
                              type="button"
                              onClick={() => setFormData({ ...formData, battery_image: '' })}
                              className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                            >
                              <X className="w-3 h-3" />
                            </button>
                          </div>
                        ) : (
                          <>
                            <Zap className="w-5 h-5 text-gray-300 mb-1.5" />
                            <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                              <Upload className="w-3 h-3 text-[#FFC21A]" />
                              <span>Choose File</span>
                              <input
                                type="file"
                                accept="image/*"
                                className="hidden"
                                onChange={(e) =>
                                  handleImageFileChange('battery_image', e.target.files[0])
                                }
                              />
                            </label>
                            <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                          </>
                        )}
                      </div>
                    </div>

                    {/* CHARGING PORT VIEW */}
                    <div>
                      <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        CHARGING PORT VIEW
                      </label>
                      <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                        {formData.charging_port_image ? (
                          <div className="relative group">
                            <img
                              src={resolveImageUrl(formData.charging_port_image)}
                              alt="Port"
                              className="max-h-20 object-contain rounded-lg"
                            />
                            <button
                              type="button"
                              onClick={() =>
                                setFormData({ ...formData, charging_port_image: '' })
                              }
                              className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                            >
                              <X className="w-3 h-3" />
                            </button>
                          </div>
                        ) : (
                          <>
                            <Zap className="w-5 h-5 text-gray-300 mb-1.5" />
                            <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                              <Upload className="w-3 h-3 text-[#FFC21A]" />
                              <span>Choose File</span>
                              <input
                                type="file"
                                accept="image/*"
                                className="hidden"
                                onChange={(e) =>
                                  handleImageFileChange('charging_port_image', e.target.files[0])
                                }
                              />
                            </label>
                            <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                          </>
                        )}
                      </div>
                    </div>

                    {/* CHARGING IMAGE */}
                    <div>
                      <label className="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">
                        SCOOTER CHARGING VIEW
                      </label>
                      <div className="border-2 border-dashed border-gray-200 rounded-2xl p-3 text-center bg-[#FAFCFF] flex flex-col items-center justify-center min-h-[130px] hover:border-[#FFC21A] transition">
                        {formData.charging_image ? (
                          <div className="relative group">
                            <img
                              src={resolveImageUrl(formData.charging_image)}
                              alt="Charging"
                              className="max-h-20 object-contain rounded-lg"
                            />
                            <button
                              type="button"
                              onClick={() => setFormData({ ...formData, charging_image: '' })}
                              className="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full shadow"
                            >
                              <X className="w-3 h-3" />
                            </button>
                          </div>
                        ) : (
                          <>
                            <Zap className="w-5 h-5 text-gray-300 mb-1.5" />
                            <label className="cursor-pointer bg-[#0B1F3A] hover:bg-[#142B4E] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1 shadow-2xs">
                              <Upload className="w-3 h-3 text-[#FFC21A]" />
                              <span>Choose File</span>
                              <input
                                type="file"
                                accept="image/*"
                                className="hidden"
                                onChange={(e) =>
                                  handleImageFileChange('charging_image', e.target.files[0])
                                }
                              />
                            </label>
                            <span className="text-[10px] text-gray-400 mt-1">No file chosen</span>
                          </>
                        )}
                      </div>
                    </div>
                  </div>
                )}
              </div>

              {/* DESCRIPTION & HIGHLIGHTS */}
              <div>
                <label className="block text-[11px] font-black text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                  Description &amp; Highlights
                </label>
                <textarea
                  rows="3"
                  value={formData.description}
                  onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                  placeholder="Condition, special comfort features, fuel policy..."
                  className="w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
                />
              </div>

              {/* Checkboxes matching Reference Image 1 + Driver Availability */}
              <div className="flex flex-col sm:flex-row sm:items-center gap-4 pt-1 flex-wrap">
                <label className="flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer select-none">
                  <input
                    type="checkbox"
                    checked={formData.driver_available ?? true}
                    onChange={(e) =>
                      setFormData({ ...formData, driver_available: e.target.checked })
                    }
                    className="w-4 h-4 rounded text-[#0B1F3A] border-gray-300 focus:ring-[#FFC21A]"
                  />
                  <span>Chauffeur / Driver Option Available</span>
                </label>

                <label className="flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer select-none">
                  <input
                    type="checkbox"
                    checked={formData.is_featured}
                    onChange={(e) =>
                      setFormData({ ...formData, is_featured: e.target.checked })
                    }
                    className="w-4 h-4 rounded text-[#0B1F3A] border-gray-300 focus:ring-[#FFC21A]"
                  />
                  <span>Mark as Featured (Display on Homepage)</span>
                </label>

                <label className="flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer select-none">
                  <input
                    type="checkbox"
                    checked={formData.available}
                    onChange={(e) =>
                      setFormData({ ...formData, available: e.target.checked })
                    }
                    className="w-4 h-4 rounded text-[#0B1F3A] border-gray-300 focus:ring-[#FFC21A]"
                  />
                  <span>Immediately Available for Customer Booking</span>
                </label>
              </div>

              {/* Bottom Buttons matching Reference Image 1 */}
              <div className="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button
                  type="button"
                  onClick={() => setModalOpen(false)}
                  className="px-5 py-2.5 text-xs font-bold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={formSubmitting}
                  className="px-6 py-2.5 text-xs font-bold bg-[#0B1F3A] hover:bg-[#142B4E] text-white rounded-xl shadow-xs transition flex items-center gap-2 cursor-pointer"
                >
                  {formSubmitting && (
                    <div className="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin" />
                  )}
                  <span>{editingVehicle ? 'Update Vehicle' : 'Register Vehicle'}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Delete Confirmation Modal */}
      <ConfirmationModal
        isOpen={!!deletingVehicle}
        title="Delete Vehicle"
        message={`Are you sure you want to permanently delete "${deletingVehicle?.name}" (${deletingVehicle?.brand})? All associated bookings and availability records will be affected.`}
        confirmText="Yes, Delete Vehicle"
        cancelText="Cancel"
        confirmVariant="danger"
        loading={deleteLoading}
        onConfirm={handleDeleteConfirm}
        onCancel={() => setDeletingVehicle(null)}
      />
    </div>
  )
}
