<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250329111703 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE article (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, image_url VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE categorie_article (article_id INT NOT NULL, categorie_id INT NOT NULL, INDEX IDX_5DB9A0C47294869C (article_id), INDEX IDX_5DB9A0C4BCF5E72D (categorie_id), PRIMARY KEY(article_id, categorie_id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE article_magasin (id INT AUTO_INCREMENT NOT NULL, article_id_id INT DEFAULT NULL, magasin_id_id INT DEFAULT NULL, prix VARCHAR(255) NOT NULL, INDEX IDX_B97D1B908F3EC46 (article_id_id), INDEX IDX_B97D1B902B2B9060 (magasin_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE collaborateur_liste (id INT AUTO_INCREMENT NOT NULL, colaborateur_id_id INT DEFAULT NULL, liste_id_id INT DEFAULT NULL, role VARCHAR(255) NOT NULL, INDEX IDX_2C3F8C919523000B (colaborateur_id_id), INDEX IDX_2C3F8C9160BF4AF9 (liste_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE liste (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE liste_article (id INT AUTO_INCREMENT NOT NULL, liste_id_id INT DEFAULT NULL, liste_article_magasin_id INT DEFAULT NULL, quantite INT NOT NULL, achete TINYINT(1) NOT NULL, INDEX IDX_B300963760BF4AF9 (liste_id_id), INDEX IDX_B3009637D6DFEDEE (liste_article_magasin_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE magasin (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, pseudo VARCHAR(100) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', available_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', delivered_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE categorie_article ADD CONSTRAINT FK_5DB9A0C47294869C FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE categorie_article ADD CONSTRAINT FK_5DB9A0C4BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B908F3EC46 FOREIGN KEY (article_id_id) REFERENCES article (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B902B2B9060 FOREIGN KEY (magasin_id_id) REFERENCES magasin (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE collaborateur_liste ADD CONSTRAINT FK_2C3F8C919523000B FOREIGN KEY (colaborateur_id_id) REFERENCES utilisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE collaborateur_liste ADD CONSTRAINT FK_2C3F8C9160BF4AF9 FOREIGN KEY (liste_id_id) REFERENCES liste (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE liste_article ADD CONSTRAINT FK_B300963760BF4AF9 FOREIGN KEY (liste_id_id) REFERENCES liste (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE liste_article ADD CONSTRAINT FK_B3009637D6DFEDEE FOREIGN KEY (liste_article_magasin_id) REFERENCES article_magasin (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE categorie_article DROP FOREIGN KEY FK_5DB9A0C47294869C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE categorie_article DROP FOREIGN KEY FK_5DB9A0C4BCF5E72D
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B908F3EC46
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B902B2B9060
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE collaborateur_liste DROP FOREIGN KEY FK_2C3F8C919523000B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE collaborateur_liste DROP FOREIGN KEY FK_2C3F8C9160BF4AF9
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE liste_article DROP FOREIGN KEY FK_B300963760BF4AF9
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE liste_article DROP FOREIGN KEY FK_B3009637D6DFEDEE
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE article
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE categorie_article
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE article_magasin
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE categorie
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE collaborateur_liste
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE liste
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE liste_article
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE magasin
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE utilisateur
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE messenger_messages
        SQL);
    }
}
