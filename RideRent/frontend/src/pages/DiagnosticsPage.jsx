import { useState, useEffect } from 'react'
import {
  Activity,
  Database,
  CheckCircle2,
  AlertTriangle,
  RefreshCw,
  Server,
  Shield,
  Clock,
  Check,
  XCircle,
} from 'lucide-react'
import api, { API_BASE_URL } from '../api'
import { useAuth } from '../context/AuthContext'

export default function DiagnosticsPage() {
  const { user, token } = useAuth()
  const [results, setResults] = useState(null)
  const [loading, setLoading] = useState(false)

  const runAllChecks = async () => {
    setLoading(true)
    const report = {
      timestamp: new Date().toISOString(),
      apiBaseUrl: API_BASE_URL,
      authToken: token ? `${token.slice(0, 10)}...` : 'None',
      user: user || 'Guest',
      endpoints: {},
    }

    // 1. API Root GET /api
    try {
      const t0 = performance.now()
      const rootRes = await api.get('/')
      report.endpoints.apiRoot = {
        name: 'API Root (GET /api)',
        status: rootRes.status,
        durationMs: Math.round(performance.now() - t0),
        data: rootRes.data,
      }
    } catch (e) {
      report.endpoints.apiRoot = {
        name: 'API Root (GET /api)',
        status: e.response?.status || 0,
        error: e.response?.data?.message || e.message,
      }
    }

    // 2. Health GET /api/health
    try {
      const t0 = performance.now()
      const healthRes = await api.get('/health')
      report.endpoints.health = {
        name: 'Health Check (GET /api/health)',
        status: healthRes.status,
        durationMs: Math.round(performance.now() - t0),
        data: healthRes.data,
      }
    } catch (e) {
      report.endpoints.health = {
        name: 'Health Check (GET /api/health)',
        status: e.response?.status || 0,
        error: e.response?.data?.message || e.message,
      }
    }

    // 3. Database Check GET /api/db-check
    try {
      const t0 = performance.now()
      const dbRes = await api.get('/db-check')
      report.endpoints.dbCheck = {
        name: 'Database Connectivity (GET /api/db-check)',
        status: dbRes.status,
        durationMs: Math.round(performance.now() - t0),
        data: dbRes.data,
      }
    } catch (e) {
      report.endpoints.dbCheck = {
        name: 'Database Connectivity (GET /api/db-check)',
        status: e.response?.status || 0,
        error: e.response?.data?.message || e.message,
      }
    }

    // 4. Vehicles Catalog GET /api/vehicles
    try {
      const t0 = performance.now()
      const vehRes = await api.get('/vehicles')
      report.endpoints.vehicles = {
        name: 'Vehicle Fleet Catalog (GET /api/vehicles)',
        status: vehRes.status,
        durationMs: Math.round(performance.now() - t0),
        totalCount: vehRes.data?.meta?.total || vehRes.data?.data?.length || 0,
        sample: vehRes.data?.data?.[0]?.name || 'None',
      }
    } catch (e) {
      report.endpoints.vehicles = {
        name: 'Vehicle Fleet Catalog (GET /api/vehicles)',
        status: e.response?.status || 0,
        error: e.response?.data?.message || e.message,
      }
    }

    // 5. Cities & Hubs GET /api/cities
    try {
      const t0 = performance.now()
      const cityRes = await api.get('/cities')
      report.endpoints.cities = {
        name: 'Active Cities & Hubs (GET /api/cities)',
        status: cityRes.status,
        durationMs: Math.round(performance.now() - t0),
        citiesCount: Array.isArray(cityRes.data)
          ? cityRes.data.length
          : cityRes.data?.cities?.length || 0,
        data: cityRes.data,
      }
    } catch (e) {
      report.endpoints.cities = {
        name: 'Active Cities & Hubs (GET /api/cities)',
        status: e.response?.status || 0,
        error: e.response?.data?.message || e.message,
      }
    }

    // 6. User Profile GET /api/profile (if authenticated)
    if (token) {
      try {
        const t0 = performance.now()
        const profRes = await api.get('/profile')
        report.endpoints.profile = {
          name: 'Authenticated Profile (GET /api/profile)',
          status: profRes.status,
          durationMs: Math.round(performance.now() - t0),
          data: profRes.data?.user || profRes.data,
        }
      } catch (e) {
        report.endpoints.profile = {
          name: 'Authenticated Profile (GET /api/profile)',
          status: e.response?.status || 0,
          error: e.response?.data?.message || e.message,
        }
      }
    }

    setResults(report)
    setLoading(false)
  }

  // Automatically execute diagnostics on component mount
  useEffect(() => {
    runAllChecks()
  }, [])

  // Evaluate real live metrics
  const isApiOnline = results?.endpoints?.apiRoot?.status === 200 || results?.endpoints?.health?.status === 200
  const isDbConnected =
    results?.endpoints?.dbCheck?.status === 200 &&
    results?.endpoints?.dbCheck?.data?.status === 'connected'

  return (
    <div className="bg-[#F5F7FA] min-h-screen py-12">
      <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
          <div>
            <div className="flex items-center gap-2">
              <Activity className="w-6 h-6 text-[#1E6FE0]" />
              <h1 className="text-3xl font-black text-[#0B1F3A]">API &amp; System Diagnostics</h1>
            </div>
            <p className="text-sm text-gray-500 mt-1">
              Live verification of Laravel REST API endpoints, MySQL database connectivity, and Sanctum authentication
            </p>
          </div>

          <button
            onClick={runAllChecks}
            disabled={loading}
            className="px-6 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-bold text-sm rounded-xl transition shadow flex items-center gap-2 self-start sm:self-auto cursor-pointer disabled:opacity-50"
          >
            <RefreshCw className={`w-4 h-4 ${loading ? 'animate-spin' : ''}`} />
            <span>{loading ? 'Testing Endpoints...' : 'Run Diagnostics'}</span>
          </button>
        </div>

        {/* Real-time Status Overview Cards */}
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
          
          {/* 1. Backend API Status */}
          <div className="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs flex flex-col justify-between">
            <div>
              <span className="text-xs uppercase font-bold text-gray-400">Backend API Endpoint</span>
              <p className="text-base font-bold text-[#0B1F3A] mt-1 truncate" title={API_BASE_URL}>
                {API_BASE_URL}
              </p>
            </div>
            <div className="mt-4">
              {loading ? (
                <span className="inline-block px-2.5 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600">
                  Pinging API...
                </span>
              ) : isApiOnline ? (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                  <CheckCircle2 className="w-3.5 h-3.5" />
                  Online ({results?.endpoints?.health?.durationMs || results?.endpoints?.apiRoot?.durationMs || 0}ms)
                </span>
              ) : (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                  <XCircle className="w-3.5 h-3.5" />
                  API Disconnected (404/Error)
                </span>
              )}
            </div>
          </div>

          {/* 2. Client Auth State */}
          <div className="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs flex flex-col justify-between">
            <div>
              <span className="text-xs uppercase font-bold text-gray-400">Client Auth Session</span>
              <p className="text-base font-bold text-[#0B1F3A] mt-1 truncate">
                {user ? `${user.name} (${user.role})` : 'Guest / Logged Out'}
              </p>
            </div>
            <div className="mt-4">
              {user ? (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                  <Shield className="w-3.5 h-3.5" />
                  Sanctum Bearer Active
                </span>
              ) : (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                  Public Session
                </span>
              )}
            </div>
          </div>

          {/* 3. Database State */}
          <div className="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs flex flex-col justify-between">
            <div>
              <span className="text-xs uppercase font-bold text-gray-400">Database Engine</span>
              <p className="text-base font-bold text-[#0B1F3A] mt-1">
                {results?.endpoints?.dbCheck?.data?.database
                  ? `MySQL (${results.endpoints.dbCheck.data.database})`
                  : 'MySQL Database'}
              </p>
            </div>
            <div className="mt-4">
              {loading ? (
                <span className="inline-block px-2.5 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600">
                  Checking Database...
                </span>
              ) : isDbConnected ? (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                  <Database className="w-3.5 h-3.5" />
                  Connected ({results?.endpoints?.dbCheck?.data?.counts?.vehicles || 0} vehicles)
                </span>
              ) : (
                <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                  <AlertTriangle className="w-3.5 h-3.5" />
                  Database Error
                </span>
              )}
            </div>
          </div>

        </div>

        {/* Live Endpoint Breakdown List */}
        {results && (
          <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-200 mb-8">
            <h3 className="font-bold text-[#0B1F3A] text-base mb-4">Live Endpoint Health Checks</h3>
            <div className="divide-y divide-gray-100">
              {Object.entries(results.endpoints).map(([key, item]) => {
                const isSuccess = item.status >= 200 && item.status < 300
                return (
                  <div key={key} className="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div className="flex items-center gap-3">
                      <span
                        className={`w-7 h-7 rounded-full flex items-center justify-center shrink-0 text-xs font-bold ${
                          isSuccess
                            ? 'bg-emerald-100 text-emerald-800'
                            : 'bg-rose-100 text-rose-800'
                        }`}
                      >
                        {isSuccess ? <Check className="w-4 h-4" /> : '!'}
                      </span>
                      <div>
                        <p className="text-sm font-bold text-[#0B1F3A]">{item.name}</p>
                        {item.error && (
                          <p className="text-xs text-rose-600 font-medium mt-0.5">{item.error}</p>
                        )}
                        {item.totalCount !== undefined && (
                          <p className="text-xs text-gray-500 mt-0.5">
                            Total Records: <strong className="text-[#0B1F3A]">{item.totalCount}</strong> • Sample: {item.sample}
                          </p>
                        )}
                        {item.citiesCount !== undefined && (
                          <p className="text-xs text-gray-500 mt-0.5">
                            Active Cities: <strong className="text-[#0B1F3A]">{item.citiesCount}</strong>
                          </p>
                        )}
                      </div>
                    </div>

                    <div className="flex items-center gap-3 self-end sm:self-center">
                      {item.durationMs !== undefined && (
                        <span className="text-xs font-mono text-gray-400 flex items-center gap-1">
                          <Clock className="w-3 h-3" />
                          {item.durationMs}ms
                        </span>
                      )}
                      <span
                        className={`px-2.5 py-1 rounded-md text-xs font-bold font-mono ${
                          isSuccess
                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                            : 'bg-rose-50 text-rose-700 border border-rose-200'
                        }`}
                      >
                        {item.status ? `${item.status} ${isSuccess ? 'OK' : 'ERR'}` : 'FAILED'}
                      </span>
                    </div>
                  </div>
                )
              })}
            </div>
          </div>
        )}

        {/* Live Raw JSON Output */}
        {results ? (
          <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
            <div className="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
              <h3 className="font-bold text-[#0B1F3A] text-base">Raw Diagnostic JSON Payload</h3>
              <span className="text-xs text-gray-400 font-mono">{results.timestamp}</span>
            </div>

            <pre className="bg-[#0B1F3A] text-emerald-400 p-5 rounded-xl text-xs font-mono overflow-x-auto leading-relaxed max-h-[450px]">
              {JSON.stringify(results, null, 2)}
            </pre>
          </div>
        ) : (
          <div className="bg-white rounded-2xl p-10 text-center border border-gray-200">
            <Server className="w-12 h-12 text-gray-400 mx-auto mb-3" />
            <h3 className="font-bold text-[#0B1F3A] text-base">Ready for Diagnostics</h3>
            <p className="text-xs text-gray-500 mt-1 mb-6">
              Click the button above to execute automated endpoint tests and database checks.
            </p>
            <button
              onClick={runAllChecks}
              className="px-6 py-2.5 bg-[#0B1F3A] text-white hover:bg-[#142B4E] font-semibold text-xs rounded-xl transition cursor-pointer"
            >
              Start Diagnostics
            </button>
          </div>
        )}

      </div>
    </div>
  )
}
