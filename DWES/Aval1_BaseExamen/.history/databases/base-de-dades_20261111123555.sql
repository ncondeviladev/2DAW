CREATE TABLE leads (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefon VARCHAR(20) NULL,
    empresa VARCHAR(100) NULL,
    serveis JSON NOT NULL,
    pressupost DECIMAL(10,2) NOT NULL,
    missatge TEXT NULL,
    document VARCHAR(255) NULL,
    estat ENUM('nou','contactat','tancat') NOT NULL DEFAULT 'nou',
    data_creacio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE usuaris (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuari VARCHAR(50) NOT NULL,
    contrasenya VARCHAR(255) NOT NULL,
    rol ENUM('comercial','administrador') NOT NULL DEFAULT 'comercial',
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuari (usuari)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuaris (usuari, contrasenya, rol) VALUES
('ana',  '$2y$10$jtyC89SwKBSRwUpjO.3Ot.Rql4v6QY05kZR7SFrkVLUyWHLNVnZK6', 'comercial'),
('marc', '$2y$10$74Dle4/UJiucMgWk8l4bMuOEhYAzKPGxIrGcDAkOmqivk5ocTez6C', 'administrador');

INSERT INTO leads (nom, email, telefon, empresa, serveis, pressupost, missatge, estat) VALUES
('Aina Soler',    'aina@textils.exemple',  '600123456', 'Tèxtils S.L.',   '["Web","SEO"]',    4500.00,  'Volem renovar la web corporativa.', 'nou'),
('Marc Climent',  'marc@econova.exemple',  NULL,        'Econova',        '["App mòbil"]',    800.00,   NULL,                                'contactat'),
('Laura Sanchis', 'laura@innovacio.exemple', '611987654', 'Innovació Tech', '["Cloud","Web"]', 12000.00, 'Necessitem migrar a la núvol.',     'tancat');

-- U4_P2: Taula notes

CREATE TABLE notes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuari_id INT UNSIGNED NOT NULL,
    lead_id INT UNSIGNED NOT NULL,
    text VARCHAR(500) NOT NULL,
    data_creacio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (usuari_id) REFERENCES usuaris(id)
      ON UPDATE CASCADE
      ON DELETE CASCADE,
    FOREIGN KEY (lead_id) REFERENCES leads(id)
      ON UPDATE CASCADE
      ON DELETE CASCADE,
    INDEX idx_notes_lead (lead_id),
    INDEX idx_notes_usuari (usuari_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO notes(usuari_id, lead_id, text) VALUES
(1, 1, 'Definició de l''estil de la nova web.'),
(1, 1, 'Contacte inicial. Interés en nova web.'),
(2, 1, 'Comunicat a l''equip de programació'),
(2, 3, 'Tancat el projecte. Tècnic encarregat de manteniment: P1');


ALTER TABLE `usuaris` CHANGE `rol` `rol` ENUM('comercial','administrador', 'gestor') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'comercial';

-- Afegir camp email
ALTER TABLE `usuaris` ADD `email` VARCHAR(100) NOT NULL;

-- Afegir emails als usuaris creats
UPDATE `usuaris` SET `email` = 'ana@gmail.com' WHERE `usuaris`.`id` = 1;
UPDATE `usuaris` SET `email` = 'marc@gmail.com' WHERE `usuaris`.`id` = 2;

-- Fer camp email unique
ALTER TABLE `usuaris` ADD UNIQUE(`email`);