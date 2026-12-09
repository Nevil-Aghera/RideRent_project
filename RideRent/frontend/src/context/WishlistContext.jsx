import React, { createContext, useContext, useState, useEffect, useCallback } from 'react'
import toast from 'react-hot-toast'
import api from '../api'
import { useAuth } from './AuthContext'

const WishlistContext = createContext(null)

const STORAGE_KEY_IDS = 'riderent_wishlist_ids'
const STORAGE_KEY_ITEMS = 'riderent_wishlist_items'

export function WishlistProvider({ children }) {
  const { isAuthenticated } = useAuth()

  // IDs of wishlisted vehicles for fast O(1) lookups
  const [wishlistIds, setWishlistIds] = useState(() => {
    try {
      const stored = localStorage.getItem(STORAGE_KEY_IDS)
      return stored ? JSON.parse(stored) : []
    } catch {
      return []
    }
  })

  // Full vehicle objects stored so the drawer/page renders complete details even offline
  const [wishlistItems, setWishlistItems] = useState(() => {
    try {
      const stored = localStorage.getItem(STORAGE_KEY_ITEMS)
      return stored ? JSON.parse(stored) : []
    } catch {
      return []
    }
  })

  // Drawer open/close state
  const [isWishlistOpen, setIsWishlistOpen] = useState(false)

  // Sync to localStorage whenever state changes
  useEffect(() => {
    try {
      localStorage.setItem(STORAGE_KEY_IDS, JSON.stringify(wishlistIds))
      localStorage.setItem(STORAGE_KEY_ITEMS, JSON.stringify(wishlistItems))
    } catch (e) {
      console.warn('Could not save wishlist to localStorage:', e)
    }
  }, [wishlistIds, wishlistItems])

  // Sync with DB when user is authenticated
  const syncWithServer = useCallback(async () => {
    if (!isAuthenticated) return

    try {
      // 1. Sync guest local storage items to server
      const localIds = wishlistIds.map(Number).filter(Boolean)
      if (localIds.length > 0) {
        await api.post('/wishlist/sync', { vehicle_ids: localIds })
      }

      // 2. Fetch latest wishlist from server
      const response = await api.get('/wishlist')
      if (response.data?.success) {
        const serverIds = (response.data.vehicle_ids || []).map(Number)
        const serverVehicles = response.data.vehicles || []

        setWishlistIds(serverIds)

        // Merge server vehicles with any local vehicle metadata
        setWishlistItems((prevItems) => {
          const itemMap = new Map()
          serverVehicles.forEach((v) => itemMap.set(Number(v.id), v))
          prevItems.forEach((v) => {
            if (serverIds.includes(Number(v.id)) && !itemMap.has(Number(v.id))) {
              itemMap.set(Number(v.id), v)
            }
          })
          return Array.from(itemMap.values())
        })
      }
    } catch (err) {
      console.warn('Failed to sync wishlist with server:', err)
    }
  }, [isAuthenticated, wishlistIds])

  // Trigger sync on login or auth change
  useEffect(() => {
    if (isAuthenticated) {
      syncWithServer()
    }
  }, [isAuthenticated])

  // Fast check if vehicle is saved
  const isWishlisted = useCallback(
    (vehicleId) => {
      if (!vehicleId) return false
      const idNum = Number(vehicleId)
      return wishlistIds.some((id) => Number(id) === idNum)
    },
    [wishlistIds]
  )

  // Optimistic Toggle Wishlist (Used by heart button on cards)
  const toggleWishlist = useCallback(
    async (vehicle) => {
      if (!vehicle || !vehicle.id) return

      const vehicleId = Number(vehicle.id)
      const alreadySaved = isWishlisted(vehicleId)

      if (alreadySaved) {
        // Remove optimistically
        setWishlistIds((prev) => prev.filter((id) => Number(id) !== vehicleId))
        setWishlistItems((prev) => prev.filter((item) => Number(item.id) !== vehicleId))
        toast('Removed from wishlist', {
          icon: '🤍',
          id: `wishlist-${vehicleId}`,
        })

        if (isAuthenticated) {
          try {
            await api.post('/wishlist/toggle', { vehicle_id: vehicleId })
          } catch (err) {
            console.error('Failed to remove from backend wishlist:', err)
          }
        }
      } else {
        // Add optimistically
        setWishlistIds((prev) => [...prev, vehicleId])
        setWishlistItems((prev) => {
          const exists = prev.some((item) => Number(item.id) === vehicleId)
          return exists ? prev : [vehicle, ...prev]
        })
        toast.success('Added to wishlist', {
          icon: '❤️',
          id: `wishlist-${vehicleId}`,
        })

        if (isAuthenticated) {
          try {
            await api.post('/wishlist/toggle', { vehicle_id: vehicleId })
          } catch (err) {
            console.error('Failed to add to backend wishlist:', err)
          }
        }
      }
    },
    [isWishlisted, isAuthenticated]
  )

  // Direct remove helper (Used by drawer remove button)
  const removeFromWishlist = useCallback(
    async (vehicleId) => {
      if (!vehicleId) return
      const idNum = Number(vehicleId)

      setWishlistIds((prev) => prev.filter((id) => Number(id) !== idNum))
      setWishlistItems((prev) => prev.filter((item) => Number(item.id) !== idNum))
      toast('Removed from wishlist', {
        icon: '🤍',
        id: `wishlist-${idNum}`,
      })

      if (isAuthenticated) {
        try {
          await api.post('/wishlist/toggle', { vehicle_id: idNum })
        } catch (err) {
          console.error('Failed to remove from server wishlist:', err)
        }
      }
    },
    [isAuthenticated]
  )

  const openWishlist = useCallback(() => setIsWishlistOpen(true), [])
  const closeWishlist = useCallback(() => setIsWishlistOpen(false), [])

  const value = {
    wishlistIds,
    wishlistItems,
    wishlistCount: wishlistIds.length,
    isWishlisted,
    toggleWishlist,
    removeFromWishlist,
    isWishlistOpen,
    openWishlist,
    closeWishlist,
    syncWithServer,
  }

  return (
    <WishlistContext.Provider value={value}>
      {children}
    </WishlistContext.Provider>
  )
}

export function useWishlist() {
  const context = useContext(WishlistContext)
  if (!context) {
    throw new Error('useWishlist must be used within a WishlistProvider')
  }
  return context
}
