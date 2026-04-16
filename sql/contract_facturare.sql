-- --------------------------------------------------------
-- Tabele pentru modulul de facturare recurenta contracte
-- Data: 31.03.2026
-- --------------------------------------------------------

--
-- Structura de tabel pentru tabelul `contract_facturare`
--
CREATE TABLE IF NOT EXISTS `contract_facturare` (
  `contract_facturare_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `contractid` int(10) UNSIGNED NOT NULL,
  `clientid` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `nrcontract` varchar(45) DEFAULT NULL,
  `valoare_contract_eur` decimal(10,2) NOT NULL DEFAULT '0.00',
  `valoare_rata_eur` decimal(10,2) NOT NULL DEFAULT '0.00',
  `nr_rate_total` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `nr_rata_start` int(10) UNSIGNED NOT NULL DEFAULT '2',
  `nr_rate_emise` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `nr_rate_ramase` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `status_contract` enum('Activ','Inactiv','Anulat') NOT NULL DEFAULT 'Activ',
  `data_prima_factura` date DEFAULT NULL,
  `data_ultima_factura` date DEFAULT NULL,
  `cont_contabil` varchar(10) NOT NULL DEFAULT '708',
  `observatii` mediumtext,
  `isActive` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  PRIMARY KEY (`contract_facturare_id`),
  KEY `idx_contractid` (`contractid`),
  KEY `idx_clientid` (`clientid`),
  KEY `idx_status` (`status_contract`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structura de tabel pentru tabelul `facturi_recurente`
-- Log al facturilor generate din contracte de inchiriere
--
CREATE TABLE IF NOT EXISTS `facturi_recurente` (
  `factura_rec_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `contract_facturare_id` int(10) UNSIGNED NOT NULL,
  `contractid` int(10) UNSIGNED NOT NULL,
  `clientid` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `nr_rata` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `data_factura` date NOT NULL,
  `valoare_eur` decimal(10,2) NOT NULL DEFAULT '0.00',
  `curs_eur_ron` decimal(10,4) NOT NULL DEFAULT '0.0000',
  `valoare_ron` decimal(10,2) NOT NULL DEFAULT '0.00',
  `valoare_ron_ftva` decimal(10,2) NOT NULL DEFAULT '0.00',
  `valoare_tva` decimal(10,2) NOT NULL DEFAULT '0.00',
  `nrcontract` varchar(45) DEFAULT NULL,
  `denumire_factura` varchar(255) DEFAULT NULL,
  `cont_contabil` varchar(10) NOT NULL DEFAULT '708',
  `status_export` enum('pending','exportat','eroare') NOT NULL DEFAULT 'pending',
  `data_export` datetime DEFAULT NULL,
  `xml_filename` varchar(255) DEFAULT NULL,
  `observatii` mediumtext,
  `angajatid` int(10) UNSIGNED DEFAULT NULL,
  `isActive` tinyint(3) UNSIGNED NOT NULL DEFAULT '1',
  PRIMARY KEY (`factura_rec_id`),
  KEY `idx_contract_fact` (`contract_facturare_id`),
  KEY `idx_contractid` (`contractid`),
  KEY `idx_data_factura` (`data_factura`),
  KEY `idx_status_export` (`status_export`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
