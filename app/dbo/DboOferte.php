<?php

class DboOferte extends RecordOferte{

	/**
	 * Salveaza oferta cu versionare automata.
	 * La UPDATE: snapshoteaza versiunea curenta in oferte_versiuni + oferte_versiuni_det,
	 * apoi aplica modificarile si incrementeaza versiunea.
	 */
	public function saveWithVersion( $data, $angajatId, $notaModificare = '' ){

		if( !empty($data['ofertaid']) ){
			$ofertaid = intval($data['ofertaid']);

			// 1. Snapshot header curent
			DboOferte::strictFields(true);
			$existing = DboOferte::finder()->findAllBySql(
				"SELECT * FROM oferte WHERE ofertaid = " . $ofertaid
			);
			if( count($existing) > 0 ){
				$o = $existing[0];
				$versiuneId = $this->_snapshotHeader($o, $angajatId, $notaModificare);

				// 2. Snapshot linii curente
				if( $versiuneId ){
					$this->_snapshotLinii($ofertaid, $o->versiune, $versiuneId);
				}

				// 3. Update oferta cu versiune incrementata
				$data['versiune'] = intval($o->versiune) + 1;
			}

			foreach( $data as $field => $value ){
				if( property_exists($this, $field) ) $this->$field = $value;
			}
			return $this->save();

		} else {
			// INSERT nou
			$data['versiune'] = 1;
			foreach( $data as $field => $value ){
				if( property_exists($this, $field) ) $this->$field = $value;
			}
			return $this->save();
		}
	}


	private function _snapshotHeader( $o, $angajatId, $notaModificare ){
		$sql = "INSERT INTO oferte_versiuni
		        (ofertaid, versiune, angajatid, clientid, adresaid, data_oferta, valabil,
		         solicitare, valoare, status, reducere_procent, observatii_interne,
		         modificat_de, data_modificare, nota_modificare)
		        VALUES (
		        	" . intval($o->ofertaid) . ",
		        	" . intval($o->versiune) . ",
		        	" . intval($o->angajatid) . ",
		        	" . intval($o->clientid) . ",
		        	" . intval($o->adresaid) . ",
		        	'" . $o->data . "',
		        	'" . $o->valabil . "',
		        	'" . addslashes($o->solicitare) . "',
		        	" . floatval($o->valoare) . ",
		        	" . intval($o->status) . ",
		        	" . floatval($o->reducere_procent) . ",
		        	'" . addslashes($o->observatii_interne) . "',
		        	" . intval($angajatId) . ",
		        	NOW(),
		        	'" . addslashes($notaModificare) . "'
		        )";
		DboOferte_versiuni::strictFields(true);
		DboOferte_versiuni::finder()->findAllBySql($sql);
		return DboOferte_versiuni::finder()->getPkVal();
	}


	private function _snapshotLinii( $ofertaid, $versiune, $versiuneId ){
		DboOferte_det::strictFields(true);
		$linii = DboOferte_det::finder()->findAllBySql(
			"SELECT * FROM oferte_det WHERE ofertaid = " . intval($ofertaid) . " AND isActive = 1"
		);
		foreach( $linii as $l ){
			$sql = "INSERT INTO oferte_versiuni_det
			        (versiune_id, ofertaid, versiune, of_det_id, of_articolid, of_denumire,
			         of_serie, of_cant, of_pret, of_pretEuro, of_garantie,
			         of_reducere_procent, of_observatii, of_observatii_client)
			        VALUES (
			        	" . intval($versiuneId) . ",
			        	" . intval($ofertaid) . ",
			        	" . intval($versiune) . ",
			        	" . intval($l->of_det_id) . ",
			        	" . intval($l->of_articolid) . ",
			        	'" . addslashes($l->of_denumire) . "',
			        	'" . addslashes($l->of_serie) . "',
			        	" . floatval($l->of_cant) . ",
			        	" . floatval($l->of_pret) . ",
			        	" . floatval($l->of_pretEuro) . ",
			        	" . intval($l->of_garantie) . ",
			        	" . floatval($l->of_reducere_procent) . ",
			        	'" . addslashes($l->of_observatii) . "',
			        	'" . addslashes($l->of_observatii_client) . "'
			        )";
			DboOferte_versiuni_det::strictFields(true);
			DboOferte_versiuni_det::finder()->findAllBySql($sql);
		}
	}


	/**
	 * Converteste oferta acceptata in comanda.
	 * Creeaza comenzi + comenzi_det, seteaza status=4 si leaga ofertaid.
	 */
	public function convertToComanda( $ofertaid, $angajatId ){

		$ofertaid = intval($ofertaid);

		DboOferte::strictFields(true);
		$oferta = DboOferte::finder()->findAllBySql(
			"SELECT * FROM oferte WHERE ofertaid = " . $ofertaid . " AND isActive = 1"
		);
		if( count($oferta) == 0 ) return false;
		$o = $oferta[0];

		// INSERT in comenzi
		$sql = "INSERT INTO comenzi (angajatid, clientid, adresaid, livrare_adresaid, tip, urgent,
		         tehn_v_id, data, valabil, solicitare, valoare, status, ofertaid, isActive)
		        VALUES (
		        	" . intval($angajatId ?: $o->angajatid) . ",
		        	" . intval($o->clientid) . ",
		        	" . intval($o->adresaid) . ",
		        	" . intval($o->livrare_adresaid) . ",
		        	'" . addslashes($o->tip) . "',
		        	" . intval($o->urgent) . ",
		        	" . intval($o->tehn_v_id) . ",
		        	NOW(),
		        	'" . $o->valabil . "',
		        	'" . addslashes($o->solicitare) . "',
		        	" . floatval($o->valoare) . ",
		        	0,
		        	" . $ofertaid . ",
		        	1
		        )";
		DboComenzi::strictFields(true);
		DboComenzi::finder()->findAllBySql($sql);
		$comandaid = DboComenzi::finder()->getPkVal();

		// Copiere linii oferta -> comenzi_det
		DboOferte_det::strictFields(true);
		$linii = DboOferte_det::finder()->findAllBySql(
			"SELECT * FROM oferte_det WHERE ofertaid = " . $ofertaid . " AND isActive = 1"
		);
		foreach( $linii as $l ){
			$sql = "INSERT INTO comenzi_det
			        (comandaid, articolid, ext_articolid, parent, denumire, serie,
			         cant, pret, pretEuro, garantie, comanda, observatii, isActive)
			        VALUES (
			        	" . intval($comandaid) . ",
			        	" . intval($l->of_articolid) . ",
			        	" . intval($l->of_ext_articolid) . ",
			        	" . intval($l->of_parent) . ",
			        	'" . addslashes($l->of_denumire) . "',
			        	'" . addslashes($l->of_serie) . "',
			        	" . floatval($l->of_cant) . ",
			        	" . floatval($l->of_pret) . ",
			        	" . floatval($l->of_pretEuro) . ",
			        	" . intval($l->of_garantie) . ",
			        	" . intval($l->of_comanda) . ",
			        	'" . addslashes($l->of_observatii) . "',
			        	1
			        )";
			DboComenzi::strictFields(true);
			DboComenzi::finder()->findAllBySql($sql);
		}

		// Marcheaza oferta ca Convertita (status=4) si leaga comandaid
		DboOferte::strictFields(true);
		DboOferte::finder()->findAllBySql(
			"UPDATE oferte SET status = 4, comandaid = " . intval($comandaid) . "
			 WHERE ofertaid = " . $ofertaid
		);

		return $comandaid;
	}
}
