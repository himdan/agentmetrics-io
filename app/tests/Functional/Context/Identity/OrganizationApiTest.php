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
        $result = $this->jsonRequest('GET', '/organizations/00000000-0000-0000-0000-000000000000');

        $this->assertSame(404, $result['status']);
    }

    public function testDeleteOrganization(): void
    {
        $createResult = $this->jsonRequest('POST', '/organizations', ['name' => 'To Delete']);
        $id = $createResult['content']['id'] ?? null;
        $this->assertNotNull($id);

        $result = $this->jsonRequest('DELETE', '/organizations/'.$id);

        $this->assertSame(204, $result['status']);
    }
}
