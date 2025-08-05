<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['name', 'email', 'date', 'created_at', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email',
        'date' => 'required|valid_date'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Il nome è obbligatorio',
            'min_length' => 'Il nome deve essere di almeno 2 caratteri',
            'max_length' => 'Il nome non può superare i 100 caratteri'
        ],
        'email' => [
            'required' => 'L\'email è obbligatoria',
            'valid_email' => 'Inserisci un\'email valida'
        ],
        'date' => [
            'required' => 'La data è obbligatoria',
            'valid_date' => 'Inserisci una data valida'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Get all bookings ordered by date (ascending)
     */
    public function getAllBookings()
    {
        return $this->orderBy('date', 'ASC')->findAll();
    }

    /**
     * Create a new booking
     */
    public function createBooking($data)
    {
        return $this->insert($data);
    }

    /**
     * Get booking by ID
     */
    public function getBookingById($id)
    {
        return $this->find($id);
    }

    /**
     * Update booking
     */
    public function updateBooking($id, $data)
    {
        return $this->update($id, $data);
    }

    /**
     * Delete booking
     */
    public function deleteBooking($id)
    {
        return $this->delete($id);
    }
} 