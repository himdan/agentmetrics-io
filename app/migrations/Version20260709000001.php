<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260709000001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add integration_id column to integration_oauth_state for reconnect flow';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE integration_oauth_state ADD integration_id UUID DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE integration_oauth_state DROP integration_id');
    }
}
