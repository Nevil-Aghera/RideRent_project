import React, { useId } from 'react'

/**
 * Dual-handle range slider with synced text inputs
 * Theme: RideRent yellow (#FFC107 / #FFC21A) accent with navy (#0B1F3A)
 */
export default function DualRangeSlider({
  minLimit = 100,
  maxLimit = 3000,
  currentMin = 100,
  currentMax = 3000,
  onChange,
  step = 25,
}) {
  const minId = useId()
  const maxId = useId()

  const safeMinLimit = Number(minLimit) || 0
  const safeMaxLimit = Number(maxLimit) || 3000
  const safeMin = Math.max(safeMinLimit, Math.min(Number(currentMin) || safeMinLimit, safeMaxLimit))
  const safeMax = Math.min(safeMaxLimit, Math.max(Number(currentMax) || safeMaxLimit, safeMinLimit))

  // Percentages for the colored track
  const range = safeMaxLimit - safeMinLimit || 1
  const minPercent = Math.min(100, Math.max(0, ((safeMin - safeMinLimit) / range) * 100))
  const maxPercent = Math.min(100, Math.max(0, ((safeMax - safeMinLimit) / range) * 100))

  const handleMinChange = (e) => {
    const val = Number(e.target.value)
    if (val <= safeMax) {
      onChange(val, safeMax)
    } else {
      onChange(safeMax, safeMax)
    }
  }

  const handleMaxChange = (e) => {
    const val = Number(e.target.value)
    if (val >= safeMin) {
      onChange(safeMin, val)
    } else {
      onChange(safeMin, safeMin)
    }
  }

  const handleMinInputChange = (e) => {
    const raw = e.target.value
    if (raw === '') {
      onChange('', safeMax)
      return
    }
    const val = Math.max(0, Number(raw))
    onChange(val, safeMax)
  }

  const handleMaxInputChange = (e) => {
    const raw = e.target.value
    if (raw === '') {
      onChange(safeMin, '')
      return
    }
    const val = Math.max(0, Number(raw))
    onChange(safeMin, val)
  }

  const handleInputBlur = () => {
    let finalMin = currentMin === '' ? safeMinLimit : Math.max(0, Number(currentMin))
    let finalMax = currentMax === '' ? safeMaxLimit : Math.max(0, Number(currentMax))

    if (finalMin > finalMax) {
      const temp = finalMin
      finalMin = finalMax
      finalMax = temp
    }
    onChange(finalMin, finalMax)
  }

  return (
    <div className="w-full space-y-2.5">
      {/* Two text inputs with 'to' in between */}
      <div className="flex items-center gap-2">
        <div className="relative flex-1">
          <span className="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">₹</span>
          <input
            id={minId}
            type="number"
            min={safeMinLimit}
            max={safeMaxLimit}
            placeholder="Min ₹"
            value={currentMin}
            onChange={handleMinInputChange}
            onBlur={handleInputBlur}
            className="w-full bg-[#F5F7FA] pl-6 pr-2.5 py-1.5 text-xs font-bold text-[#0B1F3A] rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] focus:bg-white transition"
          />
        </div>

        <span className="text-xs font-bold text-gray-400 uppercase tracking-wider">to</span>

        <div className="relative flex-1">
          <span className="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">₹</span>
          <input
            id={maxId}
            type="number"
            min={safeMinLimit}
            max={safeMaxLimit}
            placeholder="Max ₹"
            value={currentMax}
            onChange={handleMaxInputChange}
            onBlur={handleInputBlur}
            className="w-full bg-[#F5F7FA] pl-6 pr-2.5 py-1.5 text-xs font-bold text-[#0B1F3A] rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#FFC21A] focus:bg-white transition"
          />
        </div>
      </div>

      {/* Dual slider track */}
      <div className="relative h-6 flex items-center select-none pt-1">
        {/* Background track */}
        <div className="absolute w-full h-2 bg-gray-200 rounded-full" />

        {/* Active colored highlight track */}
        <div
          className="absolute h-2 bg-[#FFC21A] rounded-full shadow-xs transition-all duration-75"
          style={{
            left: `${minPercent}%`,
            width: `${Math.max(0, maxPercent - minPercent)}%`,
          }}
        />

        {/* Min handle */}
        <input
          type="range"
          min={safeMinLimit}
          max={safeMaxLimit}
          step={step}
          value={safeMin}
          onChange={handleMinChange}
          className="absolute w-full h-2 appearance-none bg-transparent pointer-events-none cursor-pointer z-20 accent-[#0B1F3A] [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#0B1F3A] [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-[#FFC21A] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:hover:scale-125 [&::-webkit-slider-thumb]:transition-transform [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#0B1F3A] [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-[#FFC21A] [&::-moz-range-thumb]:shadow-md"
        />

        {/* Max handle */}
        <input
          type="range"
          min={safeMinLimit}
          max={safeMaxLimit}
          step={step}
          value={safeMax}
          onChange={handleMaxChange}
          className="absolute w-full h-2 appearance-none bg-transparent pointer-events-none cursor-pointer z-30 accent-[#0B1F3A] [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#0B1F3A] [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-[#FFC21A] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:hover:scale-125 [&::-webkit-slider-thumb]:transition-transform [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#0B1F3A] [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-[#FFC21A] [&::-moz-range-thumb]:shadow-md"
        />
      </div>

      {/* Min/Max legend */}
      <div className="flex justify-between text-[10px] font-bold text-gray-400">
        <span>₹{safeMinLimit.toLocaleString('en-IN')}/hr</span>
        <span>₹{safeMaxLimit.toLocaleString('en-IN')}/hr</span>
      </div>
    </div>
  )
}

