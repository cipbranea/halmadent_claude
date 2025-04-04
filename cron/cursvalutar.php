<?php 

include_once '../config_local.php';

	$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	if (!$mysqli->connect_error){
		$data_curs = date("Y-m-d");
		$euro = $mysqli->real_escape_string(curs("EUR"));
		$dolar = $mysqli->real_escape_string(curs("USD"));
		
		$sql = sprintf("INSERT INTO curs (data_curs, euro, dolar) VALUES ('%s', '%s', '%s')", $data_curs, $euro, $dolar);				
		$result = $mysqli->query($sql) or die($mysqli->error);
		
		echo "Data: " . $data_curs . "\n";
		echo "Curs euro: " . $euro . "\n";
		echo "Curs dolar: " . $dolar . "\n";
	}

	function curs($tip) {
		$doc = new DOMDocument();
		$doc->load( 'http://www.bnr.ro/nbrfxrates.xml' );
		$valute = $doc->getElementsByTagName( "Cube" );
		
		foreach( $valute as $valuta )
		{
			$cursul = $valuta->getElementsByTagName( "Rate" );
			$lungime=$cursul->length;
			
			for($i=0;$i<$lungime;$i=$i+1) {
			$moneda=$cursul->item($i)->getAttribute('currency');		
	
				if ($moneda == $tip) {
					return (float)$cursul->item($i)->nodeValue;;
				}			
			}
		}
	}