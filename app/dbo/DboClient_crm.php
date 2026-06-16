<?php
class DboClient_crm extends RecordClient_crm_profil {

    public function calculeazaScore( $profil, $echipamente ) {
        $score = 0;
        if( isset($profil['locatii_noi'])        && $profil['locatii_noi'] === 'Da' )        $score += 20;
        if( isset($profil['angajeaza_medici'])    && $profil['angajeaza_medici'] === 'Da' )   $score += 10;
        if( isset($profil['furnizor_unic'])       && $profil['furnizor_unic'] === 'Da' )      $score += 10;
        if( isset($profil['satisfactie_service']) && $profil['satisfactie_service'] === 'Nemultumit' ) $score += 15;

        $nemultumite = 0;
        foreach( $echipamente as $e ){
            if( isset($e['multumit']) && $e['multumit'] === 'Nu' ) $nemultumite++;
        }
        $score += min($nemultumite * 10, 30);

        return $score;
    }


    public function clasificare( $score ) {
        if( $score >= 60 ) return 'A';
        if( $score >= 35 ) return 'B';
        return 'C';
    }


    public function saveProfil( $clientid, $profilData, $medici, $echipamente, $angajatId ) {

        $clientid = intval($clientid);

        $score = $this->calculeazaScore($profilData, $echipamente);
        $profilData['score'] = $score;

        $sectiuniModificate = $this->_detectSectiuni($clientid, $profilData, $medici, $echipamente);

        RecordClient_crm_profil::strictFields(true);
        $existing = RecordClient_crm_profil::finder()->findAllBySql(
            "SELECT crm_id FROM client_crm_profil WHERE clientid = " . $clientid
        );

        if( count($existing) > 0 ){
            $crm_id = intval($existing[0]->crm_id);
            $set = array();
            $allowed = array(
                'forma_juridica','decident_nume','decident_rol','decident_telefon','decident_email',
                'stil_decizie','specializari','probleme_generale','probleme_echipament','firma_service',
                'contract_mentenanta','satisfactie_service','viziune','locatii_noi','nr_locatii',
                'angajeaza_medici','specialitati_cautate','branduri_importante','furnizor_unic',
                'cel_mai_bun_unit','cel_mai_slab_unit','ce_enerveaza','ce_foloseste_zilnic',
                'foto_link','lead_status','observatii_agent','score',
            );
            foreach( $allowed as $field ){
                if( array_key_exists($field, $profilData) ){
                    $val = addslashes($profilData[$field]);
                    $set[] = "`{$field}` = '{$val}'";
                }
            }
            $set[] = "`angajat_id` = " . intval($angajatId);
            $set[] = "`data_modificat` = NOW()";

            RecordClient_crm_profil::finder()->findAllBySql(
                "UPDATE client_crm_profil SET " . implode(', ', $set) .
                " WHERE crm_id = " . $crm_id
            );
        } else {
            $crm = new RecordClient_crm_profil();
            $crm->clientid    = $clientid;
            $crm->angajat_id  = $angajatId;
            $crm->data_creat  = date('Y-m-d H:i:s');
            $crm->score       = $score;
            foreach( $profilData as $field => $value ){
                if( property_exists($crm, $field) ) $crm->$field = $value;
            }
            $crm->save();
            $crm_id = $crm->crm_id;
        }

        $this->_saveMedici($clientid, $medici);
        $this->_saveEchipamente($clientid, $echipamente);

        if( !empty($sectiuniModificate) ){
            $vizita = new RecordClient_crm_vizite();
            $vizita->clientid            = $clientid;
            $vizita->angajat_id          = $angajatId;
            $vizita->data_vizita         = date('Y-m-d H:i:s');
            $vizita->sectiuni_modificate = implode(',', $sectiuniModificate);
            $vizita->score_vizita        = $score;
            $vizita->observatii          = isset($profilData['observatii_agent']) ? $profilData['observatii_agent'] : '';
            $vizita->save();
        }

        return $crm_id;
    }


    private function _detectSectiuni( $clientid, $profilData, $medici, $echipamente ) {
        $sectiuni = array();

        RecordClient_crm_profil::strictFields(true);
        $existing = RecordClient_crm_profil::finder()->findAllBySql(
            "SELECT * FROM client_crm_profil WHERE clientid = " . intval($clientid)
        );

        if( count($existing) == 0 ){
            return array('profil','medici','echipamente');
        }

        $old = $existing[0];

        $campuriProfil = array('forma_juridica','decident_nume','decident_rol','decident_telefon',
            'decident_email','stil_decizie','specializari','probleme_generale','probleme_echipament',
            'firma_service','contract_mentenanta','satisfactie_service','viziune','locatii_noi',
            'nr_locatii','angajeaza_medici','specialitati_cautate','branduri_importante',
            'furnizor_unic','cel_mai_bun_unit','cel_mai_slab_unit','ce_enerveaza',
            'ce_foloseste_zilnic','foto_link','lead_status','observatii_agent');

        foreach( $campuriProfil as $f ){
            if( isset($profilData[$f]) && trim($profilData[$f]) != trim($old->$f) ){
                $sectiuni[] = 'profil';
                break;
            }
        }

        if( $this->_mediciChanged($clientid, $medici) )          $sectiuni[] = 'medici';
        if( $this->_echipamenteChanged($clientid, $echipamente) ) $sectiuni[] = 'echipamente';

        return array_unique($sectiuni);
    }


    private function _mediciChanged( $clientid, $medici ) {
        if( empty($medici) || !is_array($medici) ) return false;

        foreach( $medici as $m ){
            if( !empty($m['_delete']) )                        return true;
            if( empty($m['medic_id']) || !intval($m['medic_id']) ) return true;
        }

        RecordClient_crm_medici::strictFields(true);
        $dbRows = RecordClient_crm_medici::finder()->findAllBySql(
            "SELECT medic_id, nome, specialitate, telefon, email, activ FROM client_crm_medici WHERE clientid = " . intval($clientid) . " ORDER BY medic_id ASC"
        );
        if( count($medici) != count($dbRows) ) return true;

        $dbMap = array();
        foreach( $dbRows as $r ) $dbMap[intval($r->medic_id)] = $r;

        foreach( $medici as $m ){
            $mid = intval($m['medic_id']);
            if( !isset($dbMap[$mid]) ) return true;
            $db  = $dbMap[$mid];
            foreach( array('nome','specialitate','telefon','email') as $f ){
                $newVal = isset($m[$f]) ? trim($m[$f]) : '';
                $oldVal = isset($db->$f)  ? trim($db->$f)  : '';
                if( $newVal != $oldVal ) return true;
            }
            if( intval(isset($m['activ']) ? $m['activ'] : 1) != intval($db->activ) ) return true;
        }
        return false;
    }


    private function _echipamenteChanged( $clientid, $echipamente ) {
        if( empty($echipamente) || !is_array($echipamente) ) return false;

        foreach( $echipamente as $e ){
            if( !empty($e['_delete']) )                                return true;
            if( empty($e['echipament_id']) || !intval($e['echipament_id']) ) return true;
        }

        RecordClient_crm_echipamente::strictFields(true);
        $dbRows = RecordClient_crm_echipamente::finder()->findAllBySql(
            "SELECT echipament_id, tip, brand, model, an, stare, multumit, furnizor, multumire_furnizor FROM client_crm_echipamente WHERE clientid = " . intval($clientid) . " AND isActive = 1 ORDER BY echipament_id ASC"
        );
        if( count($echipamente) != count($dbRows) ) return true;

        $dbMap = array();
        foreach( $dbRows as $r ) $dbMap[intval($r->echipament_id)] = $r;

        foreach( $echipamente as $e ){
            $eid = intval($e['echipament_id']);
            if( !isset($dbMap[$eid]) ) return true;
            $db  = $dbMap[$eid];
            foreach( array('tip','brand','model','an','stare','multumit','furnizor','multumire_furnizor') as $f ){
                $newVal = isset($e[$f]) ? trim($e[$f]) : '';
                $oldVal = isset($db->$f)  ? trim($db->$f)  : '';
                if( $newVal != $oldVal ) return true;
            }
        }
        return false;
    }


    private function _saveMedici( $clientid, $medici ) {
        if( empty($medici) || !is_array($medici) ) return;

        foreach( $medici as $m ){
            $medic_id = intval(isset($m['medic_id']) ? $m['medic_id'] : 0);

            if( isset($m['_delete']) && $m['_delete'] ){
                if( $medic_id ){
                    RecordClient_crm_medici::strictFields(true);
                    RecordClient_crm_medici::finder()->findAllBySql(
                        "DELETE FROM client_crm_medici WHERE medic_id = " . $medic_id . " AND clientid = " . intval($clientid)
                    );
                }
                continue;
            }

            $med = new RecordClient_crm_medici();
            if( $medic_id ) $med->medic_id = $medic_id;
            $med->clientid     = intval($clientid);
            $med->nume         = addslashes(isset($m['nume'])         ? $m['nume']         : '');
            $med->specialitate = addslashes(isset($m['specialitate']) ? $m['specialitate'] : '');
            $med->telefon      = addslashes(isset($m['telefon'])      ? $m['telefon']      : '');
            $med->email        = addslashes(isset($m['email'])        ? $m['email']        : '');
            $med->activ        = isset($m['activ']) ? intval($m['activ']) : 1;
            $med->save();
        }
    }


    private function _saveEchipamente( $clientid, $echipamente ) {
        if( empty($echipamente) || !is_array($echipamente) ) return;

        foreach( $echipamente as $e ){
            $echipament_id = intval(isset($e['echipament_id']) ? $e['echipament_id'] : 0);

            if( isset($e['_delete']) && $e['_delete'] ){
                if( $echipament_id ){
                    RecordClient_crm_echipamente::strictFields(true);
                    RecordClient_crm_echipamente::finder()->findAllBySql(
                        "UPDATE client_crm_echipamente SET isActive = 0 WHERE echipament_id = " . $echipament_id . " AND clientid = " . intval($clientid)
                    );
                }
                continue;
            }

            $ec = new RecordClient_crm_echipamente();
            if( $echipament_id ) $ec->echipament_id = $echipament_id;
            $ec->clientid           = intval($clientid);
            $ec->tip                = addslashes(isset($e['tip'])               ? $e['tip']               : '');
            $ec->brand              = addslashes(isset($e['brand'])             ? $e['brand']             : '');
            $ec->model              = addslashes(isset($e['model'])             ? $e['model']             : '');
            $ec->an                 = intval(isset($e['an'])                    ? $e['an']                : 0) ?: null;
            $ec->stare              = addslashes(isset($e['stare'])             ? $e['stare']             : '');
            $ec->multumit           = in_array(isset($e['multumit']) ? $e['multumit'] : '', array('Da','Nu')) ? $e['multumit'] : null;
            $ec->furnizor           = addslashes(isset($e['furnizor'])          ? $e['furnizor']          : '');
            $ec->multumire_furnizor = addslashes(isset($e['multumire_furnizor'])? $e['multumire_furnizor'] : '');
            $ec->isActive           = 1;
            $ec->save();
        }
    }
}
