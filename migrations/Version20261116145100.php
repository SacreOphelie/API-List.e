<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261116145100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE genre (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE gift (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, url VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, price NUMERIC(10, 2) DEFAULT NULL, importance VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, wishlist_id INT NOT NULL, reserved_by_id INT DEFAULT NULL, INDEX IDX_A47C990DFB8E54CD (wishlist_id), INDEX IDX_A47C990DBCDB4AF4 (reserved_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE gift_contribution (id INT AUTO_INCREMENT NOT NULL, amount NUMERIC(10, 2) NOT NULL, gift_id INT NOT NULL, user_id INT NOT NULL, UNIQUE INDEX unique_gift_user (gift_id, user_id), INDEX IDX_52BFCED097A95A83 (gift_id), INDEX IDX_52BFCED0A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hobby (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE theme (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE theme_image (id INT AUTO_INCREMENT NOT NULL, image_path VARCHAR(255) NOT NULL, theme_id INT NOT NULL, INDEX IDX_9D1F8FBA59027487 (theme_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_hobby (user_id INT NOT NULL, hobby_id INT NOT NULL, INDEX IDX_DBA6086FA76ED395 (user_id), INDEX IDX_DBA6086F322B2123 (hobby_id), PRIMARY KEY (user_id, hobby_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_genre (user_id INT NOT NULL, genre_id INT NOT NULL, INDEX IDX_6192C8A0A76ED395 (user_id), INDEX IDX_6192C8A04296D31F (genre_id), PRIMARY KEY (user_id, genre_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE wishlist (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, is_public TINYINT NOT NULL, event_date DATE DEFAULT NULL, event_time TIME DEFAULT NULL, event_location VARCHAR(255) DEFAULT NULL, information LONGTEXT DEFAULT NULL, updated_at DATETIME NOT NULL, show_gift TINYINT NOT NULL, owner_id INT NOT NULL, theme_id INT NOT NULL, cover_image_id INT NOT NULL, INDEX IDX_9CE12A317E3C61F9 (owner_id), INDEX IDX_9CE12A3159027487 (theme_id), INDEX IDX_9CE12A31E5A0E336 (cover_image_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE wishlist_share (wishlist_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_BBA3F5A2FB8E54CD (wishlist_id), INDEX IDX_BBA3F5A2A76ED395 (user_id), PRIMARY KEY (wishlist_id, user_id)) DEFAULT CHARACTER SET utf8mb4');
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
        $this->addSql('ALTER TABLE gift DROP FOREIGN KEY FK_A47C990DFB8E54CD');
        $this->addSql('ALTER TABLE gift DROP FOREIGN KEY FK_A47C990DBCDB4AF4');
        $this->addSql('ALTER TABLE gift_contribution DROP FOREIGN KEY FK_52BFCED097A95A83');
        $this->addSql('ALTER TABLE gift_contribution DROP FOREIGN KEY FK_52BFCED0A76ED395');
        $this->addSql('ALTER TABLE theme_image DROP FOREIGN KEY FK_9D1F8FBA59027487');
        $this->addSql('ALTER TABLE user_hobby DROP FOREIGN KEY FK_DBA6086FA76ED395');
        $this->addSql('ALTER TABLE user_hobby DROP FOREIGN KEY FK_DBA6086F322B2123');
        $this->addSql('ALTER TABLE user_genre DROP FOREIGN KEY FK_6192C8A0A76ED395');
        $this->addSql('ALTER TABLE user_genre DROP FOREIGN KEY FK_6192C8A04296D31F');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A317E3C61F9');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A3159027487');
        $this->addSql('ALTER TABLE wishlist DROP FOREIGN KEY FK_9CE12A31E5A0E336');
        $this->addSql('ALTER TABLE wishlist_share DROP FOREIGN KEY FK_BBA3F5A2FB8E54CD');
        $this->addSql('ALTER TABLE wishlist_share DROP FOREIGN KEY FK_BBA3F5A2A76ED395');
        $this->addSql('DROP TABLE genre');
        $this->addSql('DROP TABLE gift');
        $this->addSql('DROP TABLE gift_contribution');
        $this->addSql('DROP TABLE hobby');
        $this->addSql('DROP TABLE theme');
        $this->addSql('DROP TABLE theme_image');
        $this->addSql('DROP TABLE user_hobby');
        $this->addSql('DROP TABLE user_genre');
        $this->addSql('DROP TABLE wishlist');
        $this->addSql('DROP TABLE wishlist_share');
    }
}
