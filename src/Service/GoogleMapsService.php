<?php

namespace App\Service;

class GoogleMapsService
{
    private string $apiKey;

    public function __construct(string $googleMapsApiKey)
    {
        $this->apiKey = $googleMapsApiKey;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }
}
