import './globals.css'
import type { Metadata } from 'next'

export const metadata: Metadata = {
  title: 'FreedHome - Sistema Prenotazioni',
  description: 'Sistema di gestione prenotazioni',
}

export default function RootLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <html lang="it">
      <body className="bg-gray-50 min-h-screen">
        <div className="container mx-auto px-4 py-8">
          {children}
        </div>
      </body>
    </html>
  )
} 