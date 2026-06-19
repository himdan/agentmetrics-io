<?php

namespace App\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class FunctionalTestCase extends WebTestCase
{
    protected ?KernelBrowser $client = null;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->truncateTables();
    }

    protected function tearDown(): void
    {
        $this->client = null;
        parent::tearDown();
    }

    private function truncateTables(): void
    {
        $em = self::getContainer()->get('doctrine.orm.entity_manager');
        $connection = $em->getConnection();
        $schemaManager = $connection->createSchemaManager();
        $tables = $schemaManager->listTableNames();
        $connection->executeStatement('SET session_replication_role = replica;');
        foreach ($tables as $table) {
            if ('doctrine_migration_versions' !== $table) {
                $connection->executeStatement('TRUNCATE TABLE ' . $connection->quoteIdentifier($table) . ' CASCADE;');
            }
        }
        $connection->executeStatement('SET session_replication_role = DEFAULT;');
        $em->clear();
    }

    protected function jsonRequest(string $method, string $uri, array $data = []): array
    {
        $server = ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/ld+json'];

        $this->client->request($method, '/api'.$uri, [], [], $server, json_encode($data));

        return [
            'status' => $this->client->getResponse()->getStatusCode(),
            'content' => json_decode($this->client->getResponse()->getContent(), true) ?? [],
        ];
    }
}
