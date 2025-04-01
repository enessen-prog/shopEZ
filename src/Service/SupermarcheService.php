<?php

namespace App\Service;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SupermarcheService
{
    private HttpClientInterface $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    public function getSupermarches(): array
    {
        $url = 'https://overpass-api.de/api/interpreter?data=[out:json][timeout:25];node["shop"="supermarket"](44.0,4.0,46.5,7.5);out body;';
        $response = $this->client->request('GET', $url);
        $data = $response->toArray();

        $supermarches = [];
        foreach ($data['elements'] as $element) {
            if (isset($element['lat'], $element['lon'], $element['tags']['name'])) {
                $supermarches[] = [
                    'name' => $element['tags']['name'],
                    'lat' => $element['lat'],
                    'lng' => $element['lon'],
                ];
            }
        }

        return $supermarches;
    }
}