export function VehicleCardSkeleton() {
  return (
    <div className="bg-white rounded-xl border border-gray-200 overflow-hidden animate-pulse">
      <div className="aspect-[16/10] bg-gray-200"></div>
      <div className="p-5 space-y-3">
        <div className="h-3 bg-gray-200 rounded w-1/4"></div>
        <div className="h-5 bg-gray-200 rounded w-3/4"></div>
        <div className="h-10 bg-gray-100 rounded"></div>
        <div className="flex justify-between items-center pt-2">
          <div className="h-6 bg-gray-200 rounded w-1/3"></div>
          <div className="h-9 bg-gray-200 rounded w-1/4"></div>
        </div>
      </div>
    </div>
  )
}

export function TableSkeleton({ rows = 5, cols = 5 }) {
  return (
    <div className="w-full bg-white rounded-xl border border-gray-200 p-4 animate-pulse space-y-4">
      <div className="h-8 bg-gray-100 rounded w-1/3"></div>
      <div className="space-y-3">
        {Array.from({ length: rows }).map((_, i) => (
          <div key={i} className="flex gap-4">
            {Array.from({ length: cols }).map((_, j) => (
              <div key={j} className="h-6 bg-gray-100 rounded flex-1"></div>
            ))}
          </div>
        ))}
      </div>
    </div>
  )
}
