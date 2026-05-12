<?php

class DboLeads extends RecordLeads{

	/**
	 * Salveaza un lead (INSERT sau UPDATE).
	 * La UPDATE, snapshoteaza versiunea curenta inainte de modificare.
	 */
	public function saveLead( $data, $angajatId ){

        $trackFields = array(
            'tip_client', 'nume', 'prenume', 'functie', 'telefon', 'telefon_prefix',
            'email', 'website', 'companie', 'cui', 'regcom', 'adresa', 'oras',
            'judet', 'tara', 'status_id', 'prioritate', 'sursa', 'angajat_id',
            'public', 'etichete', 'observatii'
        );

        if( !empty($data['leadid']) ){
            DboLeads::strictFields(true);
            $existing = DboLeads::finder()->findAllBySql(
                "SELECT * FROM leads WHERE leadid = " . intval($data['leadid'])
            );
            if( count($existing) == 0 ) return false;

            $current = $existing[0];

            $diff = array();
            foreach( $trackFields as $field ){
                $newVal = isset($data[$field]) ? (string)$data[$field] : '';
                $oldVal = isset($current->$field) ? (string)$current->$field : '';
                if( $newVal !== $oldVal ){
                    $diff[$field] = array('old' => $oldVal, 'new' => $newVal);
                }
            }

            if( empty($diff) ) return intval($data['leadid']);

            if( $current->status_id != $data['status_id'] ){
                $data['data_ultima_schimbare_status'] = date('Y-m-d H:i:s');
                $data['data_ultimul_contact'] = date('Y-m-d');
            }

        } else {
            $data['data_creat'] = date('Y-m-d H:i:s');
            $data['data_ultima_schimbare_status'] = date('Y-m-d H:i:s');
            if( empty($data['angajat_id']) ) $data['angajat_id'] = $angajatId;
        }

        foreach( $data as $field => $value ){
            if( property_exists($this, $field) ){
                $this->$field = $value;
            }
        }
        $this->save();

        if( !empty($diff) ){
            $h = new DboHistory();
            $h->saveItem($diff, 'leads', $data['leadid'], $angajatId);
        }

        return $this->leadid;
    }


	/**
	 * Conversie lead -> client.
	 * Creeaza inregistrare in tabela clienti si actualizeaza leadul.
	 */
	public function convertToClient( $leadid ){

		DboLeads::strictFields(true);
		$lead = DboLeads::finder()->findAllBySql(
			"SELECT * FROM leads WHERE leadid = " . intval($leadid) . " AND isActive = 1"
		);
		if( count($lead) == 0 ) return false;
		$l = $lead[0];

		// Insereaza in clienti
		$sql = "INSERT INTO clienti (nume, prenume, telefon, email, adresa1, localitate, judet, cif, isActive)
		        VALUES (
		        	'" . addslashes($l->nume) . "',
		        	'" . addslashes($l->prenume) . "',
		        	'" . addslashes($l->telefon) . "',
		        	'" . addslashes($l->email) . "',
		        	'" . addslashes($l->adresa) . "',
		        	'" . addslashes($l->oras) . "',
		        	'" . addslashes($l->judet) . "',
		        	'" . addslashes($l->cui) . "',
		        	1
		        )";
		DboLeads::strictFields(true);
		DboLeads::finder()->findAllBySql($sql);
		$clientid = DboLeads::finder()->getPkVal();

		// Actualizeaza lead cu clientid si status final pozitiv
		DboLeads::strictFields(true);
		$sqlUpdate = "UPDATE leads SET clientid = " . intval($clientid) . ",
		              data_ultima_schimbare_status = NOW()
		              WHERE leadid = " . intval($leadid);
		DboLeads::finder()->findAllBySql($sqlUpdate);

		return $clientid;
	}
}
