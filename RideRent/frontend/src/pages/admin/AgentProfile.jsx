import { useAuth } from '../../context/AuthContext'
import { Briefcase, MapPin, Mail, Phone, ShieldCheck, User } from 'lucide-react'

export default function AgentProfile() {
  const { user } = useAuth()
  const agent = user?.agent || {}

  return (
    <div className="space-y-6 text-[#0B1F3A] max-w-3xl">
      <div className="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-gray-100">
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
          Sub Agent Profile
        </h1>
        <p className="text-xs sm:text-sm text-gray-500 font-medium mt-1">
          Authorized branch partner and rental station credentials.
        </p>
      </div>

      <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 space-y-6">
        <div className="flex items-center gap-4 pb-6 border-b border-gray-100">
          <div className="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#FFC21A] flex items-center justify-center font-black text-2xl shadow-md">
            <User className="w-8 h-8" />
          </div>
          <div>
            <h2 className="text-xl font-black text-[#0B1F3A]">{user?.name || 'Rajesh Solanki'}</h2>
            <p className="text-xs font-bold text-gray-400">Username: {user?.username || 'agent01'}</p>
            <span className="inline-flex items-center gap-1.5 px-3 py-0.5 mt-2 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-extrabold">
              <span className="w-2 h-2 rounded-full bg-emerald-500" />
              <span>Active Partner Hub</span>
            </span>
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div className="bg-[#FAFBFD] p-4 rounded-2xl border border-gray-100">
            <span className="text-gray-400 font-bold block mb-1">Agency / Hub Name</span>
            <span className="text-sm font-black text-[#0B1F3A]">{agent.agency_name || 'Rajkot Hub Agency'}</span>
          </div>

          <div className="bg-[#FAFBFD] p-4 rounded-2xl border border-gray-100">
            <span className="text-gray-400 font-bold block mb-1">Assigned City</span>
            <span className="text-sm font-black text-[#0B1F3A]">{agent.city || 'Rajkot'}</span>
          </div>

          <div className="bg-[#FAFBFD] p-4 rounded-2xl border border-gray-100">
            <span className="text-gray-400 font-bold block mb-1">Contact Email</span>
            <span className="text-sm font-black text-[#0B1F3A]">{user?.email || 'agent01@riderent.com'}</span>
          </div>

          <div className="bg-[#FAFBFD] p-4 rounded-2xl border border-gray-100">
            <span className="text-gray-400 font-bold block mb-1">Phone Number</span>
            <span className="text-sm font-black text-[#0B1F3A]">{user?.phone || '9825001122'}</span>
          </div>
        </div>
      </div>
    </div>
  )
}
