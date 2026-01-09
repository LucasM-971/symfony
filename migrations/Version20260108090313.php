<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260108090313 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE article ADD CONSTRAINT FK_23A0E66A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_23A0E66A76ED395 ON article (user_id)');
        $this->addSql('DROP INDEX idx_created_at ON contact_messages');
        $this->addSql('DROP INDEX idx_status ON contact_messages');
        $this->addSql('DROP INDEX idx_email ON contact_messages');
        $this->addSql('ALTER TABLE contact_messages CHANGE message message LONGTEXT NOT NULL, CHANGE status status VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD is_verified TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article DROP FOREIGN KEY FK_23A0E66A76ED395');
        $this->addSql('DROP INDEX IDX_23A0E66A76ED395 ON article');
        $this->addSql('ALTER TABLE article DROP user_id');
        $this->addSql('ALTER TABLE contact_messages CHANGE message message TEXT NOT NULL, CHANGE status status VARCHAR(50) DEFAULT \'new\'');
        $this->addSql('CREATE INDEX idx_created_at ON contact_messages (created_at)');
        $this->addSql('CREATE INDEX idx_status ON contact_messages (status)');
        $this->addSql('CREATE INDEX idx_email ON contact_messages (email)');
        $this->addSql('ALTER TABLE user DROP is_verified');
    }
}
