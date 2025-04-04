<?php

class RepPatient extends RepBase implements RepModel{


	public $rname = 'patient';


	function getField(){
		return array(
			'PatientID',
			'AngajatID',
			'PatientDicomID',
			'FName',
			'LName',
			'Medic',
			'Age',
			'Abonament',
			'AbonamentName',
			'PatientPath'
		);
	}


}