import { render, screen, fireEvent, waitFor } from '@testing-library/react'
import '@testing-library/jest-dom'
import BookingsPage from '../app/bookings/page'

// Mock axios
jest.mock('axios', () => ({
  get: jest.fn(),
  post: jest.fn(),
}))

const mockAxios = require('axios')

describe('BookingsPage', () => {
  beforeEach(() => {
    jest.clearAllMocks()
  })

  it('renders booking form and table', () => {
    mockAxios.get.mockResolvedValue({
      data: { data: [] }
    })

    render(<BookingsPage />)
    
    expect(screen.getByText('Sistema Gestione Prenotazioni')).toBeInTheDocument()
    expect(screen.getByText('Nuova Prenotazione')).toBeInTheDocument()
    expect(screen.getByText('Prenotazioni Esistenti')).toBeInTheDocument()
  })

  it('displays bookings from API', async () => {
    const mockBookings = [
      {
        id: 1,
        name: 'Mario Rossi',
        email: 'mario@example.com',
        date: '2024-01-15T10:00:00Z'
      }
    ]

    mockAxios.get.mockResolvedValue({
      data: { data: mockBookings }
    })

    render(<BookingsPage />)
    
    await waitFor(() => {
      expect(screen.getByText('Mario Rossi')).toBeInTheDocument()
      expect(screen.getByText('mario@example.com')).toBeInTheDocument()
    })
  })

  it('shows error message when API fails', async () => {
    mockAxios.get.mockRejectedValue(new Error('API Error'))

    render(<BookingsPage />)
    
    await waitFor(() => {
      expect(screen.getByText('Errore nel caricamento delle prenotazioni')).toBeInTheDocument()
    })
  })
}) 