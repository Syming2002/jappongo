<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230101604 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE grade_level (id INT AUTO_INCREMENT NOT NULL, grade_level_name VARCHAR(50) NOT NULL, grade_level_short_name VARCHAR(1) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hiragana (id INT AUTO_INCREMENT NOT NULL, hiragana_character VARCHAR(1) NOT NULL, stroke_count SMALLINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE kanji (id INT AUTO_INCREMENT NOT NULL, kanji_character VARCHAR(1) NOT NULL, stroke_count SMALLINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE kanji_radical (id INT AUTO_INCREMENT NOT NULL, kanji_radical_character VARCHAR(1) NOT NULL, stroke_count SMALLINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE kanji_radical_position (id INT AUTO_INCREMENT NOT NULL, kanji_radical_position_name VARCHAR(10) NOT NULL, kanji_radical_position_image LONGBLOB NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE katakana (id INT AUTO_INCREMENT NOT NULL, katakana_character VARCHAR(1) NOT NULL, stroke_count SMALLINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE kunyomi (id INT AUTO_INCREMENT NOT NULL, kunyomi_reading VARCHAR(10) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE onyomi (id INT AUTO_INCREMENT NOT NULL, onyomi_reading VARCHAR(10) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE romaji (id INT AUTO_INCREMENT NOT NULL, romaji_character VARCHAR(3) NOT NULL, romaji_character_kunrei VARCHAR(3) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE translation (id INT AUTO_INCREMENT NOT NULL, translation_word VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vocabulary (id INT AUTO_INCREMENT NOT NULL, japanese_word VARCHAR(25) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vocabulary_theme (id INT AUTO_INCREMENT NOT NULL, vocabulary_theme_name VARCHAR(25) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE grade_level');
        $this->addSql('DROP TABLE hiragana');
        $this->addSql('DROP TABLE kanji');
        $this->addSql('DROP TABLE kanji_radical');
        $this->addSql('DROP TABLE kanji_radical_position');
        $this->addSql('DROP TABLE katakana');
        $this->addSql('DROP TABLE kunyomi');
        $this->addSql('DROP TABLE onyomi');
        $this->addSql('DROP TABLE romaji');
        $this->addSql('DROP TABLE translation');
        $this->addSql('DROP TABLE vocabulary');
        $this->addSql('DROP TABLE vocabulary_theme');
    }
}
