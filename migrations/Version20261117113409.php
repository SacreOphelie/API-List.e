<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261117113409 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE friendship (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(10) NOT NULL, follower_id INT NOT NULL, followed_id INT NOT NULL, UNIQUE INDEX unique_follower_followed (follower_id, followed_id), INDEX IDX_7234A45FAC24F853 (follower_id), INDEX IDX_7234A45FD956F010 (followed_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE friendship ADD CONSTRAINT FK_7234A45FAC24F853 FOREIGN KEY (follower_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE friendship ADD CONSTRAINT FK_7234A45FD956F010 FOREIGN KEY (followed_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE gift ADD CONSTRAINT FK_A47C990DFB8E54CD FOREIGN KEY (wishlist_id) REFERENCES wishlist (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE gift ADD CONSTRAINT FK_A47C990DBCDB4AF4 FOREIGN KEY (reserved_by_id) REFERENCES user (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE gift_contribution ADD CONSTRAINT FK_52BFCED097A95A83 FOREIGN KEY (gift_id) REFERENCES gift (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE gift_contribution ADD CONSTRAINT FK_52BFCED0A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE theme_image ADD CONSTRAINT FK_9D1F8FBA59027487 FOREIGN KEY (theme_id) REFERENCES theme (id)');
        $this->addSql('ALTER TABLE user_hobby ADD CONSTRAINT FK_DBA6086FA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_hobby ADD CONSTRAINT FK_DBA6086F322B2123 FOREIGN KEY (hobby_id) REFERENCES hobby (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_genre ADD CONSTRAINT FK_6192C8A0A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_genre ADD CONSTRAINT FK_6192C8A04296D31F FOREIGN KEY (genre_id) REFERENCES genre (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE wishlist ADD CONSTRAINT FK_9CE12A317E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE wishlist ADD CONSTRAINT FK_9CE12A3159027487 FOREIGN KEY (theme_id) REFERENCES theme (id)');
        $this->addSql('ALTER TABLE wishlist ADD CONSTRAINT FK_9CE12A31E5A0E336 FOREIGN KEY (cover_image_id) REFERENCES theme_image (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE wishlist_share ADD CONSTRAINT FK_BBA3F5A2FB8E54CD FOREIGN KEY (wishlist_id) REFERENCES wishlist (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE wishlist_share ADD CONSTRAINT FK_BBA3F5A2A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE friendship DROP FOREIGN KEY FK_7234A45FAC24F853');
        $this->addSql('ALTER TABLE friendship DROP FOREIGN KEY FK_7234A45FD956F010');
        $this->addSql('DROP TABLE friendship');
        $this->addSql('ALTER TABLE gift DROP FOREIGN KEY FK_A47C990DFB8E54CD');
        $this->addSql('ALTER TABLE gift DROP FOREIGN KEY FK_A47C990DBCDB4AF4');
        $this->addSql('ALTER TABLE gift_contribution DROP FOREIGN KEY FK_52BFCED097A95A83');
        $this->addSql('ALTER TABLE gift_contribution DROP FOREIGN KEY FK_52BFCED0A76ED395');
        $this->addSql('ALTER TABLE theme_image DROP FOREIGN KEY FK_9D1F8FBA59027487');
        $this->addSql('ALTER TABLE user_genre DROP FOREIGN KEY FK_6192C8A0A76ED395');
        $this->addSql('ALTER TABLE user_genre DROP FOREIGN KEY FK_6192C8A04296D31F');
        $this->addSql('ALTER TABLE user_hobby DROP FOREIGN KEY FK_DBA6086FA76ED395');
        $this->addSql('ALTER TABLE user_hobby DROP FOREIGN KEY FK_DBA6086F322B2123');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A317E3C61F9');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A3159027487');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A31E5A0E336');
        $this->addSql('ALTER TABLE wishlist_share DROP FOREIGN KEY FK_BBA3F5A2FB8E54CD');
        $this->addSql('ALTER TABLE wishlist_share DROP FOREIGN KEY FK_BBA3F5A2A76ED395');
    }
}
