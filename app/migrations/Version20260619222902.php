<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260619222902 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create Identity bounded context tables: organization, user, organization_member';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE identity_organization (name VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_FD522F295E237E06 ON identity_organization (name)');
        $this->addSql('CREATE TABLE identity_organization_member (role VARCHAR(20) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, organization_id UUID NOT NULL, user_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_13D7848632C8A3DE ON identity_organization_member (organization_id)');
        $this->addSql('CREATE INDEX IDX_13D78486A76ED395 ON identity_organization_member (user_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_org_member ON identity_organization_member (organization_id, user_id)');
        $this->addSql('CREATE TABLE identity_user (keycloak_id VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, display_name VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_39E1FCD491914B1 ON identity_user (keycloak_id)');
        $this->addSql('ALTER TABLE identity_organization_member ADD CONSTRAINT FK_13D7848632C8A3DE FOREIGN KEY (organization_id) REFERENCES identity_organization (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE identity_organization_member ADD CONSTRAINT FK_13D78486A76ED395 FOREIGN KEY (user_id) REFERENCES identity_user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE identity_organization_member DROP CONSTRAINT FK_13D7848632C8A3DE');
        $this->addSql('ALTER TABLE identity_organization_member DROP CONSTRAINT FK_13D78486A76ED395');
        $this->addSql('DROP TABLE identity_organization');
        $this->addSql('DROP TABLE identity_organization_member');
        $this->addSql('DROP TABLE identity_user');
    }
}
