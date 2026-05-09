-- sql/crm_profil_client.sql
-- CRM Profil Client - schema

CREATE TABLE IF NOT EXISTS `client_crm_profil` (
  `crm_id` int(11) NOT NULL AUTO_INCREMENT,
  `clientid` int(11) NOT NULL,
  `forma_juridica` varchar(20) DEFAULT NULL,
  `decident_nume` varchar(100) DEFAULT NULL,
  `decident_rol` varchar(50) DEFAULT NULL,
  `decident_telefon` varchar(30) DEFAULT NULL,
  `decident_email` varchar(150) DEFAULT NULL,
  `stil_decizie` varchar(50) DEFAULT NULL,
  `specializari` varchar(500) DEFAULT NULL,
  `probleme_generale` text,
  `probleme_echipament` text,
  `firma_service` varchar(200) DEFAULT NULL,
  `contract_mentenanta` enum('Da','Nu') DEFAULT NULL,
  `satisfactie_service` enum('Multumit','Neutru','Nemultumit') DEFAULT NULL,
  `viziune` text,
  `locatii_noi` varchar(50) DEFAULT NULL,
  `nr_locatii` tinyint(4) DEFAULT NULL,
  `angajeaza_medici` varchar(50) DEFAULT NULL,
  `specialitati_cautate` varchar(500) DEFAULT NULL,
  `branduri_importante` varchar(500) DEFAULT NULL,
  `furnizor_unic` enum('Da','Nu','Indiferent') DEFAULT NULL,
  `cel_mai_bun_unit` varchar(300) DEFAULT NULL,
  `cel_mai_slab_unit` varchar(300) DEFAULT NULL,
  `ce_enerveaza` text,
  `ce_foloseste_zilnic` text,
  `foto_link` text,
  `lead_status` varchar(50) DEFAULT NULL,
  `observatii_agent` text,
  `score` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `angajat_id` int(11) DEFAULT NULL,
  `data_creat` datetime NOT NULL,
  `data_modificat` datetime DEFAULT NULL,
  PRIMARY KEY (`crm_id`),
  UNIQUE KEY `uq_client_crm` (`clientid`),
  KEY `idx_crm_angajat` (`angajat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


CREATE TABLE IF NOT EXISTS `client_crm_medici` (
  `medic_id` int(11) NOT NULL AUTO_INCREMENT,
  `clientid` int(11) NOT NULL,
  `nume` varchar(100) NOT NULL,
  `specialitate` varchar(100) DEFAULT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `activ` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`medic_id`),
  KEY `idx_medici_client` (`clientid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


CREATE TABLE IF NOT EXISTS `client_crm_echipamente` (
  `echipament_id` int(11) NOT NULL AUTO_INCREMENT,
  `clientid` int(11) NOT NULL,
  `tip` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `an` smallint(6) DEFAULT NULL,
  `stare` varchar(30) DEFAULT NULL,
  `multumit` enum('Da','Nu') DEFAULT NULL,
  `furnizor` varchar(100) DEFAULT NULL,
  `multumire_furnizor` varchar(50) DEFAULT NULL,
  `isActive` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`echipament_id`),
  KEY `idx_echip_client` (`clientid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


CREATE TABLE IF NOT EXISTS `client_crm_vizite` (
  `vizita_id` int(11) NOT NULL AUTO_INCREMENT,
  `clientid` int(11) NOT NULL,
  `angajat_id` int(11) NOT NULL,
  `data_vizita` datetime NOT NULL,
  `sectiuni_modificate` varchar(200) DEFAULT NULL,
  `score_vizita` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `observatii` text,
  PRIMARY KEY (`vizita_id`),
  KEY `idx_vizite_client` (`clientid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
