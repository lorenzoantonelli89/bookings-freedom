<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\BookingModel;

class Bookings extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';
    protected $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        try {
            $bookings = $this->bookingModel->getAllBookings();
            
            return $this->respond([
                'status' => 'success',
                'data' => $bookings
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'error' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        try {
            $input = $this->request->getJSON();
            
            $data = [
                'name' => $input->name,
                'email' => $input->email,
                'date' => $input->date
            ];

            // Validazione tramite model
            if (!$this->bookingModel->validate($data)) {
                return $this->respond([
                    'error' => 'Dati non validi',
                    'errors' => $this->bookingModel->errors()
                ], 400);
            }

            $bookingId = $this->bookingModel->createBooking($data);
            
            if ($bookingId) {
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Prenotazione creata con successo',
                    'data' => [
                        'id' => $bookingId,
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'date' => $data['date']
                    ]
                ], 201);
            } else {
                return $this->respond([
                    'error' => 'Errore nella creazione della prenotazione'
                ], 500);
            }
            
        } catch (\Exception $e) {
            return $this->respond([
                'error' => 'Errore nella creazione: ' . $e->getMessage()
            ], 500);
        }
    }
} 