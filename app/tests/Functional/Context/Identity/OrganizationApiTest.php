<?php

namespace App\Tests\Functional\Context\Identity;

use App\Tests\Functional\FunctionalTestCase;

class OrganizationApiTest extends FunctionalTestCase
{
    public function testCreateOrganizationReturns201(): void
    {
        $result = $this->jsonRequest('POST', '/organizations', [
            'name' => 'API Test Org',
        ]);

        $this->assertSame(201, $result['status']);
        $this->assertArrayHasKey('@id', $result['content']);
        $this->assertSame('API Test Org', $result['content']['name']);
    }

    public function testListOrganizationsReturns200(): void
    {
        $this->jsonRequest('POST', '/organizations', ['name' => 'Org 1']);

        $result = $this->jsonRequest('GET', '/organizations');

        $this->assertSame(200, $result['status']);
        $this->assertArrayHasKey('hydra:member', $result['content']);
        $this->assertCount(1, $result['content']['hydra:member']);
    }

    public function testGetOrganizationReturns404ForUnknown(): void
    {
        $result = $this->jsonRequest('GET', '/organizations/00000000-0000-7000-8000-000000000000');

        $this->assertSame(404, $result['status']);
    }

    public function testDeleteOrganization(): void
    {
        $createResult = $this->jsonRequest('POST', '/organizations', ['name' => 'To Delete']);
        if (201 !== $createResult['status']) {
            fwrite(STDERR, PHP_EOL . 'CREATE FAILED: ' . ($createResult['content']['hydra:description'] ?? json_encode($createResult['content'])) . PHP_EOL);
        }
        $id = $createResult['content']['id'] ?? null;
        $this->assertNotNull($id);

        $result = $this->jsonRequest('DELETE', '/organizations/'.$id);
        if (204 !== $result['status']) {
            fwrite(STDERR, PHP_EOL . 'DELETE FAILED: ' . ($result['content']['hydra:description'] ?? json_encode($result['content'])) . PHP_EOL);
        }

        $this->assertSame(204, $result['status']);
    }

    public function testCreateOrganizationWithEmptyNameReturns422(): void
    {
        $result = $this->jsonRequest('POST', '/organizations', ['name' => '']);

        $this->assertSame(422, $result['status']);
        $this->assertArrayHasKey('violations', $result['content']);
    }

    public function testCreateOrganizationWithLongNameReturns422(): void
    {
        $result = $this->jsonRequest('POST', '/organizations', ['name' => str_repeat('a', 256)]);

        $this->assertSame(422, $result['status']);
        $this->assertArrayHasKey('violations', $result['content']);
    }
}
