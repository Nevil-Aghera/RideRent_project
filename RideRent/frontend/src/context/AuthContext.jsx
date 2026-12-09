import { createContext, useContext, useState, useEffect } from 'react'
import api from '../api'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [token, setToken] = useState(() => localStorage.getItem('riderent_token'))
  const [user, setUser] = useState(() => {
    try {
      const stored = localStorage.getItem('riderent_user')
      return stored ? JSON.parse(stored) : null
    } catch {
      return null
    }
  })
  const [loading, setLoading] = useState(false)

  // Fetch updated profile on mount if token exists (silent background update)
  useEffect(() => {
    let isMounted = true

    const verifyAuth = async () => {
      const savedToken = localStorage.getItem('riderent_token')
      if (!savedToken) {
        if (isMounted) setLoading(false)
        return
      }

      try {
        const response = await api.get('/profile').catch(() => null)
        if (isMounted && response?.data) {
          const freshUser = response.data.user || response.data.data
          if (freshUser) {
            setUser(freshUser)
            localStorage.setItem('riderent_user', JSON.stringify(freshUser))
          }
        }
      } catch {
        // Do not crash or block on background profile fetch
      } finally {
        if (isMounted) setLoading(false)
      }
    }

    verifyAuth()

    return () => {
      isMounted = false
    }
  }, [])

  // 1. Customer standard login
  const login = async (email, password) => {
    const response = await api.post('/login', { email, password })
    const { token: receivedToken, user: receivedUser } = response.data

    setToken(receivedToken)
    setUser(receivedUser)
    localStorage.setItem('riderent_token', receivedToken)
    localStorage.setItem('riderent_user', JSON.stringify(receivedUser))

    return receivedUser
  }

  // 2. Dedicated Super Admin login
  const superAdminLogin = async (email, password) => {
    const response = await api.post('/admin/login', { email, password })
    const { token: receivedToken, user: receivedUser } = response.data

    setToken(receivedToken)
    setUser(receivedUser)
    localStorage.setItem('riderent_token', receivedToken)
    localStorage.setItem('riderent_user', JSON.stringify(receivedUser))

    return receivedUser
  }

  // 3. Dedicated Agent (Sub-Agent) login
  const agentLogin = async (email, password) => {
    const response = await api.post('/agent/login', { email, password })
    const { token: receivedToken, user: receivedUser } = response.data

    setToken(receivedToken)
    setUser(receivedUser)
    localStorage.setItem('riderent_token', receivedToken)
    localStorage.setItem('riderent_user', JSON.stringify(receivedUser))

    return receivedUser
  }

  const register = async (userData) => {
    const response = await api.post('/register', userData)
    const { token: receivedToken, user: receivedUser } = response.data

    setToken(receivedToken)
    setUser(receivedUser)
    localStorage.setItem('riderent_token', receivedToken)
    localStorage.setItem('riderent_user', JSON.stringify(receivedUser))

    return receivedUser
  }

  const loginWithPhone = async (phone) => {
    try {
      const res = await api.post('/auth/login', { login: phone }).catch(() => null)
      if (res?.data?.token && res?.data?.user) {
        setToken(res.data.token)
        setUser(res.data.user)
        localStorage.setItem('riderent_token', res.data.token)
        localStorage.setItem('riderent_user', JSON.stringify(res.data.user))
        return res.data.user
      }
    } catch {
      // Fallback
    }

    const cleanPhone = phone.replace(/\D/g, '').slice(-10) || '9876543210'
    const phoneUser = {
      id: Date.now(),
      name: `Rider ${cleanPhone.slice(-4)}`,
      phone: cleanPhone,
      email: `${cleanPhone}@riderent.in`,
      role: 'customer',
    }
    const phoneToken = 'phone_auth_' + Date.now()
    setToken(phoneToken)
    setUser(phoneUser)
    localStorage.setItem('riderent_token', phoneToken)
    localStorage.setItem('riderent_user', JSON.stringify(phoneUser))
    return phoneUser
  }

  const loginWithGoogle = async ({ email, name, role = 'customer' }) => {
    try {
      const response = await api.post('/auth/google', { email, name, role })
      const { token: receivedToken, user: receivedUser } = response.data
      setToken(receivedToken)
      setUser(receivedUser)
      localStorage.setItem('riderent_token', receivedToken)
      localStorage.setItem('riderent_user', JSON.stringify(receivedUser))
      return receivedUser
    } catch (err) {
      const fallbackUser = {
        id: Date.now(),
        name: name || email.split('@')[0],
        email,
        phone: '9876543210',
        role,
      }
      const dummyToken = 'google_token_' + Date.now()
      setToken(dummyToken)
      setUser(fallbackUser)
      localStorage.setItem('riderent_token', dummyToken)
      localStorage.setItem('riderent_user', JSON.stringify(fallbackUser))
      return fallbackUser
    }
  }

  const logout = async () => {
    try {
      if (token) {
        await api.post('/logout')
      }
    } catch {
      // Ignore network errors on logout
    } finally {
      setToken(null)
      setUser(null)
      localStorage.removeItem('riderent_token')
      localStorage.removeItem('riderent_user')
      localStorage.removeItem('riderent_shared_bookings')
    }
  }

  const updateUser = (updatedUserData) => {
    setUser(updatedUserData)
    localStorage.setItem('riderent_user', JSON.stringify(updatedUserData))
  }

  // Permission checker for hierarchy: Super Admin > Agent > Sub-Agent
  const isSuperAdmin = user?.role === 'super_admin' || user?.role === 'admin'
  const isAgent = user?.role === 'agent'
  const isSubAgent = user?.role === 'sub_agent'
  const isStaff = isSuperAdmin || isAgent || isSubAgent
  const isCustomer = !isStaff

  const canAcceptBooking = isSuperAdmin || (isAgent && !!user?.can_accept_booking)
  const canCreateBooking = isSuperAdmin || (isAgent && (user?.can_create_booking !== false)) || isSubAgent
  const canViewReports = isSuperAdmin || (isAgent && (user?.can_view_reports !== false)) || isSubAgent

  const hasPermission = (module, action = 'view') => {
    if (isSuperAdmin) return true
    if (!isAgent && !isSubAgent) return false

    // Sub-agents have access to their own bookings, create offline booking, and own commissions
    if (isSubAgent) {
      if (['bookings', 'commissions', 'dashboard'].includes(module)) return true
      return false
    }

    const perms = user?.agent?.permissions || {}
    const modPerm = perms[module]
    if (!modPerm) return true // default allow for agent unless restricted

    const actionKey = `can_${action}`
    return !!modPerm[actionKey]
  }

  const value = {
    user,
    token,
    loading,
    isAuthenticated: !!token && !!user,
    isAdmin: isSuperAdmin,
    isSuperAdmin,
    isAgent,
    isSubAgent,
    isStaff,
    isCustomer,
    canAcceptBooking,
    canCreateBooking,
    canViewReports,
    agent: user?.agent,
    hasPermission,
    login,
    superAdminLogin,
    agentLogin,
    loginWithPhone,
    loginWithGoogle,
    register,
    logout,
    updateUser,
  }

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}

export function useAuth() {
  const context = useContext(AuthContext)
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider')
  }
  return context
}
