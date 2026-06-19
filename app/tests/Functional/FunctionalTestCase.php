<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class FunctionalTestCase extends WebTestCase
{
    protected function setUp(): void
    {
        self::bootKernel();
    }

    protected function jsonRequest(string $method, string $uri, array $data = []): array
    {
        $client = static::createClient();
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'];

        $client->request($method, '/api'.$uri, [], [], $server, json_encode($data));

        return [
            'status' => $client->getResponse()->getStatusCode(),
            'content' => json_decode($client->getResponse()->getContent(), true) ?? [],
        ];
    }
}
