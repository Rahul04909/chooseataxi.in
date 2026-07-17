<?php
namespace App\Services;

use Exception;
use WebSocket\Client;

class NestBookingSocket
{
    protected $client;

    public function __construct()
    {
        try {
            // Connect to NestJS socket server `/booking` namespace
            $this->client = new Client("ws://socket.chooseataxi.in/booking", [
                "headers" => [
                    "Authorization" => session()->get('token'),
                ],
            ]);
        } catch (Exception $e) {
            throw new Exception("Failed to connect to NestJS socket: " . $e->getMessage());
        }
    }

    /**
     * Create a booking (customer action)
     */
    public function createBooking(array $data)
    {
        $payload = [
            'event' => 'booking:create',
            'data'  => $data,
        ];

        $this->client->send(json_encode($payload));
        return $this->client->receive(); // wait for booking:created or booking:error
    }

    /**
     * Driver accepts a booking
     */
    public function acceptBooking(array $data)
    {
        $payload = [
            'event' => 'booking:accept',
            'data'  => $data,
        ];

        $this->client->send(json_encode($payload));
        return $this->client->receive(); // booking:accepted or booking:error
    }

    /**
     * Driver rejects a booking
     */
    public function rejectBooking(array $data)
    {
        $payload = [
            'event' => 'booking:reject',
            'data'  => $data,
        ];

        $this->client->send(json_encode($payload));
        return $this->client->receive();
    }

    /**
     * Update booking status
     */
    public function updateBooking(array $data)
    {
        $payload = [
            'event' => 'booking:update',
            'data'  => $data,
        ];

        $this->client->send(json_encode($payload));
        return $this->client->receive();
    }

    /**
     * Close the socket connection
     */
    public function close()
    {
        if ($this->client) {
            $this->client->close();
        }
    }
}
