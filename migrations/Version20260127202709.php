<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260127202709 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE article DROP FOREIGN KEY `fk_article_categorie`');
        $this->addSql('ALTER TABLE article DROP FOREIGN KEY `fk_article_fournisseur`');
        $this->addSql('ALTER TABLE benefices_details DROP FOREIGN KEY `fk_benefices_details_benefices`');
        $this->addSql('ALTER TABLE benefices_details DROP FOREIGN KEY `fk_benefices_details_vente_detail`');
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY `fk_commande_admin`');
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY `fk_commande_fournisseur`');
        $this->addSql('ALTER TABLE commande_detail DROP FOREIGN KEY `fk_commande_detail_article`');
        $this->addSql('ALTER TABLE commande_detail DROP FOREIGN KEY `fk_commande_detail_commande`');
        $this->addSql('ALTER TABLE mouvement_stock DROP FOREIGN KEY `fk_mouvement_stock_article`');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY `fk_paiement_vente`');
        $this->addSql('ALTER TABLE precommande DROP FOREIGN KEY `fk_precommande_article`');
        $this->addSql('ALTER TABLE precommande DROP FOREIGN KEY `fk_precommande_user`');
        $this->addSql('ALTER TABLE reservation_stock DROP FOREIGN KEY `fk_reservation_article`');
        $this->addSql('ALTER TABLE reservation_stock DROP FOREIGN KEY `fk_reservation_user`');
        $this->addSql('ALTER TABLE retour DROP FOREIGN KEY `fk_retour_article`');
        $this->addSql('ALTER TABLE retour DROP FOREIGN KEY `fk_retour_user`');
        $this->addSql('ALTER TABLE retour DROP FOREIGN KEY `fk_retour_vente`');
        $this->addSql('ALTER TABLE retour_detail DROP FOREIGN KEY `fk_retour_detail_article`');
        $this->addSql('ALTER TABLE retour_detail DROP FOREIGN KEY `fk_retour_detail_retour`');
        $this->addSql('ALTER TABLE vente DROP FOREIGN KEY `fk_vente_user`');
        $this->addSql('ALTER TABLE vente_detail DROP FOREIGN KEY `fk_vente_detail_article`');
        $this->addSql('ALTER TABLE vente_detail DROP FOREIGN KEY `fk_vente_detail_vente`');
        $this->addSql('DROP TABLE article');
        $this->addSql('DROP TABLE benefices');
        $this->addSql('DROP TABLE benefices_details');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE commande');
        $this->addSql('DROP TABLE commande_detail');
        $this->addSql('DROP TABLE fournisseur');
        $this->addSql('DROP TABLE mouvement_stock');
        $this->addSql('DROP TABLE paiement');
        $this->addSql('DROP TABLE precommande');
        $this->addSql('DROP TABLE reservation_stock');
        $this->addSql('DROP TABLE retour');
        $this->addSql('DROP TABLE retour_detail');
        $this->addSql('DROP TABLE vente');
        $this->addSql('DROP TABLE vente_detail');
        $this->addSql('ALTER TABLE user DROP nom, DROP prenom, DROP telephone, DROP is_active, DROP created_at');
        $this->addSql('ALTER TABLE user RENAME INDEX email TO UNIQ_IDENTIFIER_EMAIL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE article (id INT AUTO_INCREMENT NOT NULL, nom_article VARCHAR(60) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, description TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, id_categorie INT NOT NULL, id_fournisseur INT NOT NULL, date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP, quantite_stock INT NOT NULL, stock_min INT DEFAULT 5 NOT NULL, prix_vente NUMERIC(10, 2) NOT NULL, prix_achat NUMERIC(10, 2) NOT NULL, image VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, actif TINYINT DEFAULT 1, INDEX fk_article_categorie (id_categorie), INDEX fk_article_fournisseur (id_fournisseur), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE benefices (id_benefice INT AUTO_INCREMENT NOT NULL, id_vente INT NOT NULL, montant_vente NUMERIC(10, 2) NOT NULL, cout_total_achat NUMERIC(10, 2) NOT NULL, benefice_net NUMERIC(10, 2) NOT NULL, date_vente DATETIME NOT NULL, INDEX id_vente (id_vente), PRIMARY KEY (id_benefice)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE benefices_details (id_benefice_detail INT AUTO_INCREMENT NOT NULL, id_vente_detail INT NOT NULL, id_article INT NOT NULL, prix_vente NUMERIC(10, 2) NOT NULL, prix_achat NUMERIC(10, 2) NOT NULL, quantite INT NOT NULL, benefice_ligne NUMERIC(10, 2) NOT NULL, id_benefice INT NOT NULL, INDEX fk_benefices_details_benefices (id_benefice), INDEX fk_benefices_details_vente_detail (id_vente_detail), INDEX id_article (id_article), PRIMARY KEY (id_benefice_detail)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom_categorie VARCHAR(60) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, description VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, actif TINYINT DEFAULT 1, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE commande (id INT AUTO_INCREMENT NOT NULL, id_fournisseur INT NOT NULL, date_commande DATETIME DEFAULT CURRENT_TIMESTAMP, montant_total NUMERIC(10, 2) NOT NULL, statut_commande ENUM(\'EN_ATTENTE\', \'LIVREE\', \'ANNULEE\') CHARACTER SET utf8mb4 DEFAULT \'EN_ATTENTE\' COLLATE `utf8mb4_0900_ai_ci`, id_admin INT DEFAULT NULL, INDEX fk_commande_admin (id_admin), INDEX fk_commande_fournisseur (id_fournisseur), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE commande_detail (id INT AUTO_INCREMENT NOT NULL, id_commande INT NOT NULL, id_article INT NOT NULL, quantite INT NOT NULL, prix_unitaire NUMERIC(10, 2) NOT NULL, INDEX fk_commande_detail_article (id_article), INDEX fk_commande_detail_commande (id_commande), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE fournisseur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, email_principal VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, telephone_principal VARCHAR(20) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, ville VARCHAR(60) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, code_postal VARCHAR(20) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, pays VARCHAR(60) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, actif TINYINT DEFAULT 1, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE mouvement_stock (id INT AUTO_INCREMENT NOT NULL, id_article INT NOT NULL, type_mouvement ENUM(\'ENTREE\', \'SORTIE\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, quantite INT NOT NULL, reference VARCHAR(50) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, motif VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, quantite_apres INT DEFAULT NULL, note_interne TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, date_mouvement DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX fk_mouvement_stock_article (id_article), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE paiement (id INT AUTO_INCREMENT NOT NULL, id_vente INT NOT NULL, montant NUMERIC(10, 2) NOT NULL, methode ENUM(\'CARTE\', \'CASH\', \'VIREMENT\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, statut ENUM(\'PAYE\', \'EN_ATTENTE\', \'ECHEC\') CHARACTER SET utf8mb4 DEFAULT \'PAYE\' NOT NULL COLLATE `utf8mb4_0900_ai_ci`, date_paiement DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, INDEX fk_paiement_vente (id_vente), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE precommande (id INT AUTO_INCREMENT NOT NULL, id_article INT NOT NULL, id_user INT DEFAULT NULL, nom_client VARCHAR(100) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, telephone_client VARCHAR(20) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, quantite INT NOT NULL, prix_unitaire NUMERIC(10, 2) DEFAULT NULL, montant_total NUMERIC(10, 2) DEFAULT NULL, date_precommande DATETIME NOT NULL, date_livraison_estimee DATE DEFAULT NULL, description TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_0900_ai_ci`, paiement_statut ENUM(\'NON_PAYE\', \'EN_ATTENTE\', \'PAYE\') CHARACTER SET utf8mb4 DEFAULT \'NON_PAYE\' COLLATE `utf8mb4_0900_ai_ci`, statut ENUM(\'NOUVEAU\', \'CONFIRME\', \'ANNULE\') CHARACTER SET utf8mb4 DEFAULT \'NOUVEAU\' COLLATE `utf8mb4_0900_ai_ci`, INDEX fk_precommande_article (id_article), INDEX fk_precommande_user (id_user), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE reservation_stock (id INT AUTO_INCREMENT NOT NULL, id_article INT NOT NULL, id_user INT NOT NULL, quantite INT NOT NULL, date_reservation DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, expiration DATETIME NOT NULL, INDEX fk_reservation_article (id_article), INDEX fk_reservation_user (id_user), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE retour (id INT AUTO_INCREMENT NOT NULL, id_vente INT NOT NULL, id_client INT NOT NULL, id_article INT NOT NULL, quantite INT NOT NULL, motif_retour VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, statut_retour ENUM(\'EN_ATTENTE\', \'ACCEPTE\', \'REFUSE\', \'REMBOURSE\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, date_retour DATETIME NOT NULL, montant_rembourse NUMERIC(10, 2) DEFAULT NULL, INDEX fk_retour_article (id_article), INDEX fk_retour_user (id_client), INDEX fk_retour_vente (id_vente), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE retour_detail (id_retour_detail INT AUTO_INCREMENT NOT NULL, id_retour INT NOT NULL, id_article INT NOT NULL, quantite INT NOT NULL, prix_unitaire NUMERIC(10, 2) NOT NULL, total_prix_retour NUMERIC(10, 2) NOT NULL, INDEX fk_retour_detail_article (id_article), INDEX fk_retour_detail_retour (id_retour), PRIMARY KEY (id_retour_detail)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE vente (id INT AUTO_INCREMENT NOT NULL, id_user INT NOT NULL, date_vente DATETIME DEFAULT CURRENT_TIMESTAMP, statut ENUM(\'EN_ATTENTE\', \'PAYEE\', \'ANNULEE\') CHARACTER SET utf8mb4 DEFAULT \'EN_ATTENTE\' NOT NULL COLLATE `utf8mb4_0900_ai_ci`, total NUMERIC(10, 2) DEFAULT NULL, INDEX idx_vente_user (id_user), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE vente_detail (id INT AUTO_INCREMENT NOT NULL, id_vente INT NOT NULL, id_article INT NOT NULL, quantite INT NOT NULL, prix_unitaire_vente NUMERIC(10, 2) NOT NULL, total_vendu NUMERIC(10, 2) NOT NULL, INDEX fk_vente_detail_article (id_article), INDEX fk_vente_detail_vente (id_vente), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE article ADD CONSTRAINT `fk_article_categorie` FOREIGN KEY (id_categorie) REFERENCES categorie (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE article ADD CONSTRAINT `fk_article_fournisseur` FOREIGN KEY (id_fournisseur) REFERENCES fournisseur (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE benefices_details ADD CONSTRAINT `fk_benefices_details_benefices` FOREIGN KEY (id_benefice) REFERENCES benefices (id_benefice) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE benefices_details ADD CONSTRAINT `fk_benefices_details_vente_detail` FOREIGN KEY (id_vente_detail) REFERENCES vente_detail (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT `fk_commande_admin` FOREIGN KEY (id_admin) REFERENCES user (id) ON UPDATE CASCADE ON DELETE SET NULL');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT `fk_commande_fournisseur` FOREIGN KEY (id_fournisseur) REFERENCES fournisseur (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE commande_detail ADD CONSTRAINT `fk_commande_detail_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE commande_detail ADD CONSTRAINT `fk_commande_detail_commande` FOREIGN KEY (id_commande) REFERENCES commande (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE mouvement_stock ADD CONSTRAINT `fk_mouvement_stock_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT `fk_paiement_vente` FOREIGN KEY (id_vente) REFERENCES vente (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE precommande ADD CONSTRAINT `fk_precommande_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE precommande ADD CONSTRAINT `fk_precommande_user` FOREIGN KEY (id_user) REFERENCES user (id) ON UPDATE CASCADE ON DELETE SET NULL');
        $this->addSql('ALTER TABLE reservation_stock ADD CONSTRAINT `fk_reservation_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservation_stock ADD CONSTRAINT `fk_reservation_user` FOREIGN KEY (id_user) REFERENCES user (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE retour ADD CONSTRAINT `fk_retour_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE retour ADD CONSTRAINT `fk_retour_user` FOREIGN KEY (id_client) REFERENCES user (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE retour ADD CONSTRAINT `fk_retour_vente` FOREIGN KEY (id_vente) REFERENCES vente (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE retour_detail ADD CONSTRAINT `fk_retour_detail_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE retour_detail ADD CONSTRAINT `fk_retour_detail_retour` FOREIGN KEY (id_retour) REFERENCES retour (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE vente ADD CONSTRAINT `fk_vente_user` FOREIGN KEY (id_user) REFERENCES user (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE vente_detail ADD CONSTRAINT `fk_vente_detail_article` FOREIGN KEY (id_article) REFERENCES article (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE vente_detail ADD CONSTRAINT `fk_vente_detail_vente` FOREIGN KEY (id_vente) REFERENCES vente (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE `user` ADD nom VARCHAR(50) DEFAULT NULL, ADD prenom VARCHAR(50) DEFAULT NULL, ADD telephone VARCHAR(20) DEFAULT NULL, ADD is_active TINYINT DEFAULT 1, ADD created_at DATETIME DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE `user` RENAME INDEX uniq_identifier_email TO email');
    }
}
