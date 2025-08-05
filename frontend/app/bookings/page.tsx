'use client'

import { useState, useEffect } from 'react'
import { format, parseISO } from 'date-fns'
import { zonedTimeToUtc, utcToZonedTime } from 'date-fns-tz'
import axios from 'axios'

interface Booking {
  id: number
  name: string
  email: string
  date: string
}

export default function BookingsPage() {
  const [bookings, setBookings] = useState<Booking[]>([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    date: ''
  })
  const [submitting, setSubmitting] = useState(false)
  const [sortOrder, setSortOrder] = useState<'asc' | 'desc'>('asc')

  // Carica le prenotazioni
  const fetchBookings = async () => {
    try {
      setLoading(true)
      const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000'
      const response = await axios.get(`${apiUrl}/api/bookings`)
      setBookings(response.data.data)
      setError('')
    } catch (err) {
      setError('Errore nel caricamento delle prenotazioni')
      console.error(err)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchBookings()
  }, [])

  // Gestisce l'invio del form
  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    
    if (!formData.name || !formData.email || !formData.date) {
      setError('Tutti i campi sono obbligatori')
      return
    }

    try {
      setSubmitting(true)
      setError('')

      // Converti la data locale in formato Y-m-d H:i:s
      const localDate = new Date(formData.date)
      
      // Formatta la data in Y-m-d H:i:s
      const formattedDate = localDate.getFullYear() + '-' + 
        String(localDate.getMonth() + 1).padStart(2, '0') + '-' + 
        String(localDate.getDate()).padStart(2, '0') + ' ' + 
        String(localDate.getHours()).padStart(2, '0') + ':' + 
        String(localDate.getMinutes()).padStart(2, '0') + ':00'

      const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000'
      const response = await axios.post(`${apiUrl}/api/bookings`, {
        name: formData.name,
        email: formData.email,
        date: formattedDate
      })

      // Reset form
      setFormData({ name: '', email: '', date: '' })
      
      // Ricarica le prenotazioni
      await fetchBookings()
      
    } catch (err: any) {
      if (err.response?.data?.errors) {
        setError(Object.values(err.response.data.errors).flat().join(', '))
      } else {
        setError('Errore nella creazione della prenotazione')
      }
      console.error(err)
    } finally {
      setSubmitting(false)
    }
  }

  // Mostra la data così come salvata nel database
  const formatLocalDate = (utcDate: string) => {
    return format(parseISO(utcDate), 'dd/MM/yyyy HH:mm')
  }

  // Gestisce l'ordinamento per data
  const handleSortByDate = () => {
    const newOrder = sortOrder === 'asc' ? 'desc' : 'asc'
    setSortOrder(newOrder)
    
    const sortedBookings = [...bookings].sort((a, b) => {
      const dateA = new Date(a.date).getTime()
      const dateB = new Date(b.date).getTime()
      return newOrder === 'asc' ? dateA - dateB : dateB - dateA
    })
    
    setBookings(sortedBookings)
  }

  return (
    <div className="max-w-6xl mx-auto">
      <h1 className="text-3xl font-bold text-gray-900 mb-8">
        Sistema Gestione Prenotazioni
      </h1>

      {/* Form per nuova prenotazione */}
      <div className="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 className="text-xl font-semibold mb-4">Nuova Prenotazione</h2>
        
        <form onSubmit={handleSubmit} className="space-y-4">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Nome *
              </label>
              <input
                type="text"
                value={formData.name}
                onChange={(e) => setFormData({...formData, name: e.target.value})}
                className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500"
                placeholder="Inserisci il nome"
              />
            </div>
            
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Email *
              </label>
              <input
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({...formData, email: e.target.value})}
                className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500"
                placeholder="email@example.com"
              />
            </div>
            
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">
                Data e Ora *
              </label>
              <input
                type="datetime-local"
                value={formData.date}
                onChange={(e) => setFormData({...formData, date: e.target.value})}
                className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500"
              />
            </div>
          </div>
          
          {error && (
            <div className="text-red-600 text-sm">{error}</div>
          )}
          
          <button
            type="submit"
            disabled={submitting}
            className="bg-primary-600 text-white px-6 py-2 rounded-md hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {submitting ? 'Creazione...' : 'Crea Prenotazione'}
          </button>
        </form>
      </div>

      {/* Tabella prenotazioni */}
      <div className="bg-white rounded-lg shadow-md overflow-hidden">
        <div className="px-6 py-4 border-b border-gray-200">
          <h2 className="text-xl font-semibold">Prenotazioni Esistenti</h2>
        </div>
        
        {loading ? (
          <div className="p-6 text-center text-gray-500">
            Caricamento prenotazioni...
          </div>
        ) : bookings.length === 0 ? (
          <div className="p-6 text-center text-gray-500">
            Nessuna prenotazione trovata
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200">
              <thead className="bg-gray-50">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nome
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Email
                  </th>
                  <th 
                    className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none"
                    onClick={handleSortByDate}
                  >
                    Data e Ora {sortOrder === 'asc' ? '↑' : '↓'}
                  </th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {bookings.map((booking) => (
                  <tr key={booking.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                      {booking.name}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {booking.email}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {formatLocalDate(booking.date)}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  )
} 