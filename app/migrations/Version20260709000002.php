<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260709000002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create integration_tracked_project table for GitHub Projects v2 tracking';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE integration_tracked_project (
            id UUID NOT NULL,
            integration_id UUID NOT NULL,
            organization_id UUID NOT NULL,
            provider_type VARCHAR(50) NOT NULL,
            provider_project_id VARCHAR(255) NOT NULL,
            title VARCHAR(255) NOT NULL,
            created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
            PRIMARY KEY(id)
        )');
        $this->addSql('CREATE UNIQUE INDEX uniq_integration_project ON integration_tracked_project (integration_id, provider_project_id)');
        $this->addSql('ALTER TABLE integration_tracked_project ADD CONSTRAINT FK_tracked_project_integration FOREIGN KEY (integration_id) REFERENCES integration_integration (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE integration_tracked_project');
    }
}
