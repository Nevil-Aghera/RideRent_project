/**
 * Shared availability status config and resolver for the 5 admin statuses:
 * available, booked, hidden, maintenance, unavailable.
 */

export const AVAILABILITY_BADGE_CONFIG = {
  available: {
    wrap: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    dot: 'bg-emerald-500 animate-pulse',
    label: 'Available',
  },
  booked: {
    wrap: 'bg-blue-50 text-blue-700 border-blue-200',
    dot: 'bg-blue-500',
    label: 'Booked',
  },
  hidden: {
    wrap: 'bg-purple-50 text-purple-700 border-purple-200',
    dot: 'bg-purple-500',
    label: 'Hidden',
  },
  maintenance: {
    wrap: 'bg-amber-50 text-amber-700 border-amber-200',
    dot: 'bg-amber-500',
    label: 'Maintenance',
  },
  unavailable: {
    wrap: 'bg-rose-50 text-rose-700 border-rose-200',
    dot: 'bg-rose-500',
    label: 'Unavailable',
  },
}

/**
 * Resolve effective availability status and badge metadata for a vehicle.
 *
 * @param {object|null} vehicle
 * @param {(v: object) => boolean} [isVehicleBooked]
 * @returns {{ effectiveStatus: string, isNotAvail: boolean, badge: { wrap: string, dot: string, label: string } }}
 */
export function getVehicleAvailabilityInfo(vehicle, isVehicleBooked) {
  const rawAvailStatus = String(vehicle?.availability_status || '').toLowerCase().trim()
  const bookedByHook = typeof isVehicleBooked === 'function' ? isVehicleBooked(vehicle) : false

  const effectiveStatus =
    rawAvailStatus && rawAvailStatus !== 'available'
      ? rawAvailStatus
      : bookedByHook
        ? 'booked'
        : 'available'

  const isNotAvail = effectiveStatus !== 'available'
  const badge = AVAILABILITY_BADGE_CONFIG[effectiveStatus] || AVAILABILITY_BADGE_CONFIG.unavailable

  return { effectiveStatus, isNotAvail, badge }
}
