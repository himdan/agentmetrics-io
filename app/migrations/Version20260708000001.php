<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260708000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create integration_tracked_repository table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE integration_tracked_repository (
            id UUID NOT NULL,
            integration_id UUID NOT NULL,
            organization_id UUID NOT NULL,
            provider_type VARCHAR(50) NOT NULL,
            provider_repo_id VARCHAR(255) NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            name VARCHAR(255) NOT NULL,
            is_private BOOLEAN NOT NULL,
            html_url VARCHAR(500) NOT NULL,
            description TEXT DEFAULT NULL,
            default_branch VARCHAR(255) NOT NULL,
            created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
            PRIMARY KEY(id)
        )');
        $this->addSql('CREATE INDEX IDX_CB6A41109E82DDEA ON integration_tracked_repository (integration_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_integration_repo ON integration_tracked_repository (integration_id, provider_repo_id)');
        $this->addSql('ALTER TABLE integration_tracked_repository ADD CONSTRAINT FK_CB6A41109E82DDEA FOREIGN KEY (integration_id) REFERENCES integration_integration (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('COMMENT ON COLUMN integration_tracked_repository.created_at IS \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE integration_tracked_repository DROP CONSTRAINT FK_CB6A41109E82DDEA');
        $this->addSql('DROP TABLE integration_tracked_repository');
    }
}
