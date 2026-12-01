-- =========================================================
-- Trouve1Stage - Base de données du Sprint 1
-- Tables utilisées : Code_NAF, Entreprise, Utilisateur
-- Importer ce fichier dans MySQL (phpMyAdmin ou terminal).
-- =========================================================

CREATE DATABASE IF NOT EXISTS trouve1stage
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE trouve1stage;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS Utilisateur;
DROP TABLE IF EXISTS Entreprise;
DROP TABLE IF EXISTS Code_NAF;
SET FOREIGN_KEY_CHECKS = 1;

-- Référentiel des codes NAF utilisés dans le formulaire entreprise.
CREATE TABLE Code_NAF (
    Code VARCHAR(50) PRIMARY KEY,
    Libellé VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

-- Une entreprise peut être liée à un compte utilisateur responsable.
CREATE TABLE Entreprise (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    SIREN BIGINT NOT NULL UNIQUE,
    Siège VARCHAR(100) NOT NULL,
    Code_Postal VARCHAR(10) NOT NULL,
    Code_NAF VARCHAR(50) NOT NULL,
    Lien_Gmaps VARCHAR(255) NULL,
    Email VARCHAR(100) NULL,
    Lien_Page_Carrière VARCHAR(255) NULL,
    Téléphone VARCHAR(20) NULL,
    Site VARCHAR(255) NULL,
    Affichable BOOLEAN NOT NULL DEFAULT TRUE,
    Est_Active BOOLEAN NOT NULL DEFAULT TRUE,
    Code VARCHAR(50) NOT NULL,
    CONSTRAINT fk_entreprise_code_naf
        FOREIGN KEY (Code) REFERENCES Code_NAF(Code)
) ENGINE=InnoDB;

-- Les mots de passe sont stockés sous forme de hash (VARCHAR(255)).
-- ID_1 est conservé pour respecter le MCD, mais sa relation vers Offre
-- sera ajoutée lorsque la table Offre sera créée dans un prochain sprint.
CREATE TABLE Utilisateur (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    MDP VARCHAR(255) NOT NULL,
    StatutCompte VARCHAR(50) DEFAULT 'Actif',
    ADMIN BOOLEAN NOT NULL DEFAULT FALSE,
    Nom VARCHAR(50) NULL,
    Prénom VARCHAR(50) NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Date_Inscription DATE NOT NULL,
    Est_Entreprise BOOLEAN NOT NULL DEFAULT FALSE,
    ID_1 INT NULL,
    ID_2 INT NULL,
    CONSTRAINT fk_utilisateur_entreprise
        FOREIGN KEY (ID_2) REFERENCES Entreprise(ID)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Quelques codes NAF d'exemple pour tester le formulaire.
-- Tu pourras compléter cette liste avec le référentiel officiel.
INSERT INTO Code_NAF (Code, Libellé) VALUES
('62.01Z', 'Programmation informatique'),
('62.02A', 'Conseil en systèmes et logiciels informatiques'),
('62.09Z', 'Autres activités informatiques'),
('63.11Z', 'Traitement de données, hébergement et activités connexes'),
('70.22Z', 'Conseil pour les affaires et autres conseils de gestion'),
('78.10Z', 'Activités des agences de placement de main-d’œuvre');
-- Trouve1Stage : structure pour la recherche d'entreprises (MVP)
-- A charger en UTF-8 (HeidiSQL : choisir l'encodage UTF-8 a l'ouverture du fichier).
-- Ce script ne contient PAS d'entreprises : importer ensuite le fichier d'import, puis apres_import.sql.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS trouve1stage CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trouve1stage;

DROP TABLE IF EXISTS situe_entreprise;
DROP TABLE IF EXISTS entreprise;
DROP TABLE IF EXISTS departement;
DROP TABLE IF EXISTS code_naf;

CREATE TABLE code_naf (
    code    VARCHAR(10)  PRIMARY KEY,
    libelle VARCHAR(255) NOT NULL
);

CREATE TABLE departement (
    code VARCHAR(3)   PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL
);

-- Colonnes sans accents (siege, telephone, lien_page_carriere) pour eviter les problemes d'encodage.
-- code_naf : simple attribut (pas de cle etrangere) pour que l'import ne bloque pas sur un code inconnu.
CREATE TABLE entreprise (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    nom                VARCHAR(255) NOT NULL,
    siren              CHAR(9),
    siege              VARCHAR(500),
    code_postal        VARCHAR(20),
    code_naf           VARCHAR(10),
    lien_gmaps         TEXT,
    email              VARCHAR(255),
    lien_page_carriere TEXT,
    telephone          VARCHAR(50),
    site               TEXT,
    affichable         TINYINT(1) NOT NULL DEFAULT 1,
    est_active         TINYINT(1) NOT NULL DEFAULT 1
);

-- Association Situe_Entreprise (remplie par apres_import.sql a partir du code postal)
CREATE TABLE situe_entreprise (
    id_entreprise    INT        NOT NULL,
    code_departement VARCHAR(3) NOT NULL,
    PRIMARY KEY (id_entreprise, code_departement),
    FOREIGN KEY (id_entreprise)    REFERENCES entreprise(id)  ON DELETE CASCADE,
    FOREIGN KEY (code_departement) REFERENCES departement(code)
);

INSERT INTO code_naf VALUES
    ('58.29A', 'Edition de logiciels systeme et de reseau'),
    ('58.29B', 'Edition de logiciels outils de developpement et de langages'),
    ('58.29C', 'Edition de logiciels applicatifs'),
    ('62.01Z', 'Programmation informatique'),
    ('62.02A', 'Conseil en systemes et logiciels informatiques'),
    ('62.03Z', 'Gestion d''installations informatiques'),
    ('62.09Z', 'Autres activites informatiques'),
    ('63.11Z', 'Traitement de donnees, hebergement et activites connexes');

INSERT INTO departement VALUES
    ('01','Ain'),('02','Aisne'),('03','Allier'),('04','Alpes-de-Haute-Provence'),('05','Hautes-Alpes'),
    ('06','Alpes-Maritimes'),('07','Ardeche'),('08','Ardennes'),('09','Ariege'),('10','Aube'),
    ('11','Aude'),('12','Aveyron'),('13','Bouches-du-Rhone'),('14','Calvados'),('15','Cantal'),
    ('16','Charente'),('17','Charente-Maritime'),('18','Cher'),('19','Correze'),('2A','Corse-du-Sud'),
    ('2B','Haute-Corse'),('21','Cote-d''Or'),('22','Cotes-d''Armor'),('23','Creuse'),('24','Dordogne'),
    ('25','Doubs'),('26','Drome'),('27','Eure'),('28','Eure-et-Loir'),('29','Finistere'),
    ('30','Gard'),('31','Haute-Garonne'),('32','Gers'),('33','Gironde'),('34','Herault'),
    ('35','Ille-et-Vilaine'),('36','Indre'),('37','Indre-et-Loire'),('38','Isere'),('39','Jura'),
    ('40','Landes'),('41','Loir-et-Cher'),('42','Loire'),('43','Haute-Loire'),('44','Loire-Atlantique'),
    ('45','Loiret'),('46','Lot'),('47','Lot-et-Garonne'),('48','Lozere'),('49','Maine-et-Loire'),
    ('50','Manche'),('51','Marne'),('52','Haute-Marne'),('53','Mayenne'),('54','Meurthe-et-Moselle'),
    ('55','Meuse'),('56','Morbihan'),('57','Moselle'),('58','Nievre'),('59','Nord'),
    ('60','Oise'),('61','Orne'),('62','Pas-de-Calais'),('63','Puy-de-Dome'),('64','Pyrenees-Atlantiques'),
    ('65','Hautes-Pyrenees'),('66','Pyrenees-Orientales'),('67','Bas-Rhin'),('68','Haut-Rhin'),('69','Rhone'),
    ('70','Haute-Saone'),('71','Saone-et-Loire'),('72','Sarthe'),('73','Savoie'),('74','Haute-Savoie'),
    ('75','Paris'),('76','Seine-Maritime'),('77','Seine-et-Marne'),('78','Yvelines'),('79','Deux-Sevres'),
    ('80','Somme'),('81','Tarn'),('82','Tarn-et-Garonne'),('83','Var'),('84','Vaucluse'),
    ('85','Vendee'),('86','Vienne'),('87','Haute-Vienne'),('88','Vosges'),('89','Yonne'),
    ('90','Territoire de Belfort'),('91','Essonne'),('92','Hauts-de-Seine'),('93','Seine-Saint-Denis'),('94','Val-de-Marne'),
    ('95','Val-d''Oise'),('971','Guadeloupe'),('972','Martinique'),('973','Guyane'),('974','La Reunion'),
    ('976','Mayotte');

    USE trouve1stage;
SET NAMES utf8mb4;


INSERT INTO `entreprise`
(`Nom`, `SIREN`, `siege`, `Code_Postal`, `Code_NAF`, `Lien_Gmaps`, `Email`, `lien_page_carriere`, `telephone`, `Site`, `Affichable`, `Est_Active`)
VALUES
    ('14MY', '952505634', '14 RUE DU MAIL 75002 PARIS', '75002', '62.02A', 'https://www.google.com/maps/search/?api=1&query=14MY+14+RUE+DU+MAIL+75002+PARIS+75002+PARIS', NULL, 'https://www.paris.fr/pages/les-points-paris-emploi-ppe-25787', '01 53 90 67 14', 'https://mairie14.paris.fr', TRUE, TRUE),
    ('1843 (1843)', '818944530', '140 B RUE DE RENNES 75006 PARIS', '75006', '62.02A', 'https://www.google.com/maps/search/?api=1&query=1843+%281843%29+140+B+RUE+DE+RENNES+75006+PARIS+75006+PARIS', NULL, NULL, NULL, 'https://gallica.bnf.fr', TRUE, TRUE),
    ('19 D', '800111650', '7 RUE DE L''HOPITAL MILITAIRE 59800 LILLE', '59800', '58.29C', 'https://www.google.com/maps/search/?api=1&query=19+D+7+RUE+DE+L%27HOPITAL+MILITAIRE+59800+LILLE+59800+LILLE', NULL, 'https://www.lille.fr/Votre-Mairie/La-municipalite-recrute', '03 20 49 50 00', 'https://www.lille.fr', TRUE, TRUE),
    ('1HEALTHSUPPORT', '907624290', '19-21 19 RUE DUMONT D''URVILLE 75016 PARIS', '75016', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=1HEALTHSUPPORT+19-21+19+RUE+DUMONT+D%27URVILLE+75016+PARIS+75016+PARIS', NULL, 'https://www.paris.fr/paris-recrute', '01 49 52 42 81', 'https://www.paris.fr', TRUE, TRUE),
    ('1SPATIAL FRANCE SAS', '334416336', '35-39 BOULEVARD ROMAIN ROLLAND 75014 PARIS 14', '75014', '62.02A', 'https://www.google.com/maps/search/?api=1&query=1SPATIAL+FRANCE+SAS+35-39+BOULEVARD+ROMAIN+ROLLAND+75014+PARIS+14+75014+PARIS+14', 'info@1spatial.com', 'https://1spatial.com/careers/', '01 71 33 01 00', 'https://1spatial.com', TRUE, TRUE),
    ('202 ECOMMERCE', '528075849', '10 RUE VIVIENNE 75002 PARIS', '75002', '62.02A', 'https://www.google.com/maps/search/?api=1&query=202+ECOMMERCE+10+RUE+VIVIENNE+75002+PARIS+75002+PARIS', NULL, 'https://www.202-ecommerce.com/202-ecommerce-recrutement/', '01 83 62 44 74', 'https://www.202-ecommerce.com', TRUE, TRUE),
    ('2BEVENTS', '819547324', '10 RUE MARIE ET LOUISE 75010 PARIS', '75010', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=2BEVENTS+10+RUE+MARIE+ET+LOUISE+75010+PARIS+75010+PARIS', NULL, NULL, NULL, 'http://www.twobevents.fr', TRUE, TRUE),
    ('2PACE (2PACE) (2PACE)', '888969193', '68 RUE NOLLET 75017 PARIS', '75017', '62.02A', 'https://www.google.com/maps/search/?api=1&query=2PACE+%282PACE%29+%282PACE%29+68+RUE+NOLLET+75017+PARIS+75017+PARIS', NULL, 'https://www.2pace.fr/people/', NULL, 'https://www.2pace.fr', TRUE, TRUE),
    ('2TONNES COMPAGNIE', '891135477', '9 VILLA WAGRAM-SAINT-HONORE 75008 PARIS', '75008', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=2TONNES+COMPAGNIE+9+VILLA+WAGRAM-SAINT-HONORE+75008+PARIS+75008+PARIS', 'contact@hability.cc', NULL, '07 68 94 29 59', 'https://www.2tonnes.org', TRUE, TRUE),
    ('3 C EVOLUTION', '429771363', '26 RUE BENOIT BENNIER 69260 CHARBONNIERES-LES-BAINS', '69260', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=3+C+EVOLUTION+26+RUE+BENOIT+BENNIER+69260+CHARBONNIERES-LES-BAINS+69260+CHARBONNIERES-LES-BAINS', NULL, NULL, '04 76 52 06 45', 'https://www.3c-e.com', TRUE, TRUE),
    ('3 KLES CONSULTING (3 KLES CONSULTING)', '751067752', '34 RUE GODOT DE MAUROY 75009 PARIS', '75009', '62.02A', 'https://www.google.com/maps/search/?api=1&query=3+KLES+CONSULTING+%283+KLES+CONSULTING%29+34+RUE+GODOT+DE+MAUROY+75009+PARIS+75009+PARIS', 'contact@3kles-consulting.com', 'https://www.3kles-consulting.com/', '55 55 55 55 55', 'https://www.3kles-consulting.com', TRUE, TRUE),
    ('3 KLES SERVICES', '808645253', '34 RUE GODOT DE MAUROY 75009 PARIS', '75009', '62.02A', 'https://www.google.com/maps/search/?api=1&query=3+KLES+SERVICES+34+RUE+GODOT+DE+MAUROY+75009+PARIS+75009+PARIS', 'contact@3kles-consulting.com', 'https://www.3kles-consulting.com/', '55 55 55 55 55', 'https://www.3kles-consulting.com', TRUE, TRUE),
    ('3 V FINANCE', '340192988', '9 PLACE VENDOME 75001 PARIS', '75001', '58.29C', 'https://www.google.com/maps/search/?api=1&query=3+V+FINANCE+9+PLACE+VENDOME+75001+PARIS+75001+PARIS', NULL, NULL, NULL, 'https://www.dnb.com', TRUE, TRUE),
    ('3D DIGITALS', '981742141', '47 BOULEVARD GOUVION-SAINT-CYR 75017 PARIS', '75017', '62.02A', 'https://www.google.com/maps/search/?api=1&query=3D+DIGITALS+47+BOULEVARD+GOUVION-SAINT-CYR+75017+PARIS+75017+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('3D SOFT', '394064679', '147 AVENUE DE MALAKOFF 75016 PARIS', '75016', '58.29C', 'https://www.google.com/maps/search/?api=1&query=3D+SOFT+147+AVENUE+DE+MALAKOFF+75016+PARIS+75016+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('3DNATIVES', '803086503', '157 BOULEVARD MACDONALD 75019 PARIS', '75019', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=3DNATIVES+157+BOULEVARD+MACDONALD+75019+PARIS+75019+PARIS', NULL, 'https://www.3dnatives.com/job/', '03 08 65 03 00', 'https://www.3dnatives.com', TRUE, TRUE),
    ('3MA GROUP (L''EUROPEENNE D''ENVOIS)', '490573219', 'PARC D''ACTIVITES 9 RUE MANFRED BEHR 68250 ROUFFACH', '68250', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=3MA+GROUP+%28L%27EUROPEENNE+D%27ENVOIS%29+PARC+D%27ACTIVITES+9+RUE+MANFRED+BEHR+68250+ROUFFACH+68250+ROUFFACH', NULL, 'https://www.3magroup.com/nous-connaitre/nous-rejoindre/', '03 89 73 29 73', 'https://www.3magroup.com', TRUE, TRUE),
    ('4 CONNECT (4 CONNECT)', '823675350', '16 RUE DES 4 CHEMINEES 92100 BOULOGNE BILLANCOURT', '92100', '62.02A', 'https://www.google.com/maps/search/?api=1&query=4+CONNECT+%284+CONNECT%29+16+RUE+DES+4+CHEMINEES+92100+BOULOGNE+BILLANCOURT+92100+BOULOGNE+BILLANCOURT', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('4D', '318918851', 'PARC DES ERABLES BATIMENT 4 66 ROUTE DE SARTROUVILLE 78230 LE PECQ', '78230', '58.29B', 'https://www.google.com/maps/search/?api=1&query=4D+PARC+DES+ERABLES+BATIMENT+4+66+ROUTE+DE+SARTROUVILLE+78230+LE+PECQ+78230+LE+PECQ', 'contact@ville-lepecq.org', 'https://www.ville-lepecq.fr/vos-services/emploi/un-eventail-de-services-2/', '01 30 61 21 21', 'https://www.ville-lepecq.fr', TRUE, TRUE),
    ('4FLOW FRANCE', '895384451', '24-26 24 RUE DE LA PEPINIERE 75008 PARIS', '75008', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=4FLOW+FRANCE+24-26+24+RUE+DE+LA+PEPINIERE+75008+PARIS+75008+PARIS', NULL, NULL, NULL, 'https://www.4flow.fr', TRUE, TRUE),
    ('4SH (4SH)', '493799605', '6 PLACE DE LA MADELEINE 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=4SH+%284SH%29+6+PLACE+DE+LA+MADELEINE+75008+PARIS+75008+PARIS', 'contact@4sh.fr', NULL, '09 63 28 62 73', 'https://www.4sh.fr', TRUE, TRUE),
    ('4TPM', '800105710', '60 RUE FRANCOIS IER 75008 PARIS', '75008', '58.29C', 'https://www.google.com/maps/search/?api=1&query=4TPM+60+RUE+FRANCOIS+IER+75008+PARIS+75008+PARIS', NULL, NULL, NULL, 'https://4tpm.fr', TRUE, TRUE),
    ('5 DEGRES (5 DEGRES DIGITAL ENGINEERING)', '538732165', '12 RUE DE LA BOURSE 75002 PARIS', '75002', '62.02A', 'https://www.google.com/maps/search/?api=1&query=5+DEGRES+%285+DEGRES+DIGITAL+ENGINEERING%29+12+RUE+DE+LA+BOURSE+75002+PARIS+75002+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('58 FACETTES', '881195713', '15 RUE VIGNON 75008 PARIS', '75008', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=58+FACETTES+15+RUE+VIGNON+75008+PARIS+75008+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('5COM CONSULTING', '523586444', '6 PLACE DES DEGRES 92800 PUTEAUX', '92800', '62.02A', 'https://www.google.com/maps/search/?api=1&query=5COM+CONSULTING+6+PLACE+DES+DEGRES+92800+PUTEAUX+92800+PUTEAUX', 'contact@volcanium.eu', NULL, '01 42 73 11 50', 'https://www.5com.fr', TRUE, TRUE),
    ('5EUROS (COMEUP)', '829285451', 'CENTRE D''AFFAIRES REIMS-BEZANNES 7 RUE PIERRE SALMON 51430 BEZANNES', '51430', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=5EUROS+%28COMEUP%29+CENTRE+D%27AFFAIRES+REIMS-BEZANNES+7+RUE+PIERRE+SALMON+51430+BEZANNES+51430+BEZANNES', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('6 WIND', '432424356', '3 AVENUE DES PRES 78180 MONTIGNY-LE-BRETONNEUX', '78180', '58.29A', 'https://www.google.com/maps/search/?api=1&query=6+WIND+3+AVENUE+DES+PRES+78180+MONTIGNY-LE-BRETONNEUX+78180+MONTIGNY-LE-BRETONNEUX', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('6TI (SYSTEI)', '413845983', '24 RUE DU COQ SAINT-MARCEAU 45100 ORLEANS', '45100', '62.02A', 'https://www.google.com/maps/search/?api=1&query=6TI+%28SYSTEI%29+24+RUE+DU+COQ+SAINT-MARCEAU+45100+ORLEANS+45100+ORLEANS', 'contact@axa.fr', 'https://infonet.fr/entreprises/55208173900047-aptar-france-sas/', '01 73 50 27 07', 'https://infonet.fr', TRUE, TRUE),
    ('74SOFTWARE', '433977980', 'PAE LES GLAISINS 3 RUE DU PRE FAUCON 74000 ANNECY', '74000', '58.29A', 'https://www.google.com/maps/search/?api=1&query=74SOFTWARE+PAE+LES+GLAISINS+3+RUE+DU+PRE+FAUCON+74000+ANNECY+74000+ANNECY', NULL, NULL, NULL, 'https://www.74software.com', TRUE, TRUE),
    ('99 DIGITAL (99 DIGITAL)', '839092202', '46 RUE RAFFET 75016 PARIS', '75016', '62.02A', 'https://www.google.com/maps/search/?api=1&query=99+DIGITAL+%2899+DIGITAL%29+46+RUE+RAFFET+75016+PARIS+75016+PARIS', NULL, NULL, NULL, 'https://99-digital.com', TRUE, TRUE),
    ('A & A PARTNERS (ARTSAFE)', '488454299', '10 ALLEE DU CHATEAU BLANC 59290 WASQUEHAL', '59290', '58.29B', 'https://www.google.com/maps/search/?api=1&query=A+%26+A+PARTNERS+%28ARTSAFE%29+10+ALLEE+DU+CHATEAU+BLANC+59290+WASQUEHAL+59290+WASQUEHAL', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('A & O IT SERVICES', '790128300', 'PARC ICADE - IMMEUBLE PANAMA 45 RUE DE VILLENEUVE 94150 RUNGIS', '94150', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=A+%26+O+IT+SERVICES+PARC+ICADE+-+IMMEUBLE+PANAMA+45+RUE+DE+VILLENEUVE+94150+RUNGIS+94150+RUNGIS', NULL, 'https://www.aoitgroup.com/about-a-and-o/careers', '01 34 45 19 10', 'https://www.aoitgroup.com', TRUE, TRUE),
    ('A 3 DISTRIB', '398358887', '2 RUE DE LA FLECHE 49300 CHOLET', '49300', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=A+3+DISTRIB+2+RUE+DE+LA+FLECHE+49300+CHOLET+49300+CHOLET', NULL, NULL, '02 53 59 12 40', 'https://www.a3distrib.fr', TRUE, TRUE),
    ('A J C INGENIERIE (MAKERS)', '414248203', '161 AVENUE DE VERDUN 94200 IVRY-SUR-SEINE', '94200', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=A+J+C+INGENIERIE+%28MAKERS%29+161+AVENUE+DE+VERDUN+94200+IVRY-SUR-SEINE+94200+IVRY-SUR-SEINE', NULL, NULL, NULL, 'https://www.cylex-locale.fr', TRUE, TRUE),
    ('A WORLD FOR US', '510489503', '229 RUE SAINT-HONORE 75001 PARIS', '75001', '58.29C', 'https://www.google.com/maps/search/?api=1&query=A+WORLD+FOR+US+229+RUE+SAINT-HONORE+75001+PARIS+75001+PARIS', NULL, NULL, NULL, 'https://www.aworldforus.com', TRUE, TRUE),
    ('A-SYSTEMS', '434983714', 'IMMEUBLE LE COLBERT 143 B RUE YVES LE COZ 78000 VERSAILLES', '78000', '58.29C', 'https://www.google.com/maps/search/?api=1&query=A-SYSTEMS+IMMEUBLE+LE+COLBERT+143+B+RUE+YVES+LE+COZ+78000+VERSAILLES+78000+VERSAILLES', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('A.M.A DIGITAL', '829804665', 'ESPACE AUKERA 109 CHEMIN DE CHIBAU 64500 SAINT-JEAN-DE-LUZ', '64500', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=A.M.A+DIGITAL+ESPACE+AUKERA+109+CHEMIN+DE+CHIBAU+64500+SAINT-JEAN-DE-LUZ+64500+SAINT-JEAN-DE-LUZ', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('A.S. TECHNOLOGIE (AS TECHNOLOGIE)', '417586609', '179 AVENUE CHARLES DE GAULLE 92200 NEUILLY-SUR-SEINE', '92200', '62.02A', 'https://www.google.com/maps/search/?api=1&query=A.S.+TECHNOLOGIE+%28AS+TECHNOLOGIE%29+179+AVENUE+CHARLES+DE+GAULLE+92200+NEUILLY-SUR-SEINE+92200+NEUILLY-SUR-SEINE', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('AAA DATA', '519071575', '2 RUE DE PRESBOURG 75008 PARIS', '75008', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=AAA+DATA+2+RUE+DE+PRESBOURG+75008+PARIS+75008+PARIS', 'info@aaa-data.fr', 'https://www.aaa-data.fr/nous-rejoindre/', '01 49 52 52 00', 'https://www.aaa-data.fr', TRUE, TRUE),
    ('AAMSET (AAMSET SYSTEMES ET RESEAUX INFORMATIQUES)', '443399613', '56 BOULEVARD VOLTAIRE 75011 PARIS', '75011', '62.02A', 'https://www.google.com/maps/search/?api=1&query=AAMSET+%28AAMSET+SYSTEMES+ET+RESEAUX+INFORMATIQUES%29+56+BOULEVARD+VOLTAIRE+75011+PARIS+75011+PARIS', NULL, NULL, '01 55 73 21 50', 'https://www.aamset.com', TRUE, TRUE),
    ('AAREON FRANCE', '324590413', '9 A 11 IMMEUBLE NEWTON 9 RUE JEANNE BRACONNIER 92360 MEUDON', '92360', '58.29C', 'https://www.google.com/maps/search/?api=1&query=AAREON+FRANCE+9+A+11+IMMEUBLE+NEWTON+9+RUE+JEANNE+BRACONNIER+92360+MEUDON+92360+MEUDON', NULL, 'https://www.aareon.fr/a-propos/nous-rejoindre/nos-offres', '01 45 37 92 30', 'https://www.aareon.fr', TRUE, TRUE),
    ('AB CUBE (AB CUBE) (AB CUBE)', '490191194', '34 BOULEVARD DES ITALIENS 75009 PARIS', '75009', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=AB+CUBE+%28AB+CUBE%29+%28AB+CUBE%29+34+BOULEVARD+DES+ITALIENS+75009+PARIS+75009+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('AB INITIO SOFTWARE', '439823345', '1 RUE DANTON 75006 PARIS', '75006', '62.02A', 'https://www.google.com/maps/search/?api=1&query=AB+INITIO+SOFTWARE+1+RUE+DANTON+75006+PARIS+75006+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('AB TASTY', '518685540', '8 RUE SAINTE-CECILE 75009 PARIS', '75009', '62.02A', 'https://www.google.com/maps/search/?api=1&query=AB+TASTY+8+RUE+SAINTE-CECILE+75009+PARIS+75009+PARIS', NULL, NULL, '01 84 17 87 52', 'http://www.liwio.com', TRUE, TRUE),
    ('ABALON STUDIO', '951694132', '23 RUE DE BERRI 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ABALON+STUDIO+23+RUE+DE+BERRI+75008+PARIS+75008+PARIS', NULL, 'https://www.abalon-consulting.com/nous-rejoindre', '01 85 13 60 90', 'https://www.abalon-consulting.com', TRUE, TRUE),
    ('ABBYY FRANCE', '803668136', '43-47 43 AVENUE DE LA GRANDE ARMEE 75016 PARIS', '75016', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ABBYY+FRANCE+43-47+43+AVENUE+DE+LA+GRANDE+ARMEE+75016+PARIS+75016+PARIS', NULL, 'https://www.abbyy.com/company/careers/', NULL, 'https://www.abbyy.com', TRUE, TRUE),
    ('ABC SALLES (ABC SALLES)', '484456884', '282 RUE DES PYRENEES 75020 PARIS', '75020', '62.09Z', 'https://www.google.com/maps/search/?api=1&query=ABC+SALLES+%28ABC+SALLES%29+282+RUE+DES+PYRENEES+75020+PARIS+75020+PARIS', NULL, 'https://www.abcsalles.com/recrutement', NULL, 'https://www.abcsalles.com', TRUE, TRUE),
    ('ABE CLEARING', '419020193', '40 RUE DE COURCELLES 75008 PARIS', '75008', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=ABE+CLEARING+40+RUE+DE+COURCELLES+75008+PARIS+75008+PARIS', NULL, 'https://www.ebaclearing.eu/career/welcome/', '01 53 67 07 00', 'https://www.ebaclearing.eu', TRUE, TRUE),
    ('ABERDEEN SERVICES FRANCE', '793206186', '60 AVENUE CHARLES DE GAULLE 92200 NEUILLY-SUR-SEINE', '92200', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ABERDEEN+SERVICES+FRANCE+60+AVENUE+CHARLES+DE+GAULLE+92200+NEUILLY-SUR-SEINE+92200+NEUILLY-SUR-SEINE', 'secretariat@mairiebatilly.fr', NULL, '03 28 38 45 45', 'https://entreprises.lagazettefrance.fr', TRUE, TRUE),
    ('ABILDOC (YNEIA)', '850078551', '29 RUE DE LISBONNE 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ABILDOC+%28YNEIA%29+29+RUE+DE+LISBONNE+75008+PARIS+75008+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ABS INGENIERIE', '477844302', '95 RUE DU FAUBOURG SAINT-ANTOINE 75011 PARIS', '75011', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ABS+INGENIERIE+95+RUE+DU+FAUBOURG+SAINT-ANTOINE+75011+PARIS+75011+PARIS', NULL, 'https://www.abs-ingenierie.com/nous-rejoindre/', '01 56 61 11 87', 'https://www.abs-ingenierie.com', TRUE, TRUE),
    ('ABSYSS', '353281561', '15 A 17 15 BOULEVARD DU GENERAL DE GAULLE 92120 MONTROUGE', '92120', '58.29A', 'https://www.google.com/maps/search/?api=1&query=ABSYSS+15+A+17+15+BOULEVARD+DU+GENERAL+DE+GAULLE+92120+MONTROUGE+92120+MONTROUGE', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACASI', '832730733', '8 RUE DU DELTA 75009 PARIS', '75009', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ACASI+8+RUE+DU+DELTA+75009+PARIS+75009+PARIS', 'hello@acasi.io', NULL, '01 82 88 31 20', 'https://www.acasi.io', TRUE, TRUE),
    ('ACCEIS (ACCEIS)', '813569795', '12 RUE DU BOURG NOUVEAU 35000 RENNES', '35000', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACCEIS+%28ACCEIS%29+12+RUE+DU+BOURG+NOUVEAU+35000+RENNES+35000+RENNES', 'contact@acceis.fr', 'https://www.acceis.fr/recrutement-cybersecurite/', NULL, 'https://www.acceis.fr', TRUE, TRUE),
    ('ACCELEX TECHNOLOGY', '840950893', '28 AVENUE DES PEPINIERES 94260 FRESNES', '94260', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=ACCELEX+TECHNOLOGY+28+AVENUE+DES+PEPINIERES+94260+FRESNES+94260+FRESNES', NULL, NULL, NULL, 'https://www.accelexsystems.com', TRUE, TRUE),
    ('ACCELITE', '424933992', '122 RUE DE PROVENCE 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACCELITE+122+RUE+DE+PROVENCE+75008+PARIS+75008+PARIS', NULL, 'https://www.accelite.com/nous-rejoindre/', '01 83 95 45 30', 'https://www.accelite.com', TRUE, TRUE),
    ('ACCENTURE POST-TRADE PROCESSING SAS', '792687097', '118 AVENUE DE FRANCE 75013 PARIS', '75013', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACCENTURE+POST-TRADE+PROCESSING+SAS+118+AVENUE+DE+FRANCE+75013+PARIS+75013+PARIS', NULL, 'https://www.accenture.com/fr-fr/services/talent-organization', '01 53 23 55 55', 'https://www.accenture.com', TRUE, TRUE),
    ('ACCES, INCLUSIVE TECH', '822001665', '14 RUE LESAULT 93500 PANTIN', '93500', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACCES%2C+INCLUSIVE+TECH+14+RUE+LESAULT+93500+PANTIN+93500+PANTIN', 'contact@acces-inclusivetech.fr', 'https://acces-inclusivetech.fr/job-coaching-accenture/', '01 84 03 08 59', 'https://acces-inclusivetech.fr', TRUE, TRUE),
    ('ACCESS42 (ACS HORIZONS)', '503062408', '21 B RUE DU SIMPLON 75018 PARIS', '75018', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=ACCESS42+%28ACS+HORIZONS%29+21+B+RUE+DU+SIMPLON+75018+PARIS+75018+PARIS', 'bonjour@access42.net', 'https://access42.net/recrutement/', '09 72 45 06 14', 'https://access42.net', TRUE, TRUE),
    ('ACCESSOLUTIONS', '453867749', '2 RUE TRUILLOT 23 RUE RASPAIL 94200 IVRY-SUR-SEINE', '94200', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACCESSOLUTIONS+2+RUE+TRUILLOT+23+RUE+RASPAIL+94200+IVRY-SUR-SEINE+94200+IVRY-SUR-SEINE', 'info@yourcompany.example.com', NULL, '01 43 44 02 02', 'https://accessolutions.fr', TRUE, TRUE),
    ('ACE ORGA LAB (ACE ORGA)', '501474688', '29 RUE D''ARTOIS 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACE+ORGA+LAB+%28ACE+ORGA%29+29+RUE+D%27ARTOIS+75008+PARIS+75008+PARIS', NULL, 'https://www.acefrance.com/nos-offres-demploi/', '03 80 59 60 00', 'https://www.acefrance.com', TRUE, TRUE),
    ('ACECOR - COTEP (COTEP)', '305147498', 'ZAC LAFAYETTE 7 RUE CHRISTIAAN HUYGENS 25000 BESANCON', '25000', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACECOR+-+COTEP+%28COTEP%29+ZAC+LAFAYETTE+7+RUE+CHRISTIAAN+HUYGENS+25000+BESANCON+25000+BESANCON', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACEO TECH', '949003735', '19 RUE DE METZ 31000 TOULOUSE', '31000', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACEO+TECH+19+RUE+DE+METZ+31000+TOULOUSE+31000+TOULOUSE', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACG CYBERSECURITY', '850247065', 'CABINET PCH 3 RUE SOUFFLOT 75005 PARIS', '75005', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACG+CYBERSECURITY+CABINET+PCH+3+RUE+SOUFFLOT+75005+PARIS+75005+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACHATPUBLIC.COM (FORSUP)', '447854621', '20 RUE DES AQUEDUCS 94250 GENTILLY', '94250', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ACHATPUBLIC.COM+%28FORSUP%29+20+RUE+DES+AQUEDUCS+94250+GENTILLY+94250+GENTILLY', NULL, NULL, NULL, 'https://www.achatpublic.com', TRUE, TRUE),
    ('ACI WORLDWIDE FRANCE', '481858132', '69-71 69 RUE DE MIROMESNIL 75008 PARIS', '75008', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=ACI+WORLDWIDE+FRANCE+69-71+69+RUE+DE+MIROMESNIL+75008+PARIS+75008+PARIS', NULL, 'https://www.aciworldwide.com/about-aci/careers', NULL, 'https://www.aciworldwide.com', TRUE, TRUE),
    ('ACKNOWLEDGE', '815031471', '37 AVENUE DU GENERAL LECLERC 78120 RAMBOUILLET', '78120', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACKNOWLEDGE+37+AVENUE+DU+GENERAL+LECLERC+78120+RAMBOUILLET+78120+RAMBOUILLET', 'contact@acknowledge.fr', 'https://www.acknowledge.fr/recrutement/', '01 88 33 90 09', 'https://www.acknowledge.fr', TRUE, TRUE),
    ('ACL INFORMATIQUE', '325474021', 'MARINA BURO 1752 RTE NATIONALE 7 06270 VILLENEUVE-LOUBET', '06270', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ACL+INFORMATIQUE+MARINA+BURO+1752+RTE+NATIONALE+7+06270+VILLENEUVE-LOUBET+06270+VILLENEUVE-LOUBET', NULL, NULL, '02 40 39 68 68', 'https://www.aclinformatique.fr', TRUE, TRUE),
    ('ACMI', '334627502', '185 RUE DE BERCY 75012 PARIS', '75012', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACMI+185+RUE+DE+BERCY+75012+PARIS+75012+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACPQUALIFE (ACP)', '442642625', '805 AV J R G GAUTIER DE LA LAUZIERE 13080 AIX-EN-PROVENCE', '13080', '62.03Z', 'https://www.google.com/maps/search/?api=1&query=ACPQUALIFE+%28ACP%29+805+AV+J+R+G+GAUTIER+DE+LA+LAUZIERE+13080+AIX-EN-PROVENCE+13080+AIX-EN-PROVENCE', 'contact@acpqualife.com', 'https://www.acpqualife.com/recrutement', '04 42 91 42 99', 'https://www.acpqualife.com', TRUE, TRUE),
    ('ACQUIA', '539999821', 'CHEZ SOFRADOM 34 BOULEVARD DES ITALIENS 75009 PARIS', '75009', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=ACQUIA+CHEZ+SOFRADOM+34+BOULEVARD+DES+ITALIENS+75009+PARIS+75009+PARIS', NULL, 'https://www.acquia.com/partners/become-an-acquia-partner', NULL, 'https://www.acquia.com', TRUE, TRUE),
    ('ACRONIS', '490390887', '105 RUE ANATOLE FRANCE 92300 LEVALLOIS-PERRET', '92300', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=ACRONIS+105+RUE+ANATOLE+FRANCE+92300+LEVALLOIS-PERRET+92300+LEVALLOIS-PERRET', NULL, 'https://www.acronis.com/en/careers/', NULL, 'https://www.acronis.com', TRUE, TRUE),
    ('ACS2I', '377514682', '169 AVENUE JEAN JAURES 75019 PARIS', '75019', '62.03Z', 'https://www.google.com/maps/search/?api=1&query=ACS2I+169+AVENUE+JEAN+JAURES+75019+PARIS+75019+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACTENCY (ACTENCY)', '500309125', '32 RUE DU BASSIN D''AUSTERLITZ 67100 STRASBOURG', '67100', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTENCY+%28ACTENCY%29+32+RUE+DU+BASSIN+D%27AUSTERLITZ+67100+STRASBOURG+67100+STRASBOURG', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACTIIS IT', '423812874', '1 RUE JACQUES MONOD 69500 BRON', '69500', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIIS+IT+1+RUE+JACQUES+MONOD+69500+BRON+69500+BRON', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACTIMAGE CONSULTING SAS', '479557894', 'CASE 1 15 RUE DU LOUVRE 75001 PARIS', '75001', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIMAGE+CONSULTING+SAS+CASE+1+15+RUE+DU+LOUVRE+75001+PARIS+75001+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACTINUANCE CONSULTING (ACTINUANCE CONSULTING)', '792218364', '147 RUE DE RENNES 75006 PARIS', '75006', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTINUANCE+CONSULTING+%28ACTINUANCE+CONSULTING%29+147+RUE+DE+RENNES+75006+PARIS+75006+PARIS', 'contact@actinuance.com', 'https://www.actinuance.com/nous-rejoindre', '01 79 22 18 36', 'https://www.actinuance.com', TRUE, TRUE),
    ('ACTIRONE', '540005840', '194 RUE DE TOLBIAC 75013 PARIS', '75013', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIRONE+194+RUE+DE+TOLBIAC+75013+PARIS+75013+PARIS', NULL, 'http://www.actirone.fr/index.php/fr/rejoignez-nous', NULL, 'http://www.actirone.fr', TRUE, TRUE),
    ('ACTITO FRANCE', '808541023', '11 RUE DU FAUBOURG POISSONNIERE 75009 PARIS', '75009', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=ACTITO+FRANCE+11+RUE+DU+FAUBOURG+POISSONNIERE+75009+PARIS+75009+PARIS', NULL, NULL, '45 25 50 05 55', 'https://actito.com', TRUE, TRUE),
    ('ACTIVE CIRCLE', '443978408', '26 RUE DU FAUBOURG POISSONNIERE 75010 PARIS', '75010', '58.29A', 'https://www.google.com/maps/search/?api=1&query=ACTIVE+CIRCLE+26+RUE+DU+FAUBOURG+POISSONNIERE+75010+PARIS+75010+PARIS', NULL, NULL, NULL, 'https://www.active-circle.com', TRUE, TRUE),
    ('ACTIVE DEVELOPPEMENT (ACTIVE D)', '450893292', '70 RUE MAURICE FLANDIN 69003 LYON', '69003', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=ACTIVE+DEVELOPPEMENT+%28ACTIVE+D%29+70+RUE+MAURICE+FLANDIN+69003+LYON+69003+LYON', 'contact@actived.fr', 'https://actived.fr/carriere/', '04 72 36 92 06', 'https://actived.fr', TRUE, TRUE),
    ('ACTIVEO', '391244050', 'ISSY 2 41 RUE CAMILLE DESMOULINS 92130 ISSY-LES-MOULINEAUX', '92130', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIVEO+ISSY+2+41+RUE+CAMILLE+DESMOULINS+92130+ISSY-LES-MOULINEAUX+92130+ISSY-LES-MOULINEAUX', NULL, 'https://www.activeo.com/espace-ressources-humaines/', '01 55 00 56 00', 'https://www.activeo.com', TRUE, TRUE),
    ('ACTIVEVIAM', '824978852', '46 RUE DE L''ARBRE SEC 75001 PARIS', '75001', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIVEVIAM+46+RUE+DE+L%27ARBRE+SEC+75001+PARIS+75001+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ACTIVUS GROUP', '815357769', '1 CHEMIN DU PIGEONNIER DE LA CEPIERE 31100 TOULOUSE', '31100', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACTIVUS+GROUP+1+CHEMIN+DU+PIGEONNIER+DE+LA+CEPIERE+31100+TOULOUSE+31100+TOULOUSE', 'contact@activus-group.fr', 'https://www.activus-software.fr/offres-demploi/', '04 72 53 66 66', 'https://www.activus-software.fr', TRUE, TRUE),
    ('ACXIAS', '500712807', '[NON-DIFFUSIBLE]', '[NON-DIFFUSIBLE]', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ACXIAS+%5BNON-DIFFUSIBLE%5D+%5BNON-DIFFUSIBLE%5D+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('AD SCIENTIAM', '795083336', '38 RUE DUNOIS 75013 PARIS', '75013', '62.01Z', 'https://www.google.com/maps/search/?api=1&query=AD+SCIENTIAM+38+RUE+DUNOIS+75013+PARIS+75013+PARIS', 'contact@adscientiam.com', NULL, NULL, 'https://www.adscientiam.com', TRUE, TRUE),
    ('AD ULTIMA FRANCE', '490339488', '64-66 64 RUE DES ARCHIVES 75003 PARIS', '75003', '62.02A', 'https://www.google.com/maps/search/?api=1&query=AD+ULTIMA+FRANCE+64-66+64+RUE+DES+ARCHIVES+75003+PARIS+75003+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('AD4SCREEN', '525153904', '8 RUE DE CHOISEUL 75002 PARIS', '75002', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=AD4SCREEN+8+RUE+DE+CHOISEUL+75002+PARIS+75002+PARIS', 'contact@ad4screen.com', 'https://ad4screen.com/nous-rejoindre/', '01 44 50 08 34', 'https://ad4screen.com', TRUE, TRUE),
    ('ADACORE', '403325657', '46 RUE D''AMSTERDAM 75009 PARIS', '75009', '58.29B', 'https://www.google.com/maps/search/?api=1&query=ADACORE+46+RUE+D%27AMSTERDAM+75009+PARIS+75009+PARIS', 'info@adacore.com', 'https://www.adacore.com/careers', NULL, 'https://www.adacore.com', TRUE, TRUE),
    ('ADACTIM FRANCE (ADACTIM FRANCE)', '879548436', '68 AVENUE DES CHAMPS ELYSEES 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADACTIM+FRANCE+%28ADACTIM+FRANCE%29+68+AVENUE+DES+CHAMPS+ELYSEES+75008+PARIS+75008+PARIS', NULL, NULL, NULL, 'https://adactim.com', TRUE, TRUE),
    ('ADALY', '987643665', '7 B RUE FABRE D''EGLANTINE 75012 PARIS', '75012', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADALY+7+B+RUE+FABRE+D%27EGLANTINE+75012+PARIS+75012+PARIS', NULL, NULL, '06 26 87 04 29', 'https://www.findglocal.com', TRUE, TRUE),
    ('ADAMING CONSEIL (GROUPE ADAMING)', '522192699', 'TOUR ARIANE 5 PLACE DE LA PYRAMIDE 92800 PUTEAUX', '92800', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADAMING+CONSEIL+%28GROUPE+ADAMING%29+TOUR+ARIANE+5+PLACE+DE+LA+PYRAMIDE+92800+PUTEAUX+92800+PUTEAUX', NULL, NULL, NULL, 'https://ada-ming.com', TRUE, TRUE),
    ('ADAPT INFORMATIQUE', '438197493', '58 RUE DE PRONY 75017 PARIS', '75017', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ADAPT+INFORMATIQUE+58+RUE+DE+PRONY+75017+PARIS+75017+PARIS', NULL, NULL, '04 99 74 29 42', 'http://www.adapt-informatique.net', TRUE, TRUE),
    ('ADAPT1SOLUTION', '841912330', '178 BOULEVARD HAUSSMANN 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADAPT1SOLUTION+178+BOULEVARD+HAUSSMANN+75008+PARIS+75008+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ADAY (TAGADAY)', '331980235', '104 BOULEVARD DU MONTPARNASSE 75014 PARIS', '75014', '63.11Z', 'https://www.google.com/maps/search/?api=1&query=ADAY+%28TAGADAY%29+104+BOULEVARD+DU+MONTPARNASSE+75014+PARIS+75014+PARIS', 'contact@aday.fr', 'https://carrieres.aday.fr/', '01 55 43 21 21', 'https://www.aday.fr', TRUE, TRUE),
    ('ADD UP (ADD UP)', '382632750', '92 AVENUE DES CHAMPS ELYSEES 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADD+UP+%28ADD+UP%29+92+AVENUE+DES+CHAMPS+ELYSEES+75008+PARIS+75008+PARIS', NULL, 'https://www.add-up.fr/nous-rejoindre/', '01 49 52 85 85', 'https://www.add-up.fr', TRUE, TRUE),
    ('ADDINN GROUP (ADDINN TECHNOLOGIES - ADDINN CONSULTING - ADDINN PORTAGE)', '814746707', '10 RUE DE PENTHIEVRE 75008 PARIS', '75008', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADDINN+GROUP+%28ADDINN+TECHNOLOGIES+-+ADDINN+CONSULTING+-+ADDINN+PORTAGE%29+10+RUE+DE+PENTHIEVRE+75008+PARIS+75008+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ADDINSOFT', '429102767', '40 RUE DAMREMONT 75018 PARIS', '75018', '62.02A', 'https://www.google.com/maps/search/?api=1&query=ADDINSOFT+40+RUE+DAMREMONT+75018+PARIS+75018+PARIS', NULL, NULL, NULL, NULL, TRUE, TRUE),
    ('ADDWORKING (ADDWORKING ET READY TO WORK)', '810840900', '4 RUE DES FRANCS TIREURS 74000 ANNECY', '74000', '58.29C', 'https://www.google.com/maps/search/?api=1&query=ADDWORKING+%28ADDWORKING+ET+READY+TO+WORK%29+4+RUE+DES+FRANCS+TIREURS+74000+ANNECY+74000+ANNECY', 'contact@webflow.com', NULL, NULL, 'https://www.addworking.com', TRUE, TRUE),
    ('ADEC', '813254711', 'LES COROLLYS - ZAC ODE ACTE 1 785 AVENUE ALFRED SAUVY 34470 PEROLS', '34470', '58.29A', 'https://www.google.com/maps/search/?api=1&query=ADEC+LES+COROLLYS+-+ZAC+ODE+ACTE+1+785+AVENUE+ALFRED+SAUVY+34470+PEROLS+34470+PEROLS', NULL, NULL, NULL, NULL, TRUE, TRUE);


-- là pour déduire le departement de chaque entreprise a partir de son code postal
USE trouve1stage;

INSERT IGNORE INTO situe_entreprise (id_entreprise, code_departement)
SELECT e.id, d.code
FROM entreprise e
JOIN departement d ON d.code = CASE
    WHEN e.code_postal REGEXP '^(97|98)[0-9]{3}$' THEN LEFT(e.code_postal, 3)
    WHEN e.code_postal REGEXP '^20[0-9]{3}$'      THEN IF(CAST(e.code_postal AS UNSIGNED) < 20200, '2A', '2B')
    ELSE LEFT(e.code_postal, 2)
END;

-- Verification : entreprises sans departement (ex. code postal [NON-DIFFUSIBLE])
SELECT COUNT(*) AS sans_departement
FROM entreprise e
WHERE NOT EXISTS (SELECT 1 FROM situe_entreprise s WHERE s.id_entreprise = e.id);
