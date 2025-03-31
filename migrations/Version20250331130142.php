<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250331130142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ami (id INT AUTO_INCREMENT NOT NULL, id_receveur_id INT NOT NULL, id_envoyeur_id INT NOT NULL, is_acceptee TINYINT(1) NOT NULL, INDEX IDX_5269B413A1752BD1 (id_receveur_id), INDEX IDX_5269B4135F876A71 (id_envoyeur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE ami ADD CONSTRAINT FK_5269B413A1752BD1 FOREIGN KEY (id_receveur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE ami ADD CONSTRAINT FK_5269B4135F876A71 FOREIGN KEY (id_envoyeur_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE ami DROP FOREIGN KEY FK_5269B413A1752BD1');
        $this->addSql('ALTER TABLE ami DROP FOREIGN KEY FK_5269B4135F876A71');
        $this->addSql('DROP TABLE ami');
    }
}
