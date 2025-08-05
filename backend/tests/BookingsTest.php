<?php

namespace Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

class BookingsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App\Controllers';

    public function testGetBookings()
    {
        $result = $this->get('/api/bookings');
        
        $this->assertTrue($result->isOK());
        $this->assertJson($result->getBody());
    }

    public function testCreateBooking()
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'date' => '2024-01-15T10:00:00Z'
        ];

        $result = $this->post('/api/bookings', json_encode($data));
        
        $this->assertTrue($result->isOK());
        $this->assertJson($result->getBody());
    }

    public function testCreateBookingValidation()
    {
        $data = [
            'name' => '', // Nome vuoto
            'email' => 'invalid-email',
            'date' => 'invalid-date'
        ];

        $result = $this->post('/api/bookings', json_encode($data));
        
        $this->assertTrue($result->getStatusCode() === 400);
    }
} 