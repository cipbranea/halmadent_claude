<?php 

class RepGlobal extends RepBase implements RepModel{	
	
	public $rname = 'global';	
	
	function getField(){
		return array(
			'CursEuro',
			'CursUSD',
			'PrintParams',
			'DateFirma',
			'UploadFolder',
			'TempFolder',
			'TopAlerts',
		);
	}
	
	
}