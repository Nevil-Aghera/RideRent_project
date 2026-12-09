import React, { useState } from 'react'
import { Plus, Edit2, Trash2, X, CheckCircle } from 'lucide-react'
import toast from 'react-hot-toast'

const INITIAL_EMPLOYEES = [
  {
    id: 1,
    name: 'Rahul Sharma',
    role: 'Driver',
    mobile: '9876543213',
    status: 'active',
  },
  {
    id: 2,
    name: 'Ramesh Patel',
    role: 'Executive',
    mobile: '9876543214',
    status: 'active',
  },
  {
    id: 3,
    name: 'Karan Desai',
    role: 'Manager',
    mobile: '9876543215',
    status: 'active',
  },
]

export default function AdminDrivers() {
  const [employees, setEmployees] = useState(INITIAL_EMPLOYEES)
  const [addModalOpen, setAddModalOpen] = useState(false)
  const [formData, setFormData] = useState({
    name: '',
    role: 'Driver',
    mobile: '',
    status: 'active',
  })

  const handleAddSubmit = (e) => {
    e.preventDefault()
    if (!formData.name || !formData.mobile) {
      toast.error('Please enter name and mobile number.')
      return
    }
    const newEmp = {
      id: Date.now(),
      name: formData.name,
      role: formData.role,
      mobile: formData.mobile,
      status: formData.status,
    }
    setEmployees([...employees, newEmp])
    toast.success(`Employee ${formData.name} added!`)
    setAddModalOpen(false)
    setFormData({ name: '', role: 'Driver', mobile: '', status: 'active' })
  }

  const handleDelete = (id, name) => {
    if (window.confirm(`Are you sure you want to delete ${name}?`)) {
      setEmployees(employees.filter((e) => e.id !== id))
      toast.success(`${name} deleted.`)
    }
  }

  return (
    <div className="space-y-6 text-[#0B1F3A]">
      {/* Header matching Image 1 panel 7 */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-black text-[#0B1F3A] tracking-tight">
            Employees
          </h1>
          <p className="text-xs sm:text-sm text-gray-500 font-medium mt-0.5">
            Manage staff and assign roles.
          </p>
        </div>

        <button
          type="button"
          onClick={() => setAddModalOpen(true)}
          className="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black text-xs transition shadow-sm self-start sm:self-auto cursor-pointer"
        >
          <Plus className="w-4 h-4 stroke-[3]" />
          <span>Add Employee</span>
        </button>
      </div>

      {/* Table Card matching Image 1 panel 7 */}
      <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="bg-white border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                <th className="py-4 px-4 text-center w-12">#</th>
                <th className="py-4 px-6">Name</th>
                <th className="py-4 px-6">Role</th>
                <th className="py-4 px-6">Mobile</th>
                <th className="py-4 px-6">Status</th>
                <th className="py-4 px-6 text-center">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100 font-semibold">
              {employees.map((emp, idx) => (
                <tr key={emp.id} className="hover:bg-[#F8FAFC] transition-colors">
                  <td className="py-4 px-4 text-center font-bold text-gray-400">
                    {idx + 1}
                  </td>
                  <td className="py-4 px-6 font-bold text-[#0B1F3A]">
                    {emp.name}
                  </td>
                  <td className="py-4 px-6 text-gray-600 font-medium">
                    {emp.role}
                  </td>
                  <td className="py-4 px-6 text-gray-600 font-mono">
                    {emp.mobile}
                  </td>
                  <td className="py-4 px-6">
                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#ECFDF5] text-[#059669] border border-emerald-200">
                      <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
                      <span>Active</span>
                    </span>
                  </td>
                  <td className="py-4 px-6 text-center">
                    <div className="flex items-center justify-center gap-2">
                      <button
                        type="button"
                        onClick={() => toast.success(`Edit ${emp.name}`)}
                        className="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition cursor-pointer"
                        title="Edit"
                      >
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button
                        type="button"
                        onClick={() => handleDelete(emp.id, emp.name)}
                        className="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                        title="Delete"
                      >
                        <Trash2 className="w-4 h-4" />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Add Employee Modal */}
      {addModalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
          <div className="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-gray-100">
              <h3 className="text-base font-black text-[#0B1F3A]">Add Employee</h3>
              <button
                type="button"
                onClick={() => setAddModalOpen(false)}
                className="p-1 text-gray-400 hover:text-gray-700"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleAddSubmit} className="space-y-3.5 text-xs">
              <div>
                <label className="block font-bold text-gray-700 mb-1">Full Name *</label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Ramesh Patel"
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl"
                />
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Role *</label>
                <select
                  value={formData.role}
                  onChange={(e) => setFormData({ ...formData, role: e.target.value })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl font-bold"
                >
                  <option value="Driver">Driver</option>
                  <option value="Executive">Executive</option>
                  <option value="Manager">Manager</option>
                </select>
              </div>

              <div>
                <label className="block font-bold text-gray-700 mb-1">Mobile Number *</label>
                <input
                  type="tel"
                  required
                  placeholder="e.g. 9876543214"
                  maxLength={10}
                  value={formData.mobile}
                  onChange={(e) => setFormData({ ...formData, mobile: e.target.value.replace(/\D/g, '') })}
                  className="w-full p-2.5 border border-gray-200 rounded-xl"
                />
              </div>

              <div className="flex items-center justify-end gap-2 pt-3 border-t border-gray-100">
                <button
                  type="button"
                  onClick={() => setAddModalOpen(false)}
                  className="px-4 py-2 border border-gray-200 rounded-xl font-bold text-gray-600"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]"
                >
                  Save Employee
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}
