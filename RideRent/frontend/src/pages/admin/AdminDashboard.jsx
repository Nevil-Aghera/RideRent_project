import React, { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import {
  Calendar,
  IndianRupee,
  Users,
  Car,
  TrendingUp,
  ArrowUpRight,
} from 'lucide-react'
import {
  ResponsiveContainer,
  LineChart,
  Line,
  XAxis,
  YAxis,
  Tooltip,
  CartesianGrid,
  PieChart,
  Pie,
  Cell,
  Legend,
} from 'recharts'
import api from '../../api'
import { getLocalBookings } from '../../services/bookingService'

// Days of week line chart data matching Image 1 panel 1
const BOOKINGS_OVERVIEW_DATA = [
  { day: 'Mon', thisMonth: 180, lastMonth: 120 },
  { day: 'Tue', thisMonth: 340, lastMonth: 210 },
  { day: 'Wed', thisMonth: 420, lastMonth: 310 },
  { day: 'Thu', thisMonth: 390, lastMonth: 290 },
  { day: 'Fri', thisMonth: 580, lastMonth: 460 },
  { day: 'Sat', thisMonth: 510, lastMonth: 410 },
  { day: 'Sun', thisMonth: 690, lastMonth: 540 },
]

// Donut data: Car 65%, Bike 35% matching Image 1 panel 1
const VEHICLE_PIE_DATA = [
  { name: 'Car', value: 65, color: '#3B82F6' },
  { name: 'Bike', value: 35, color: '#F59E0B' },
]

export default function AdminDashboard() {
  const [stats, setStats] = useState(null)
  const localBookings = getLocalBookings()

  useEffect(() => {
    api
      .get('/admin/stats')
      .then((res) => {
        if (res.data) setStats(res.data)
      })
      .catch(() => {})
  }, [])

  const totalBookingsDisplay = stats?.total_bookings ? stats.total_bookings.toLocaleString('en-IN') : '1,248'
  const totalRevenueDisplay = stats?.total_revenue ? `₹${Number(stats.total_revenue).toLocaleString('en-IN')}` : '₹8,45,230'
  const totalCustomersDisplay = stats?.total_users ? stats.total_users.toLocaleString('en-IN') : '5,280'
  const totalVehiclesDisplay = stats?.total_vehicles ? stats.total_vehicles.toLocaleString('en-IN') : '214'

  return (
    <div className="space-y-8 text-[#0B1F3A]">
      {/* Header matching Image 1 panel 1 */}
      <div>
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
          Dashboard
        </h1>
        <p className="text-xs sm:text-sm text-gray-500 font-medium mt-0.5">
          Welcome to RideRent Admin Panel
        </p>
      </div>

      {/* Top 4 KPI Cards matching Image 1 panel 1 */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {/* Card 1: Total Bookings */}
        <div className="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-gray-100 flex items-center justify-between">
          <div>
            <span className="text-xs font-bold text-gray-400 block mb-1">
              Total Bookings
            </span>
            <span className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight block">
              {totalBookingsDisplay}
            </span>
            <span className="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 mt-1">
              <ArrowUpRight className="w-3.5 h-3.5 stroke-[3]" />
              <span>+12%</span>
            </span>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-[#EFF6FF] text-[#3B82F6] flex items-center justify-center shrink-0">
            <Calendar className="w-6 h-6" />
          </div>
        </div>

        {/* Card 2: Total Revenue */}
        <div className="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-gray-100 flex items-center justify-between">
          <div>
            <span className="text-xs font-bold text-gray-400 block mb-1">
              Total Revenue
            </span>
            <span className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight block">
              {totalRevenueDisplay}
            </span>
            <span className="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 mt-1">
              <ArrowUpRight className="w-3.5 h-3.5 stroke-[3]" />
              <span>+18%</span>
            </span>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-[#FFFBEB] text-[#F59E0B] flex items-center justify-center shrink-0">
            <IndianRupee className="w-6 h-6" />
          </div>
        </div>

        {/* Card 3: Total Customers */}
        <div className="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-gray-100 flex items-center justify-between">
          <div>
            <span className="text-xs font-bold text-gray-400 block mb-1">
              Total Customers
            </span>
            <span className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight block">
              {totalCustomersDisplay}
            </span>
            <span className="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 mt-1">
              <ArrowUpRight className="w-3.5 h-3.5 stroke-[3]" />
              <span>+10%</span>
            </span>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-[#EFF6FF] text-[#3B82F6] flex items-center justify-center shrink-0">
            <Users className="w-6 h-6" />
          </div>
        </div>

        {/* Card 4: Total Vehicles */}
        <div className="bg-white rounded-3xl p-5 sm:p-6 shadow-sm border border-gray-100 flex items-center justify-between">
          <div>
            <span className="text-xs font-bold text-gray-400 block mb-1">
              Total Vehicles
            </span>
            <span className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight block">
              {totalVehiclesDisplay}
            </span>
            <span className="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 mt-1">
              <ArrowUpRight className="w-3.5 h-3.5 stroke-[3]" />
              <span>+5%</span>
            </span>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#EA580C] flex items-center justify-center shrink-0">
            <Car className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* Two Charts Section matching Image 1 panel 1 */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {/* Chart 1: Bookings Overview (8 cols) */}
        <div className="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100">
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-base font-black text-[#0B1F3A] tracking-tight">
              Bookings Overview
            </h3>
            <div className="flex items-center gap-4 text-xs font-bold">
              <div className="flex items-center gap-1.5 text-[#3B82F6]">
                <span className="w-2.5 h-2.5 rounded-full bg-[#3B82F6]" />
                <span>This Month</span>
              </div>
              <div className="flex items-center gap-1.5 text-[#F59E0B]">
                <span className="w-2.5 h-2.5 rounded-full bg-[#F59E0B]" />
                <span>Last Month</span>
              </div>
            </div>
          </div>

          <div className="h-64 sm:h-72 w-full">
            <ResponsiveContainer width="100%" height="100%">
              <LineChart data={BOOKINGS_OVERVIEW_DATA} margin={{ top: 10, right: 20, left: -20, bottom: 0 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#F1F5F9" vertical={false} />
                <XAxis dataKey="day" stroke="#94A3B8" fontSize={11} tickLine={false} axisLine={false} />
                <YAxis stroke="#94A3B8" fontSize={11} tickLine={false} axisLine={false} domain={[0, 750]} />
                <Tooltip
                  contentStyle={{
                    backgroundColor: '#0B1F3A',
                    borderRadius: '16px',
                    border: 'none',
                    color: '#fff',
                    fontSize: '12px',
                    fontWeight: 'bold',
                  }}
                />
                <Line
                  type="monotone"
                  dataKey="thisMonth"
                  stroke="#3B82F6"
                  strokeWidth={3}
                  dot={{ r: 4, fill: '#3B82F6', strokeWidth: 2, stroke: '#fff' }}
                  activeDot={{ r: 6 }}
                />
                <Line
                  type="monotone"
                  dataKey="lastMonth"
                  stroke="#F59E0B"
                  strokeWidth={2}
                  strokeDasharray="4 4"
                  dot={{ r: 3, fill: '#F59E0B' }}
                />
              </LineChart>
            </ResponsiveContainer>
          </div>
        </div>

        {/* Chart 2: Booking by Vehicle (4 cols) */}
        <div className="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100">
          <div className="mb-4">
            <h3 className="text-base font-black text-[#0B1F3A] tracking-tight">
              Booking by Vehicle
            </h3>
          </div>

          <div className="h-64 sm:h-72 w-full flex items-center justify-center relative">
            <ResponsiveContainer width="100%" height="100%">
              <PieChart>
                <Pie
                  data={VEHICLE_PIE_DATA}
                  cx="50%"
                  cy="45%"
                  innerRadius={55}
                  outerRadius={80}
                  paddingAngle={4}
                  dataKey="value"
                >
                  {VEHICLE_PIE_DATA.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.color} />
                  ))}
                </Pie>
                <Tooltip
                  contentStyle={{
                    backgroundColor: '#0B1F3A',
                    borderRadius: '12px',
                    color: '#fff',
                    fontSize: '12px',
                    fontWeight: 'bold',
                  }}
                />
                <Legend
                  verticalAlign="bottom"
                  height={36}
                  formatter={(value, entry) => (
                    <span className="text-xs font-bold text-[#0B1F3A] mx-2">
                      {value} {value === 'Car' ? '65%' : '35%'}
                    </span>
                  )}
                />
              </PieChart>
            </ResponsiveContainer>
          </div>
        </div>
      </div>
    </div>
  )
}
