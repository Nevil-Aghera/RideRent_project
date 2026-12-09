import React, { useState } from 'react'
import { Save, CheckCircle } from 'lucide-react'
import toast from 'react-hot-toast'

export default function AdminSettings() {
  const [activeTab, setActiveTab] = useState('general')
  const [saved, setSaved] = useState(false)

  const [formData, setFormData] = useState({
    website_name: 'RideRent',
    gst_number: '24ABCDE1234F1Z5',
    contact_email: 'info@riderent.com',
    support_phone: '+91 98765 43210',
    address: 'Near Crystal Mall, Kalawad Road, Rajkot, Gujarat',
    upi_id: 'riderent@oksbi',
    cash_on_delivery: true,
    email_alerts: true,
    sms_alerts: true,
  })

  const handleSave = (e) => {
    e.preventDefault()
    setSaved(true)
    toast.success('Settings updated successfully!')
    setTimeout(() => setSaved(false), 3000)
  }

  const tabs = [
    { id: 'general', label: 'General' },
    { id: 'payment', label: 'Payment' },
    { id: 'notifications', label: 'Notifications' },
    { id: 'email', label: 'Email' },
    { id: 'security', label: 'Security' },
  ]

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      {/* Header matching Image 1 panel 11 */}
      <div>
        <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
          Settings
        </h1>
        <p className="text-xs sm:text-sm text-gray-500 font-medium mt-0.5">
          Configure system settings.
        </p>
      </div>

      {/* Tabs */}
      <div className="flex items-center gap-2 border-b border-gray-200">
        {tabs.map((tab) => (
          <button
            key={tab.id}
            type="button"
            onClick={() => setActiveTab(tab.id)}
            className={`px-4 py-2.5 text-xs font-bold transition border-b-2 -mb-[2px] cursor-pointer ${
              activeTab === tab.id
                ? 'border-[#FFC21A] text-[#0B1F3A] bg-white rounded-t-xl'
                : 'border-transparent text-gray-500 hover:text-gray-900'
            }`}
          >
            {tab.label}
          </button>
        ))}
      </div>

      {/* Settings Form Card matching Image 1 panel 11 */}
      <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100">
        <form onSubmit={handleSave} className="space-y-6">
          {activeTab === 'general' && (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label className="block text-xs font-bold text-gray-700 mb-1.5">Website Name</label>
                <input
                  type="text"
                  value={formData.website_name}
                  onChange={(e) => setFormData({ ...formData, website_name: e.target.value })}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-xs font-bold text-gray-700 mb-1.5">GST Number</label>
                <input
                  type="text"
                  value={formData.gst_number}
                  onChange={(e) => setFormData({ ...formData, gst_number: e.target.value })}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none font-mono uppercase"
                />
              </div>

              <div className="md:col-span-2">
                <label className="block text-xs font-bold text-gray-700 mb-1.5">Contact Email</label>
                <input
                  type="email"
                  value={formData.contact_email}
                  onChange={(e) => setFormData({ ...formData, contact_email: e.target.value })}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none"
                />
              </div>
            </div>
          )}

          {activeTab === 'payment' && (
            <div className="space-y-4 max-w-lg">
              <div>
                <label className="block text-xs font-bold text-gray-700 mb-1.5">Default UPI ID</label>
                <input
                  type="text"
                  value={formData.upi_id}
                  onChange={(e) => setFormData({ ...formData, upi_id: e.target.value })}
                  className="w-full text-xs sm:text-sm font-semibold text-[#0B1F3A] border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none font-mono"
                />
              </div>
              <label className="flex items-center gap-3 cursor-pointer text-xs font-bold text-gray-700">
                <input
                  type="checkbox"
                  checked={formData.cash_on_delivery}
                  onChange={(e) => setFormData({ ...formData, cash_on_delivery: e.target.checked })}
                  className="w-4 h-4 text-[#FFC21A] rounded"
                />
                <span>Allow Pay On Pickup / COD</span>
              </label>
            </div>
          )}

          {activeTab === 'notifications' && (
            <div className="space-y-3 max-w-lg text-xs">
              <label className="flex items-center gap-3 cursor-pointer font-bold text-gray-700">
                <input
                  type="checkbox"
                  checked={formData.email_alerts}
                  onChange={(e) => setFormData({ ...formData, email_alerts: e.target.checked })}
                  className="w-4 h-4 text-[#FFC21A] rounded"
                />
                <span>Send Email notification on customer booking approval</span>
              </label>
              <label className="flex items-center gap-3 cursor-pointer font-bold text-gray-700">
                <input
                  type="checkbox"
                  checked={formData.sms_alerts}
                  onChange={(e) => setFormData({ ...formData, sms_alerts: e.target.checked })}
                  className="w-4 h-4 text-[#FFC21A] rounded"
                />
                <span>Send SMS / WhatsApp confirmation on decision</span>
              </label>
            </div>
          )}

          {(activeTab === 'email' || activeTab === 'security') && (
            <div className="p-4 bg-gray-50 rounded-2xl text-xs text-gray-600">
              <p className="font-bold text-[#0B1F3A] mb-1">Standard Encryption &amp; Security Active</p>
              <p>SSL 256-bit secure gateway connection and SMTP mailer are functioning normally.</p>
            </div>
          )}

          <div className="flex items-center justify-end pt-4 border-t border-gray-100">
            <button
              type="submit"
              className="px-6 py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs sm:text-sm rounded-2xl shadow-sm transition flex items-center gap-2 cursor-pointer"
            >
              <Save className="w-4 h-4" />
              <span>Save Settings</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  )
}
