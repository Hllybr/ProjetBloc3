<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20270102121219 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY `FK_5E90F6D671E7FCCC`');
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY `FK_5E90F6D679F37AE5`');
        $this->addSql('DROP INDEX IDX_5E90F6D671E7FCCC ON inscription');
        $this->addSql('DROP INDEX IDX_5E90F6D679F37AE5 ON inscription');
        $this->addSql('ALTER TABLE inscription ADD user_id INT NOT NULL, ADD party_id INT NOT NULL, DROP id_user_id, DROP id_party_id');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D6A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D6213C1059 FOREIGN KEY (party_id) REFERENCES party (id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_inscription_user_party ON inscription (user_id, party_id)');
        $this->addSql('CREATE INDEX IDX_5E90F6D6A76ED395 ON inscription (user_id)');
        $this->addSql('CREATE INDEX IDX_5E90F6D6213C1059 ON inscription (party_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON user (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D6A76ED395');
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D6213C1059');
        $this->addSql('DROP INDEX uniq_inscription_user_party ON inscription');
        $this->addSql('DROP INDEX IDX_5E90F6D6A76ED395 ON inscription');
        $this->addSql('DROP INDEX IDX_5E90F6D6213C1059 ON inscription');
        $this->addSql('ALTER TABLE inscription ADD id_user_id INT NOT NULL, ADD id_party_id INT NOT NULL, DROP user_id, DROP party_id');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT `FK_5E90F6D671E7FCCC` FOREIGN KEY (id_party_id) REFERENCES party (id)');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT `FK_5E90F6D679F37AE5` FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_5E90F6D671E7FCCC ON inscription (id_party_id)');
        $this->addSql('CREATE INDEX IDX_5E90F6D679F37AE5 ON inscription (id_user_id)');
        $this->addSql('DROP INDEX UNIQ_8D93D649E7927C74 ON `user`');
    }
}
