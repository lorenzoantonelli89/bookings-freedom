# Sistema di Gestione Prenotazioni

Sistema full-stack per la gestione delle prenotazioni con frontend Next.js e backend CodeIgniter 4.

## 🎯 Caratteristiche

- **Frontend**: Next.js 14 con TypeScript e Tailwind CSS
- **Backend**: CodeIgniter 4 con pattern MVC completo
- **Database**: MySQL con ORM Eloquent
- **Validazione**: Automatica tramite Model con messaggi personalizzati
- **API**: REST endpoints per gestione prenotazioni
- **Containerizzazione**: Docker e Docker Compose
- **CI/CD**: GitHub Actions per frontend

## 🚀 Setup Rapido con Docker

### Prerequisiti
- Docker
- Docker Compose

### Avvio del Progetto

```bash
# Clona il repository
git clone https://github.com/lorenzoantonelli89/bookings-freedom.git
cd bookings-freedom

# Copia il file delle variabili d'ambiente
cp env.example .env

# Modifica il file .env con i tuoi valori
# ⚠️ IMPORTANTE: Tutte le variabili sono obbligatorie
# Il sistema non funzionerà se le variabili non sono configurate correttamente

# Avvia tutti i servizi
docker-compose up -d

# Il progetto sarà disponibile su:
# Frontend: http://localhost:3000
# Backend API: http://localhost:8000
# Database: MySQL su localhost:3306
```

### Comandi Utili

```bash
# Avvia in background
docker-compose up -d

# Visualizza logs
docker-compose logs -f

# Ferma i servizi
docker-compose down

# Ricostruisci i container
docker-compose up --build

# Test Frontend
docker-compose exec frontend npm test

# Test Backend
docker-compose exec backend php spark test
```

### Struttura del Progetto

```
bookings-freedom/
├── frontend/          # Next.js application
├── backend/           # CodeIgniter 4 application
│   ├── app/
│   │   ├── Controllers/  # API Controllers
│   │   ├── Models/       # Database Models
│   │   └── Config/       # Configuration files
│   └── public/           # Entry point
├── docker-compose.yml # Docker configuration
├── .github/
│   └── workflows/
│       └── ci.yml     # CI/CD pipeline
└── README.md
```

## 🛠️ Sviluppo

### Frontend (Next.js)
- **Porta**: 3000
- **Framework**: Next.js 14 con TypeScript
- **Styling**: Tailwind CSS
- **Gestione Date**: UTC+2 per display locale
- **Validazione**: Client-side con feedback immediato

### Backend (CodeIgniter 4)
- **Porta**: 8000
- **Framework**: CodeIgniter 4 con pattern MVC
- **Database**: MySQL con ORM Eloquent
- **API**: REST endpoints per prenotazioni
- **Validazione**: Server-side tramite Model con messaggi personalizzati
- **Architettura**: Controller → Model → Database

### Database
- **Engine**: MySQL 8.0
- **Timezone**: UTC
- **Dati**: Prenotazioni (nome, email, data)

## 📋 API Endpoints

### GET /api/bookings
Restituisce lista delle prenotazioni ordinate per data (crescente)

**Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Mario Rossi",
      "email": "mario@example.com",
      "date": "2025-10-15 10:00:00",
      "created_at": "2025-08-05 21:35:27",
      "updated_at": "2025-08-05 21:35:27"
    }
  ]
}
```

### POST /api/bookings
Crea una nuova prenotazione

**Request:**
```json
{
  "name": "Mario Rossi",
  "email": "mario@example.com",
  "date": "2025-12-25 10:00:00"
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Prenotazione creata con successo",
  "data": {
    "id": 8,
    "name": "Mario Rossi",
    "email": "mario@example.com",
    "date": "2025-12-25 10:00:00"
  }
}
```

**Response Error:**
```json
{
  "error": "Dati non validi",
  "errors": {
    "name": "Il nome è obbligatorio",
    "email": "Inserisci un'email valida",
    "date": "La data è obbligatoria"
  }
}
```

## 🧪 Test

```bash
# Test Frontend
docker-compose exec frontend npm test

# Test Backend
docker-compose exec backend php spark test

# Test API
curl -X GET http://localhost:8000/api/bookings
curl -X POST http://localhost:8000/api/bookings \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@example.com","date":"2025-12-25 10:00:00"}'
```

## 🚀 Deploy

Il progetto è configurato per funzionare in ambiente locale con Docker. Per il deploy in produzione, è necessario configurare manualmente i servizi su piattaforme come Railway, Render, o simili.

### Prerequisiti Deploy
- Database MySQL
- Server PHP per backend
- Server Node.js per frontend
- Configurazione variabili d'ambiente

## 📝 Note Tecniche

- **Date**: Gestione locale delle date (salvate e visualizzate in formato locale)
- **Validazione**: Completa validazione lato client e server tramite CodeIgniter Model
- **Error Handling**: Gestione dettagliata degli errori con messaggi personalizzati
- **Responsive**: Design moderno e responsive con Tailwind CSS
- **API**: REST endpoints per gestione prenotazioni
- **Architettura**: Pattern MVC completo con CodeIgniter 4
- **Database**: ORM Eloquent per operazioni database sicure

## 🏗️ Architettura

### Pattern MVC (CodeIgniter 4)
```
backend/app/
├── Controllers/
│   └── Bookings.php          # Gestisce le richieste API
├── Models/
│   └── BookingModel.php      # Logica business e validazione
└── Config/
    ├── Database.php          # Configurazione database
    ├── Routes.php            # Definizione routes
    └── App.php              # Configurazione applicazione
```

### Flusso Dati
1. **Request** → Controller (Bookings.php)
2. **Validazione** → Model (BookingModel.php)
3. **Database** → ORM Eloquent
4. **Response** → JSON API

## 🔒 Sicurezza

- **Variabili d'ambiente**: Tutte le credenziali sono gestite tramite variabili d'ambiente
- **Nessun fallback**: Il sistema non include valori di default hardcoded per credenziali sensibili
- **File .env**: Il file .env è escluso dal repository per sicurezza
- **Configurazione obbligatoria**: Tutte le variabili d'ambiente devono essere configurate correttamente
- **Validazione**: Server-side tramite CodeIgniter Model con sanitizzazione automatica
- **ORM**: Protezione da SQL injection tramite Eloquent ORM 