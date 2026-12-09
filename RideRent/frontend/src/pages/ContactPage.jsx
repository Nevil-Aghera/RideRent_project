import { useState } from 'react'
import { MapPin, Phone, Mail, Clock, Send, CheckCircle2, AlertCircle } from 'lucide-react'
import api from '../api'
import toast from 'react-hot-toast'

export default function ContactPage() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    message: '',
  })
  const [loading, setLoading] = useState(false)
  const [submitted, setSubmitted] = useState(false)
  const [errors, setErrors] = useState({})

  const handleChange = (e) => {
    setFormData((prev) => ({ ...prev, [e.target.name]: e.target.value }))
    if (errors[e.target.name]) {
      setErrors((prev) => ({ ...prev, [e.target.name]: null }))
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setErrors({})

    const fieldErrors = {}
    if (!formData.name.trim()) fieldErrors.name = 'Name is required'
    if (!formData.email.trim()) fieldErrors.email = 'Email is required'
    if (!formData.message.trim()) fieldErrors.message = 'Message cannot be empty'

    if (Object.keys(fieldErrors).length > 0) {
      setErrors(fieldErrors)
      return
    }

    setLoading(true)

    try {
      const payload = {
        ...formData,
        phone: formData.phone ? `+91 ${formData.phone}` : '',
      }
      const res = await api.post('/contact', payload)
      toast.success(res.data?.message || 'Thank you! Your message has been sent.')
      setSubmitted(true)
      setFormData({ name: '', email: '', phone: '', message: '' })
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data?.errors || {})
        toast.error('Please check the form fields')
      } else {
        toast.error(err.response?.data?.message || 'Failed to submit message')
      }
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="bg-[#F5F7FA] min-h-screen py-12">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="text-center max-w-2xl mx-auto mb-12">
          <span className="text-xs uppercase font-bold tracking-widest text-[#FFC21A] bg-[#0B1F3A] px-3 py-1 rounded-full">
            WE ARE HERE TO HELP
          </span>
          <h1 className="text-3xl sm:text-4xl font-black text-[#0B1F3A] mt-3">
            Contact RideRent Support
          </h1>
          <p className="text-sm text-gray-600 mt-2">
            Have questions about fleet availability, custom rentals, or need immediate assistance? Reach out to our dedicated support crew.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          
          {/* Contact Info (1 col) */}
          <div className="space-y-4">
            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
              <div className="w-11 h-11 rounded-xl bg-amber-50 text-[#FFC21A] flex items-center justify-center shrink-0">
                <MapPin className="w-5 h-5" />
              </div>
              <div>
                <h3 className="font-bold text-[#0B1F3A] text-sm">Headquarters Hub</h3>
                <p className="text-xs text-gray-500 mt-1 leading-relaxed">
                  SG Highway, Near Iscon Cross Road, Ahmedabad, Gujarat 380054
                </p>
              </div>
            </div>

            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
              <div className="w-11 h-11 rounded-xl bg-blue-50 text-[#1E6FE0] flex items-center justify-center shrink-0">
                <Phone className="w-5 h-5" />
              </div>
              <div>
                <h3 className="font-bold text-[#0B1F3A] text-sm">Customer Helpline</h3>
                <p className="text-xs text-gray-500 mt-1">
                  +91 98765 43210
                </p>
                <p className="text-[11px] text-gray-400">Available 24/7 for active rentals</p>
              </div>
            </div>

            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
              <div className="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <Mail className="w-5 h-5" />
              </div>
              <div>
                <h3 className="font-bold text-[#0B1F3A] text-sm">Email Inquiries</h3>
                <p className="text-xs text-gray-500 mt-1">
                  support@riderent.com
                </p>
                <p className="text-[11px] text-gray-400">Response within 2 hours</p>
              </div>
            </div>

            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
              <div className="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                <Clock className="w-5 h-5" />
              </div>
              <div>
                <h3 className="font-bold text-[#0B1F3A] text-sm">Operating Hours</h3>
                <p className="text-xs text-gray-500 mt-1">
                  24 Hours / 7 Days a Week
                </p>
                <p className="text-[11px] text-gray-400">Pickup and return anytime</p>
              </div>
            </div>
          </div>

          {/* Contact Form (2 cols) */}
          <div className="lg:col-span-2">
            <div className="bg-white rounded-2xl p-8 sm:p-10 shadow-sm border border-gray-100">
              <h2 className="text-xl font-bold text-[#0B1F3A] mb-1">
                Send Us a Message
              </h2>
              <p className="text-xs text-gray-500 mb-6">
                Fill out the form below and our team will get back to you promptly.
              </p>

              {submitted && (
                <div className="p-4 bg-green-50 border border-green-200 rounded-xl mb-6 flex items-center gap-3 text-xs text-green-800">
                  <CheckCircle2 className="w-5 h-5 text-green-600 shrink-0" />
                  <span>
                    Thank you! Your message has been received. Our support team will reach out soon.
                  </span>
                </div>
              )}

              <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  
                  {/* Name */}
                  <div>
                    <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                      Your Name
                    </label>
                    <input
                      type="text"
                      name="name"
                      value={formData.name}
                      onChange={handleChange}
                      placeholder="Enter Your Name"
                      className={`w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border focus:outline-none focus:ring-2 ${
                        errors.name
                          ? 'border-red-400 focus:ring-red-400'
                          : 'border-gray-200 focus:ring-[#FFC21A]'
                      }`}
                    />
                    {errors.name && <p className="text-xs text-red-600 mt-1">{errors.name}</p>}
                  </div>

                  {/* Email */}
                  <div>
                    <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                      Email Address
                    </label>
                    <input
                      type="email"
                      name="email"
                      value={formData.email}
                      onChange={handleChange}
                      placeholder="Enter Email Address"
                      className={`w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border focus:outline-none focus:ring-2 ${
                        errors.email
                          ? 'border-red-400 focus:ring-red-400'
                          : 'border-gray-200 focus:ring-[#FFC21A]'
                      }`}
                    />
                    {errors.email && <p className="text-xs text-red-600 mt-1">{errors.email}</p>}
                  </div>
                </div>

                {/* Phone */}
                <div>
                  <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Phone Number (Optional)
                  </label>
                  <div className="flex items-center bg-[#F5F7FA] px-3.5 py-2.5 rounded-xl border border-gray-200 focus-within:ring-2 focus-within:ring-[#FFC21A] focus-within:border-transparent transition">
                    <Phone className="w-4 h-4 text-gray-400 mr-2.5 shrink-0" />
                    <span className="text-sm font-bold text-gray-400 mr-2 select-none">+91</span>
                    <input
                      type="tel"
                      name="phone"
                      value={formData.phone}
                      onChange={(e) => {
                        const val = e.target.value.replace(/\D/g, '').slice(0, 10)
                        setFormData((prev) => ({ ...prev, phone: val }))
                      }}
                      placeholder="Enter phone number"
                      maxLength={10}
                      className="w-full bg-transparent text-sm font-semibold text-[#0B1F3A] focus:outline-none placeholder:text-gray-400"
                    />
                  </div>
                </div>

                {/* Message */}
                <div>
                  <label className="block text-xs font-bold text-[#0B1F3A] uppercase tracking-wider mb-1.5">
                    Message
                  </label>
                  <textarea
                    name="message"
                    rows="5"
                    value={formData.message}
                    onChange={handleChange}
                    placeholder="How can we help you today?"
                    className={`w-full bg-[#F5F7FA] px-3.5 py-2.5 text-sm rounded-xl border focus:outline-none focus:ring-2 ${
                      errors.message
                        ? 'border-red-400 focus:ring-red-400'
                        : 'border-gray-200 focus:ring-[#FFC21A]'
                    }`}
                  ></textarea>
                  {errors.message && <p className="text-xs text-red-600 mt-1">{errors.message}</p>}
                </div>

                {/* Submit */}
                <button
                  type="submit"
                  disabled={loading}
                  className="px-8 py-3 bg-[#1E6FE0] hover:bg-[#1858B4] text-white font-bold text-sm rounded-xl shadow-md transition flex items-center justify-center gap-2"
                >
                  {loading ? (
                    <div className="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" />
                  ) : (
                    <>
                      <span>Send Message</span>
                      <Send className="w-4 h-4" />
                    </>
                  )}
                </button>
              </form>
            </div>
          </div>

        </div>

      </div>
    </div>
  )
}
