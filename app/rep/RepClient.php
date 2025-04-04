<?php

class RepClient extends RepBase implements RepModel{


	public $rname = 'client';


	function getField(){
		return array(
			'ClientID',
			'AngajatID',
			'NumeClient',
		);
	}


}