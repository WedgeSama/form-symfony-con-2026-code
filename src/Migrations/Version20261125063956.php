<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261125063956 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contact ADD COLUMN street VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE contact ADD COLUMN postal_code VARCHAR(20) DEFAULT NULL');
        $this->addSql('ALTER TABLE contact ADD COLUMN city VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE contact ADD COLUMN country VARCHAR(2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE TEMPORARY TABLE __temp__contact AS SELECT id, name, email, phone FROM contact');
        $this->addSql('DROP TABLE contact');
        $this->addSql('CREATE TABLE contact (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL)');
        $this->addSql('INSERT INTO contact (id, name, email, phone) SELECT id, name, email, phone FROM __temp__contact');
        $this->addSql('DROP TABLE __temp__contact');
    }
}
