<?php 

class RepGest extends RepBase implements RepModel{	
	
	public $rname = 'gest';	
	
	function getField(){
		return array(
			'Depozite'			
		);
	}
	
	
}