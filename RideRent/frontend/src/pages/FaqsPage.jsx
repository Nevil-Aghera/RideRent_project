import React, { useState, useMemo } from 'react'
import { Link } from 'react-router-dom'
import {
  ChevronDown,
  Search,
  HelpCircle,
  FileText,
  Shield,
  Fuel,
  Compass,
  CreditCard,
  XCircle,
  Sparkles,
} from 'lucide-react'

const FAQ_DATA = [
  {
    category: 'Driving Licence & KYC',
    icon: FileText,
    items: [
      {
        q: 'What documents are required to rent a vehicle on RideRent?',
        a: 'You need an original and valid Indian Driving Licence (LMV for cars, MCWG for bikes) and one government photo ID proof (Aadhaar Card, Voter ID, or Passport). DigiLocker digital licences are also accepted during pickup verification.',
      },
      {
        q: 'Are International Driving Permits (IDP) accepted for foreign tourists?',
        a: 'Yes! International visitors can rent by presenting their valid original country Driving Licence accompanied by a valid International Driving Permit (IDP), Passport, and Indian Tourist Visa.',
      },
      {
        q: 'What is the minimum age requirement to rent a car or bike?',
        a: 'For scooters and gearless bikes, the minimum age is 18 years. For geared bikes, sports bikes, and self-drive cars, the minimum age is 21 years with at least 1 year of driving experience.',
      },
    ],
  },
  {
    category: 'Security Deposit & Refunds',
    icon: Shield,
    items: [
      {
        q: 'How much is the security deposit and is it refundable?',
        a: 'We offer zero to minimal security deposits starting at ₹0 for select commuters, ₹1,000–₹5,000 for standard sedans/hatchbacks, and ₹10,000 for superbikes/SUVs. All security deposits are 100% refundable upon vehicle return in original condition.',
      },
      {
        q: 'When will I receive my security deposit refund?',
        a: 'Once the vehicle passes the return inspection check (usually within 15 minutes of drop-off), deposit refunds are initiated instantly. Depending on your bank or UPI provider, the amount reflects in your account within 24 to 48 banking hours.',
      },
    ],
  },
  {
    category: 'Kilometer Limit & Fuel Policy',
    icon: Fuel,
    items: [
      {
        q: 'Is there a kilometer limit on rentals?',
        a: 'Yes, all standard bookings include 10 km per reserved hour or 250 km per 24 hours. If your trip exceeds the included limit, transparent extra kilometer charges apply: ₹4–₹6/km for bikes and scooters, and ₹9–₹14/km for cars depending on the model.',
      },
      {
        q: 'What is RideRent’s fuel policy?',
        a: 'We follow a simple "Same-to-Same" fuel policy. The vehicle is provided with a recorded fuel level at handover, and you simply return it with the same fuel level. If you return with less fuel, the difference is charged at prevailing pump rates without markup.',
      },
    ],
  },
  {
    category: 'Cancellation & Rescheduling',
    icon: XCircle,
    items: [
      {
        q: 'Can I cancel or modify my booking? Is there a penalty?',
        a: 'Yes! We offer 100% Free Cancellation up to 6 hours prior to your scheduled pickup time with an instant full refund. If cancelled within 6 hours of pickup, a small flat fee (equivalent to 1 hour rental) is deducted to compensate the fleet hub.',
      },
      {
        q: 'Can I extend my trip while already on the road?',
        a: 'Absolutely! You can request a trip extension from your "My Bookings" page or by contacting our 24/7 WhatsApp concierge, subject to the vehicle’s subsequent booking schedule.',
      },
    ],
  },
  {
    category: 'Payment, Tolls & Delivery',
    icon: CreditCard,
    items: [
      {
        q: 'What payment modes are accepted on RideRent?',
        a: 'We accept all major payment methods including UPI (Google Pay, PhonePe, Paytm, BHIM), Credit Cards, Debit Cards, Net Banking, and Pay at Pickup at verified airport/railway hubs.',
      },
      {
        q: 'Are FASTag and highway toll charges included?',
        a: 'All our four-wheelers are equipped with active commercial FASTag. You can pass through all national toll plazas without stopping; the actual toll amounts incurred are simply settled at trip return.',
      },
      {
        q: 'Can I get doorstep vehicle delivery at my hotel or residence?',
        a: 'Yes! Doorstep delivery and handover is available across all major cities (Delhi, Gurgaon, Noida, Mumbai, Ahmedabad, Surat, etc.) for a flat convenience fee of ₹150.',
      },
    ],
  },
]

export default function FaqsPage() {
  const [searchQuery, setSearchQuery] = useState('')
  const [openItems, setOpenItems] = useState({})
  const [selectedCategory, setSelectedCategory] = useState('All')

  // Toggle single accordion item
  const toggleItem = (key) => {
    setOpenItems((prev) => ({
      ...prev,
      [key]: !prev[key],
    }))
  }

  // Filter FAQs based on search and category
  const filteredCategories = useMemo(() => {
    const q = searchQuery.toLowerCase().trim()
    return FAQ_DATA.map((cat) => {
      if (selectedCategory !== 'All' && cat.category !== selectedCategory) {
        return null
      }
      const matchingItems = cat.items.filter(
        (item) => item.q.toLowerCase().includes(q) || item.a.toLowerCase().includes(q)
      )
      if (matchingItems.length === 0) return null
      return {
        ...cat,
        items: matchingItems,
      }
    }).filter(Boolean)
  }, [searchQuery, selectedCategory])

  return (
    <div className="min-h-screen bg-[#F8FAFC] text-[#0B1F3A]">
      
      {/* Hero Header */}
      <section className="bg-[#0B1F3A] text-white py-14 sm:py-20 relative overflow-hidden">
        <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
          <span className="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#142B4E] text-[#FFC21A] text-xs font-bold uppercase tracking-wider mb-3.5 border border-[#1E3B68]">
            <HelpCircle className="w-3.5 h-3.5" />
            RideRent Help Center
          </span>
          <h1 className="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            Frequently Asked Questions
          </h1>
          <p className="text-gray-300 text-xs sm:text-base mt-3 max-w-xl mx-auto">
            Find quick answers about driving licence rules, security deposits, fuel policy, cancellation, and payment methods.
          </p>

          {/* Search Bar */}
          <div className="max-w-xl mx-auto mt-6 relative">
            <Search className="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              placeholder="Search e.g. driving licence, deposit, fuel, refund, cancellation..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-white text-gray-900 text-sm font-semibold shadow-lg focus:outline-none focus:ring-2 focus:ring-[#FFC21A]"
            />
          </div>
        </div>
      </section>

      {/* Main Accordion Section */}
      <section className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        
        {/* Category Filter Pills */}
        <div className="flex flex-wrap items-center justify-center gap-2 mb-10">
          {['All', 'Driving Licence & KYC', 'Security Deposit & Refunds', 'Kilometer Limit & Fuel Policy', 'Cancellation & Rescheduling', 'Payment, Tolls & Delivery'].map(
            (cat) => {
              const isActive = selectedCategory === cat
              return (
                <button
                  key={cat}
                  type="button"
                  onClick={() => setSelectedCategory(cat)}
                  className={`px-3.5 py-1.5 rounded-full text-xs font-bold transition cursor-pointer ${
                    isActive
                      ? 'bg-[#2563EB] text-white shadow-xs'
                      : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'
                  }`}
                >
                  {cat}
                </button>
              )
            }
          )}
        </div>

        {/* FAQ Categories & Accordion Items */}
        {filteredCategories.length === 0 ? (
          <div className="text-center py-16 bg-white rounded-3xl border border-gray-200/80 p-8">
            <HelpCircle className="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <h3 className="text-base font-bold text-gray-700">No matching questions found</h3>
            <p className="text-xs text-gray-500 mt-1">Try searching for other terms like deposit, fuel, licence, or tolls.</p>
          </div>
        ) : (
          <div className="space-y-8">
            {filteredCategories.map((cat, catIdx) => {
              const Icon = cat.icon
              return (
                <div key={cat.category} className="space-y-3">
                  <div className="flex items-center gap-2 px-1 text-sm font-black text-[#0B1F3A] uppercase tracking-wider">
                    <Icon className="w-4 h-4 text-[#2563EB]" />
                    <span>{cat.category}</span>
                  </div>

                  <div className="space-y-2.5">
                    {cat.items.map((item, itemIdx) => {
                      const itemKey = `${catIdx}-${itemIdx}`
                      const isOpen = openItems[itemKey] !== false // Default open first or toggled

                      return (
                        <div
                          key={itemIdx}
                          className="bg-white rounded-2xl border border-gray-200/80 shadow-2xs overflow-hidden transition"
                        >
                          <button
                            type="button"
                            onClick={() => toggleItem(itemKey)}
                            className="w-full text-left px-5 py-4 flex items-center justify-between gap-4 font-bold text-sm text-[#0B1F3A] hover:text-[#2563EB] transition cursor-pointer"
                          >
                            <span>{item.q}</span>
                            <ChevronDown
                              className={`w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200 ${
                                isOpen ? 'rotate-180 text-[#2563EB]' : ''
                              }`}
                            />
                          </button>

                          {isOpen && (
                            <div className="px-5 pb-4.5 pt-1 text-xs text-gray-600 leading-relaxed border-t border-gray-50 font-medium">
                              {item.a}
                            </div>
                          )}
                        </div>
                      )
                    })}
                  </div>
                </div>
              )
            })}
          </div>
        )}

        {/* Still Have Questions Box */}
        <div className="mt-14 bg-gradient-to-br from-[#0B1F3A] to-[#142B4E] rounded-3xl p-6 sm:p-8 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xl">
          <div className="space-y-1 text-center sm:text-left">
            <h3 className="text-lg sm:text-xl font-bold">Still have questions?</h3>
            <p className="text-xs text-gray-300">
              Our 24/7 dedicated support team is available to assist you with booking questions.
            </p>
          </div>
          <div className="flex items-center gap-3 shrink-0">
            <Link
              to="/contact"
              className="px-5 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs rounded-xl shadow-md transition"
            >
              Contact Support
            </Link>
            <Link
              to="/become-a-partner"
              className="px-5 py-2.5 bg-[#1E3B68] hover:bg-[#254A82] text-white font-bold text-xs rounded-xl border border-blue-400/30 transition"
            >
              Partner With Us
            </Link>
          </div>
        </div>

      </section>

    </div>
  )
}

