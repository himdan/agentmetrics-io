<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260626112337 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE integration_integration DROP CONSTRAINT fk_8917203e32c8a3de');
        $this->addSql('DROP INDEX idx_8917203e32c8a3de');
        $this->addSql('ALTER TABLE integration_oauth_state DROP CONSTRAINT fk_506e754f32c8a3de');
        $this->addSql('DROP INDEX idx_506e754f32c8a3de');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE integration_integration ADD CONSTRAINT fk_8917203e32c8a3de FOREIGN KEY (organization_id) REFERENCES identity_organization (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_8917203e32c8a3de ON integration_integration (organization_id)');
        $this->addSql('ALTER TABLE integration_oauth_state ADD CONSTRAINT fk_506e754f32c8a3de FOREIGN KEY (organization_id) REFERENCES identity_organization (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_506e754f32c8a3de ON integration_oauth_state (organization_id)');
    }
}
