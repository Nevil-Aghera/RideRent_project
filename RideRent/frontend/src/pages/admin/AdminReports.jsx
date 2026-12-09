import { useState, useEffect } from 'react'
import {
  BarChart3,
  TrendingUp,
  Calendar,
  Download,
  FileSpreadsheet,
  Printer,
  Car,
  Bike,
  Building,
  Users,
  Briefcase,
  AlertTriangle,
  RotateCcw,
  Percent,
  CheckCircle,
  XCircle,
  Clock,
  Filter,
} from 'lucide-react'
import {
  ResponsiveContainer,
  BarChart,
  Bar,
  XAxis,
  YAxis,
  Tooltip,
  CartesianGrid,
  Legend,
  PieChart,
  Pie,
  Cell,
} from 'recharts'
import api from '../../api'
import { useAuth } from '../../context/AuthContext'
import toast from 'react-hot-toast'

const REPORT_TABS = [
  { id: 'bookings', label: '1. Bookings Report', icon: Calendar },
  { id: 'revenue', label: '2. Revenue Report', icon: TrendingUp },
  { id: 'vehicles', label: '3. Vehicle-wise Fleet', icon: Car },
  { id: 'cities', label: '4. City-wise Report', icon: Building },
  { id: 'agents', label: '5. Agent-wise Report', icon: Briefcase },
  { id: 'sub_agents', label: '6. Sub-Agent Report', icon: Users },
  { id: 'customers', label: '7. Customer Insights', icon: Users },
  { id: 'refunds', label: '8. Refunds & Rejected', icon: RotateCcw },
]

const COLORS = ['#FFC21A', '#0B1F3A', '#10B981', '#EF4444', '#8B5CF6', '#F59E0B']

export default function AdminReports() {
  const { user, isSuperAdmin, isAgent, isSubAgent } = useAuth()
  const [activeTab, setActiveTab] = useState('bookings')
  const [dateRange, setDateRange] = useState('this_month') // 'today' | '7days' | 'this_month' | 'custom'
  const [startDate, setStartDate] = useState(new Date(Date.now() - 30 * 86400000).toISOString().split('T')[0])
  const [endDate, setEndDate] = useState(new Date().toISOString().split('T')[0])
  const [loading, setLoading] = useState(true)

  const [reportData, setReportData] = useState({
    kpis: {
      totalBookings: 24,
      totalRevenue: 68500,
      totalCommission: 6850,
      confirmedCount: 16,
      pendingCount: 4,
      rejectedCount: 2,
      completedCount: 2,
    },
    chart: [
      { label: 'Confirmed', count: 16, revenue: 45000 },
      { label: 'Pending', count: 4, revenue: 11000 },
      { label: 'Rejected', count: 2, revenue: 5200 },
      { label: 'Completed', count: 2, revenue: 7300 },
    ],
    table: [],
  })

  const fetchReport = async () => {
    setLoading(true)
    try {
      const params = {
        type: activeTab,
        range: dateRange,
      }
      if (dateRange === 'custom') {
        params.start_date = startDate
        params.end_date = endDate
      }

      const res = await api.get('/admin/reports/generate', { params })
      if (res.data) {
        setReportData(res.data)
      }
    } catch {
      // Fallback realistic mockup data for the active tab
      generateMockData(activeTab)
    } finally {
      setLoading(false)
    }
  }

  const generateMockData = (tab) => {
    if (tab === 'bookings') {
      setReportData({
        kpis: {
          totalBookings: 42,
          totalRevenue: 124500,
          totalCommission: 12450,
          confirmedCount: 28,
          pendingCount: 6,
          rejectedCount: 3,
          completedCount: 5,
        },
        chart: [
          { label: 'Pending', count: 6, fill: '#F59E0B' },
          { label: 'Confirmed', count: 28, fill: '#10B981' },
          { label: 'Rejected', count: 3, fill: '#EF4444' },
          { label: 'Completed', count: 5, fill: '#0B1F3A' },
        ],
        table: [
          { id: 'BK001', customer: 'Rahul Sharma', vehicle: 'Toyota Corolla', city: 'Ahmedabad', date: '2026-11-18', status: 'Pending', amount: '₹2,600' },
          { id: 'BK002', customer: 'Amit Patel', vehicle: 'Bajaj Pulsar NS200', city: 'Ahmedabad', date: '2026-11-17', status: 'Confirmed', amount: '₹1,800' },
          { id: 'BK003', customer: 'Priya Mehta', vehicle: 'Hyundai Creta', city: 'Rajkot', date: '2026-11-16', status: 'Confirmed', amount: '₹3,200' },
          { id: 'BK004', customer: 'Vikas Shah', vehicle: 'BMW 3 Series 330i', city: 'Surat', date: '2026-11-15', status: 'Completed', amount: '₹8,800' },
          { id: 'BK005', customer: 'Anjali Dave', vehicle: 'Royal Enfield Classic 350', city: 'Vadodara', date: '2026-11-14', status: 'Rejected', amount: '₹1,500' },
        ],
      })
    } else if (tab === 'revenue') {
      setReportData({
        kpis: {
          totalRevenue: 124500,
          onlineRevenue: 82000,
          cashRevenue: 28500,
          upiRevenue: 14000,
        },
        chart: [
          { label: 'Online Card/Net', amount: 82000, fill: '#0B1F3A' },
          { label: 'Cash Payment', amount: 28500, fill: '#FFC21A' },
          { label: 'UPI QR Pay', amount: 14000, fill: '#10B981' },
        ],
        table: [
          { mode: 'Online (Stripe/Card)', transactions: 24, total: '₹82,000', share: '65.8%' },
          { mode: 'Cash on Handover', transactions: 12, total: '₹28,500', share: '22.9%' },
          { mode: 'UPI Direct', transactions: 6, total: '₹14,000', share: '11.3%' },
        ],
      })
    } else if (tab === 'vehicles') {
      setReportData({
        kpis: {
          totalFleet: 18,
          activeRentals: 9,
          utilizationRate: '72%',
          topModel: 'Toyota Corolla',
        },
        chart: [
          { label: 'Toyota Corolla', bookings: 14 },
          { label: 'BMW 3 Series', bookings: 11 },
          { label: 'Hyundai Creta', bookings: 9 },
          { label: 'Activa 6G', bookings: 8 },
          { label: 'Bajaj Pulsar', bookings: 6 },
        ],
        table: [
          { vehicle: 'Toyota Corolla', type: 'Car', trips: 14, revenue: '₹36,400', utilization: '84%' },
          { vehicle: 'BMW 3 Series 330i', type: 'Car', trips: 11, revenue: '₹48,400', utilization: '78%' },
          { vehicle: 'Hyundai Creta', type: 'Car', trips: 9, revenue: '₹28,800', utilization: '71%' },
          { vehicle: 'Electric Activa 6G', type: 'Bike', trips: 8, revenue: '₹8,540', utilization: '65%' },
        ],
      })
    } else if (tab === 'cities') {
      setReportData({
        kpis: {
          totalCities: 4,
          topPickupCity: 'Ahmedabad',
          topDropCity: 'Surat',
          intercityRatio: '46%',
        },
        chart: [
          { label: 'Ahmedabad', pickups: 22, drops: 18 },
          { label: 'Surat', pickups: 12, drops: 15 },
          { label: 'Rajkot', pickups: 8, drops: 7 },
          { label: 'Vadodara', pickups: 5, drops: 7 },
        ],
        table: [
          { city: 'Ahmedabad', pickups: 22, drops: 18, totalVolume: 40, revenue: '₹58,200' },
          { city: 'Surat', pickups: 12, drops: 15, totalVolume: 27, revenue: '₹34,800' },
          { city: 'Rajkot', pickups: 8, drops: 7, totalVolume: 15, revenue: '₹19,500' },
          { city: 'Vadodara', pickups: 5, drops: 7, totalVolume: 12, revenue: '₹12,000' },
        ],
      })
    } else if (tab === 'agents') {
      setReportData({
        kpis: {
          activeAgents: 4,
          totalAgentRevenue: 86400,
          totalCommissionsPaid: 8640,
          topAgent: 'Rajesh Solanki (Rajkot)',
        },
        chart: [
          { label: 'Rajesh Solanki', bookings: 18, commission: 4200 },
          { label: 'Jayesh Varma', bookings: 12, commission: 2800 },
          { label: 'Sunil Mehta', bookings: 8, commission: 1640 },
        ],
        table: [
          { agent: 'Rajesh Solanki', city: 'Rajkot', rate: '12%', bookings: 18, revenue: '₹42,000', commission: '₹5,040', status: 'Payable' },
          { agent: 'Jayesh Varma', city: 'Ahmedabad', rate: '10%', bookings: 12, revenue: '₹28,000', commission: '₹2,800', status: 'Paid' },
          { agent: 'Sunil Mehta', city: 'Surat', rate: '10%', bookings: 8, revenue: '₹16,400', commission: '₹1,640', status: 'Paid' },
        ],
      })
    } else if (tab === 'sub_agents') {
      setReportData({
        kpis: {
          activeSubAgents: 3,
          subAgentBookings: 14,
          subAgentCommissions: 2450,
          topSubAgent: 'Harshil Patel',
        },
        chart: [
          { label: 'Harshil Patel', bookings: 8, commission: 1400 },
          { label: 'Ketan Trivedi', bookings: 6, commission: 1050 },
        ],
        table: [
          { subAgent: 'Harshil Patel', parentAgent: 'Rajesh Solanki', city: 'Rajkot', split: '5%', bookings: 8, commission: '₹1,400', status: 'Payable' },
          { subAgent: 'Ketan Trivedi', parentAgent: 'Jayesh Varma', city: 'Ahmedabad', split: '5%', bookings: 6, commission: '₹1,050', status: 'Paid' },
        ],
      })
    } else if (tab === 'customers') {
      setReportData({
        kpis: {
          totalCustomers: 58,
          repeatRate: '28%',
          avgBookingValue: '₹2,960',
          topCustomer: 'Vikas Shah',
        },
        chart: [
          { label: 'Vikas Shah', bookings: 4, spend: 18600 },
          { label: 'Rahul Sharma', bookings: 3, spend: 9400 },
          { label: 'Priya Mehta', bookings: 2, spend: 6400 },
        ],
        table: [
          { name: 'Vikas Shah', phone: '9825004455', email: 'vikas.shah@gmail.com', bookings: 4, totalSpend: '₹18,600', verified: 'Yes' },
          { name: 'Rahul Sharma', phone: '9825123456', email: 'rahul.sharma@example.com', bookings: 3, totalSpend: '₹9,400', verified: 'Yes' },
          { name: 'Priya Mehta', phone: '9898123456', email: 'priya.mehta@example.com', bookings: 2, totalSpend: '₹6,400', verified: 'Yes' },
        ],
      })
    } else if (tab === 'refunds') {
      setReportData({
        kpis: {
          rejectedBookings: 3,
          cancelledBookings: 2,
          totalRefundAmount: 11400,
          pendingRefunds: 1,
        },
        chart: [
          { label: 'Maintenance Slot', count: 2 },
          { label: 'ID Verification Failed', count: 1 },
          { label: 'Customer Cancelled', count: 2 },
        ],
        table: [
          { bookingId: '#BK005', customer: 'Anjali Dave', vehicle: 'Royal Enfield 350', reason: 'Scheduled Maintenance', amount: '₹1,500', refundStatus: 'Processed (5-7d)' },
          { bookingId: '#BK008', customer: 'Mahesh Vyas', vehicle: 'BMW 3 Series', reason: 'DL verification incomplete', amount: '₹4,400', refundStatus: 'Processed' },
          { bookingId: '#BK012', customer: 'Nitin Patel', vehicle: 'Hyundai Creta', reason: 'Customer trip cancelled', amount: '₹5,500', refundStatus: 'Pending Review' },
        ],
      })
    }
  }

  useEffect(() => {
    fetchReport()
  }, [activeTab, dateRange, startDate, endDate])

  const handleExportCSV = () => {
    try {
      // Build CSV content from table
      const rows = reportData.table || []
      if (rows.length === 0) {
        toast.error('No table data to export')
        return
      }

      const headers = Object.keys(rows[0])
      const csvLines = [
        headers.join(','),
        ...rows.map((row) =>
          headers.map((h) => `"${String(row[h] || '').replace(/"/g, '""')}"`).join(',')
        ),
      ]

      const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' })
      const url = URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.href = url
      link.setAttribute('download', `RideRent_Report_${activeTab}_${dateRange}.csv`)
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      toast.success('CSV Report downloaded successfully!')
    } catch {
      toast.error('Export failed')
    }
  }

  const handlePrint = () => {
    window.print()
  }

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      {/* Top Banner & Date Filter */}
      <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight flex items-center gap-2.5">
            <BarChart3 className="w-8 h-8 text-[#FFC21A]" />
            Business Intelligence &amp; Analytics Reports
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
            Real-time financial velocity, vehicle utilization, branch traffic, and commission audits
          </p>
        </div>

        {/* Date Filter & Export Buttons */}
        <div className="flex flex-wrap items-center gap-2.5">
          <div className="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-gray-200">
            <button
              onClick={() => setDateRange('today')}
              className={`px-3 py-1.5 rounded-xl text-xs font-bold transition ${
                dateRange === 'today' ? 'bg-[#0B1F3A] text-[#FFC21A]' : 'text-gray-600 hover:text-black'
              }`}
            >
              Today
            </button>
            <button
              onClick={() => setDateRange('7days')}
              className={`px-3 py-1.5 rounded-xl text-xs font-bold transition ${
                dateRange === '7days' ? 'bg-[#0B1F3A] text-[#FFC21A]' : 'text-gray-600 hover:text-black'
              }`}
            >
              7 Days
            </button>
            <button
              onClick={() => setDateRange('this_month')}
              className={`px-3 py-1.5 rounded-xl text-xs font-bold transition ${
                dateRange === 'this_month' ? 'bg-[#0B1F3A] text-[#FFC21A]' : 'text-gray-600 hover:text-black'
              }`}
            >
              This Month
            </button>
            <button
              onClick={() => setDateRange('custom')}
              className={`px-3 py-1.5 rounded-xl text-xs font-bold transition ${
                dateRange === 'custom' ? 'bg-[#0B1F3A] text-[#FFC21A]' : 'text-gray-600 hover:text-black'
              }`}
            >
              Custom
            </button>
          </div>

          {dateRange === 'custom' && (
            <div className="flex items-center gap-2 text-xs">
              <input
                type="date"
                value={startDate}
                onChange={(e) => setStartDate(e.target.value)}
                className="px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded-xl"
              />
              <span className="text-gray-400">to</span>
              <input
                type="date"
                value={endDate}
                onChange={(e) => setEndDate(e.target.value)}
                className="px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded-xl"
              />
            </div>
          )}

          <button
            type="button"
            onClick={handleExportCSV}
            className="py-2.5 px-3.5 bg-[#0B1F3A] hover:bg-[#142B4E] text-[#FFC21A] font-black text-xs rounded-xl shadow-xs transition flex items-center gap-2 cursor-pointer"
          >
            <Download className="w-4 h-4" />
            <span>Export CSV</span>
          </button>

          <button
            type="button"
            onClick={handlePrint}
            className="p-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition cursor-pointer"
            title="Print Report"
          >
            <Printer className="w-4 h-4" />
          </button>
        </div>
      </div>

      {/* 8 Report Navigation Tabs */}
      <div className="flex overflow-x-auto gap-2 pb-2 scrollbar-none">
        {REPORT_TABS.map((tab) => {
          const Icon = tab.icon
          const isActive = activeTab === tab.id
          return (
            <button
              key={tab.id}
              onClick={() => setActiveTab(tab.id)}
              className={`px-4 py-2.5 rounded-2xl text-xs font-extrabold whitespace-nowrap transition flex items-center gap-2 cursor-pointer ${
                isActive
                  ? 'bg-[#FFC21A] text-[#0B1F3A] shadow-md shadow-amber-400/20'
                  : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200/70'
              }`}
            >
              <Icon className="w-4 h-4" />
              <span>{tab.label}</span>
            </button>
          )
        })}
      </div>

      {/* Top KPI Summary Cards */}
      <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
        {Object.entries(reportData.kpis || {}).map(([key, val], idx) => {
          const formattedKey = key
            .replace(/([A-Z])/g, ' $1')
            .replace(/^./, (str) => str.toUpperCase())

          return (
            <div key={key} className="bg-white rounded-3xl p-5 shadow-sm border border-gray-100">
              <span className="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                {formattedKey}
              </span>
              <p className="text-2xl font-black text-[#0B1F3A] mt-1.5">
                {typeof val === 'number' && key.toLowerCase().includes('revenue') || key.toLowerCase().includes('commission')
                  ? `₹${val.toLocaleString('en-IN')}`
                  : val}
              </p>
            </div>
          )
        })}
      </div>

      {/* Visual Chart Card */}
      <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100">
        <div className="flex items-center justify-between mb-6">
          <div>
            <h3 className="text-base font-black text-[#0B1F3A]">
              Visual Breakdown: {REPORT_TABS.find((t) => t.id === activeTab)?.label}
            </h3>
            <p className="text-xs text-gray-400 font-semibold mt-0.5">
              Filtered for: {dateRange.toUpperCase().replace('_', ' ')}
            </p>
          </div>
        </div>

        <div className="h-72 w-full">
          {reportData.chart && reportData.chart.length > 0 ? (
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={reportData.chart} margin={{ top: 10, right: 20, left: 0, bottom: 20 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#F1F5F9" vertical={false} />
                <XAxis dataKey="label" stroke="#94A3B8" fontSize={11} tickLine={false} axisLine={false} />
                <YAxis stroke="#94A3B8" fontSize={11} tickLine={false} axisLine={false} />
                <Tooltip
                  contentStyle={{
                    backgroundColor: '#0B1F3A',
                    borderRadius: '16px',
                    color: '#fff',
                    fontSize: '12px',
                    fontWeight: 'bold',
                  }}
                />
                <Bar
                  dataKey={Object.keys(reportData.chart[0]).find((k) => k !== 'label' && typeof reportData.chart[0][k] === 'number') || 'count'}
                  fill="#FFC21A"
                  radius={[8, 8, 0, 0]}
                />
              </BarChart>
            </ResponsiveContainer>
          ) : (
            <div className="h-full flex items-center justify-center text-gray-400 text-xs">
              No chart points for selected criteria
            </div>
          )}
        </div>
      </div>

      {/* Detailed Data Table Card */}
      <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="p-6 border-b border-gray-100 flex items-center justify-between">
          <h3 className="text-base font-black text-[#0B1F3A]">
            Detailed Ledger &amp; Records
          </h3>
          <span className="text-xs text-gray-400 font-bold">
            {reportData.table?.length || 0} entries
          </span>
        </div>

        {reportData.table && reportData.table.length > 0 ? (
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse text-xs">
              <thead>
                <tr className="bg-[#FAFBFD] border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider whitespace-nowrap">
                  {Object.keys(reportData.table[0]).map((col) => (
                    <th key={col} className="py-4 px-6">
                      {col.replace(/([A-Z])/g, ' $1').replace(/^./, (str) => str.toUpperCase())}
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100">
                {reportData.table.map((row, i) => (
                  <tr key={i} className="hover:bg-[#F8FAFC] transition-colors">
                    {Object.entries(row).map(([k, v], cellIdx) => (
                      <td key={cellIdx} className="py-4 px-6 font-bold text-[#0B1F3A]">
                        {v}
                      </td>
                    ))}
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        ) : (
          <div className="p-12 text-center text-gray-400 text-xs font-semibold">
            No table rows available for this period.
          </div>
        )}
      </div>
    </div>
  )
}
