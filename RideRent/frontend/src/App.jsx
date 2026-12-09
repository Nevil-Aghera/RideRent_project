import { Routes, Route, Navigate } from 'react-router-dom'
import PublicLayout from './layouts/PublicLayout'
import AdminLayout from './layouts/AdminLayout'
import ProtectedRoute from './components/ProtectedRoute'
import AdminRoute from './components/AdminRoute'

// Public Pages
import HomePage from './pages/HomePage'
import VehiclesPage from './pages/VehiclesPage'
import VehicleDetailPage from './pages/VehicleDetailPage'
import BookingPage from './pages/BookingPage'
import LoginPage from './pages/LoginPage'
import RegisterPage from './pages/RegisterPage'
import AdminLoginPage from './pages/AdminLoginPage'
import AgentLoginPage from './pages/AgentLoginPage'
import MyBookingsPage from './pages/MyBookingsPage'
import AboutPage from './pages/AboutPage'
import ContactPage from './pages/ContactPage'
import BecomePartnerPage from './pages/BecomePartnerPage'
import DiagnosticsPage from './pages/DiagnosticsPage'
import WishlistPage from './pages/WishlistPage'
import HowItWorksPage from './pages/HowItWorksPage'
import AccessDeniedPage from './pages/AccessDeniedPage'
import NotFoundPage from './pages/NotFoundPage'

// Admin & Agent Pages
import AdminDashboard from './pages/admin/AdminDashboard'
import AdminVehicles from './pages/admin/AdminVehicles'
import AdminCustomers from './pages/admin/AdminCustomers'
import AdminBookings from './pages/admin/AdminBookings'
import AdminPayments from './pages/admin/AdminPayments'
import AdminRides from './pages/admin/AdminRides'
import AdminCities from './pages/admin/AdminCities'
import AdminAgents from './pages/admin/AdminAgents'
import AdminSuperAdmins from './pages/admin/AdminSuperAdmins'
import AdminUsers from './pages/admin/AdminUsers'
import AdminMessages from './pages/admin/AdminMessages'
import AdminCommissions from './pages/admin/AdminCommissions'
import AdminReports from './pages/admin/AdminReports'
import AdminActivityLogs from './pages/admin/AdminActivityLogs'
import AdminDrivers from './pages/admin/AdminDrivers'
import AdminDocuments from './pages/admin/AdminDocuments'
import AdminSettings from './pages/admin/AdminSettings'
import ScrollToTop from './components/ScrollToTop'

export default function App() {
  return (
    <>
      <ScrollToTop />
      <Routes>
        {/* Dedicated Admin & Agent Login Routes */}
        <Route path="/admin/login" element={<AdminLoginPage />} />
        <Route path="/super-admin/login" element={<AdminLoginPage />} />
        <Route path="/agent/login" element={<AgentLoginPage />} />

        {/* Public Routes with Navbar & Footer */}
        <Route element={<PublicLayout />}>
          <Route path="/" element={<HomePage />} />
          <Route path="/city" element={<Navigate to="/vehicles" replace />} />
          <Route path="/city/:cityName" element={<Navigate to="/vehicles" replace />} />
          <Route path="/city/:city" element={<Navigate to="/vehicles" replace />} />
          <Route path="/rent/:city/:vehicleType" element={<Navigate to="/vehicles" replace />} />
          <Route path="/bike-rental-:citySlug" element={<Navigate to="/vehicles" replace />} />
          <Route path="/how-it-works" element={<HowItWorksPage />} />
          <Route path="/howitworks" element={<HowItWorksPage />} />
          <Route path="/vehicles" element={<VehiclesPage />} />
          <Route path="/fleet" element={<Navigate to="/vehicles" replace />} />
          <Route path="/explore" element={<Navigate to="/vehicles" replace />} />
          <Route path="/all-vehicles" element={<Navigate to="/vehicles" replace />} />
          <Route path="/vehicle" element={<Navigate to="/vehicles" replace />} />
          <Route path="/car" element={<VehiclesPage defaultType="car" />} />
          <Route path="/cars" element={<VehiclesPage defaultType="car" />} />
          <Route path="/bike" element={<VehiclesPage defaultType="bike" />} />
          <Route path="/bikes" element={<VehiclesPage defaultType="bike" />} />
          <Route path="/scooters" element={<VehiclesPage defaultType="bike" />} />
          <Route path="/activa" element={<VehiclesPage defaultType="bike" />} />
          <Route path="/vehicles/:id" element={<VehicleDetailPage />} />
          <Route path="/vehicle/:id" element={<VehicleDetailPage />} />
          <Route path="/car/:id" element={<VehicleDetailPage defaultType="car" />} />
          <Route path="/cars/:id" element={<VehicleDetailPage defaultType="car" />} />
          <Route path="/bike/:id" element={<VehicleDetailPage defaultType="bike" />} />
          <Route path="/bikes/:id" element={<VehicleDetailPage defaultType="bike" />} />
          <Route path="/checkout/:type/:id" element={<BookingPage />} />
          <Route path="/checkout/:id" element={<BookingPage />} />
          <Route path="/checkout" element={<BookingPage />} />
          <Route path="/booking/:type/:id" element={<BookingPage />} />
          <Route path="/booking/:vehicleId" element={<BookingPage />} />
          <Route path="/booking/:id" element={<BookingPage />} />
          <Route path="/booking" element={<BookingPage />} />
          <Route path="/book/:type/:id" element={<BookingPage />} />
          <Route path="/book/:id" element={<BookingPage />} />
          <Route path="/book/:vehicleId" element={<BookingPage />} />
          <Route path="/book" element={<BookingPage />} />
          <Route path="/login" element={<LoginPage />} />
          <Route path="/register" element={<RegisterPage />} />
          <Route path="/about" element={<AboutPage />} />
          <Route path="/contact" element={<ContactPage />} />
          <Route path="/become-partner" element={<BecomePartnerPage />} />
          <Route path="/become-a-partner" element={<BecomePartnerPage />} />
          <Route path="/faqs" element={<Navigate to="/" replace />} />
          <Route path="/faq" element={<Navigate to="/" replace />} />
          <Route path="/diagnostics" element={<DiagnosticsPage />} />
          <Route path="/wishlist" element={<WishlistPage />} />
          <Route path="/access-denied" element={<AccessDeniedPage />} />

          {/* Customer Bookings Route */}
          <Route path="/my-bookings" element={<MyBookingsPage />} />
        </Route>

        {/* Unified Admin & Sub-Agent Protected Routes */}
        <Route
          path="/admin"
          element={
            <AdminRoute>
              <AdminLayout />
            </AdminRoute>
          }
        >
          {/* 1. Dashboard */}
          <Route index element={<AdminDashboard />} />

          {/* 2. Product List / Vehicles */}
          <Route
            path="vehicles"
            element={
              <AdminRoute module="vehicles">
                <AdminVehicles />
              </AdminRoute>
            }
          />

          {/* 3. Customer Data */}
          <Route
            path="customers"
            element={
              <AdminRoute module="customers">
                <AdminCustomers />
              </AdminRoute>
            }
          />

          {/* 4. Bookings */}
          <Route
            path="bookings"
            element={
              <AdminRoute module="bookings">
                <AdminBookings />
              </AdminRoute>
            }
          />

          {/* 4.5 Payments */}
          <Route
            path="payments"
            element={
              <AdminRoute module="bookings">
                <AdminPayments />
              </AdminRoute>
            }
          />

          {/* 5. Rides */}
          <Route
            path="rides"
            element={
              <AdminRoute module="rides">
                <AdminRides />
              </AdminRoute>
            }
          />

          {/* 6. Cities / Branches */}
          <Route path="cities" element={<AdminCities />} />

          {/* 7. Sub-Agent Management */}
          <Route path="agents" element={<AdminAgents />} />
          <Route path="sub-agents" element={<AdminAgents />} />

          {/* 8. Super Admin Management */}
          <Route path="super-admins" element={<AdminSuperAdmins />} />

          {/* 9. Commissions Ledger */}
          <Route path="commissions" element={<AdminCommissions />} />

          {/* 10. Reports & Analytics */}
          <Route path="reports" element={<AdminReports />} />

          {/* 11. Activity Logs & Audit Trail */}
          <Route path="activity-logs" element={<AdminActivityLogs />} />

          {/* 12. Employees, Documents, Settings */}
          <Route path="employees" element={<AdminDrivers />} />
          <Route path="documents" element={<AdminDocuments />} />
          <Route path="settings" element={<AdminSettings />} />

          {/* Legacy / Helper routes */}
          <Route path="users" element={<AdminUsers />} />
          <Route path="messages" element={<AdminMessages />} />
        </Route>

        {/* Super-Admin Alias Routes (/super-admin/*) */}
        <Route
          path="/super-admin"
          element={
            <AdminRoute>
              <AdminLayout />
            </AdminRoute>
          }
        >
          <Route index element={<AdminDashboard />} />
          <Route path="vehicles" element={<AdminRoute module="vehicles"><AdminVehicles /></AdminRoute>} />
          <Route path="customers" element={<AdminRoute module="customers"><AdminCustomers /></AdminRoute>} />
          <Route path="bookings" element={<AdminRoute module="bookings"><AdminBookings /></AdminRoute>} />
          <Route path="payments" element={<AdminRoute module="bookings"><AdminPayments /></AdminRoute>} />
          <Route path="rides" element={<AdminRoute module="rides"><AdminRides /></AdminRoute>} />
          <Route path="cities" element={<AdminCities />} />
          <Route path="agents" element={<AdminAgents />} />
          <Route path="sub-agents" element={<AdminAgents />} />
          <Route path="super-admins" element={<AdminSuperAdmins />} />
          <Route path="commissions" element={<AdminCommissions />} />
          <Route path="reports" element={<AdminReports />} />
          <Route path="activity-logs" element={<AdminActivityLogs />} />
          <Route path="employees" element={<AdminDrivers />} />
          <Route path="documents" element={<AdminDocuments />} />
          <Route path="settings" element={<AdminSettings />} />
          <Route path="users" element={<AdminUsers />} />
          <Route path="messages" element={<AdminMessages />} />
          <Route path="*" element={<Navigate to="/admin" replace />} />
        </Route>

        {/* Agent Alias Routes (/agent/*) */}
        <Route
          path="/agent"
          element={
            <AdminRoute>
              <AdminLayout />
            </AdminRoute>
          }
        >
          <Route index element={<AdminDashboard />} />
          <Route path="vehicles" element={<AdminRoute module="vehicles"><AdminVehicles /></AdminRoute>} />
          <Route path="customers" element={<AdminRoute module="customers"><AdminCustomers /></AdminRoute>} />
          <Route path="bookings" element={<AdminRoute module="bookings"><AdminBookings /></AdminRoute>} />
          <Route path="payments" element={<AdminRoute module="bookings"><AdminPayments /></AdminRoute>} />
          <Route path="rides" element={<AdminRoute module="rides"><AdminRides /></AdminRoute>} />
          <Route path="agents" element={<AdminAgents />} />
          <Route path="commissions" element={<AdminCommissions />} />
          <Route path="reports" element={<AdminReports />} />
          <Route path="activity-logs" element={<AdminActivityLogs />} />
          <Route path="cities" element={<AdminCities />} />
          <Route path="*" element={<Navigate to="/admin" replace />} />
        </Route>

        {/* 404 Route */}
        <Route path="*" element={<PublicLayout />}>
          <Route path="*" element={<NotFoundPage />} />
        </Route>
      </Routes>
    </>
  )
}
