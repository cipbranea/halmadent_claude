<?php

//	The applications root path, so we can easily get this path from files located in other folders
	define( "APP_PATH", str_replace('\\', '/', dirname( __FILE__ )) ."/" );

	$isLocalhost = strpos($_SERVER['SERVER_NAME'], "localhost");
	if($isLocalhost>=0){
		define( 'IsLocal', TRUE);
		include 'config_local.php';
	}else{
		define( 'IsLocal', FALSE);
		include 'config_server.php';
	}

	
	if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) {	
	    //$secure_connection = true;
	    define('HTTP','https://');
	}
	else{
	    define('HTTP','http://');
	}
//echo HTTP;
	define( 'WEB_PATH', HTTP . $_SERVER['SERVER_NAME'].'/' . (strlen(WEB_NAME)>0 ? WEB_NAME.'/' : ''));
//echo WEB_PATH;
	define( 'WEB_ROOT', WEB_PATH. 'web/' );
	define( 'APP_NAME', 'ON-SERVICE' );
	//define( 'APP_VERSION', '3.3.10' );
	define( 'APP_VERSION', time() );
	define( 'CURRENT_VERSION', '8' );
	define( 'MAINTENANCE', '0' );
	define( 'APP_DEV', 'NEO SENSE SRL' );
	define( 'APP_EMAIL', 'cipbranea@yahoo.com' );
	define( 'UPDATE_URL', 'http://onservice.ro/updates' );
	//define( 'UPDATE_URL', 'http://localhost/servicii/updates' );
	define( 'UPDATE_DIR_TEMP', APP_PATH . 'temp' );
	define( 'UPDATE_DIR_INSTALL', APP_PATH );
	define( 'DEBUG_DB_CONNECTIONS', FALSE);
	define( 'CACHE_ENABLE', FALSE);
	define( 'CLASS_DEBUG', FALSE );
	define( 'ENC_PASS', 'eqeqeqe'); // pentru functia de criptare
	define( 'NO_REPLAY', 'noreply@ceva.com');
	define( 'WEBSITE', 'site.com');
	$maintenance = FALSE;
	define( 'MULTILANG', TRUE );
	define( 'DEFAULT_LANG', 'ro' );
	define( 'AUTOCREATE_OBJECTS', true);

	define( 'CURENCY', 'EUR_USD');
	define( 'CACHE_CURS_INTERVAL', 360); 	//	minutes

//	We will use this to ensure scripts are not called from outside of the framework
	define( 'APP', TRUE );
	define( 'SQL_DEBUG', FALSE);
	define( 'SEO_EXT', '' );			//	.html
	define( 'SEO_SEPARATOR', '-' );
	define( 'TEMPLATE_PATH', 'web/view/' );
	define( 'UPLOAD_PATH', 'uploads' );
	define( 'PICASA_MAX_WIDTH', 1280); //1280
	define( 'SALT_KEY', 'De_Tr3ci_C0drii_D3_@r@m@');
	define( 'SESS_TIMEOUT', '28800'); //8*60*60 - 8 ore
	
//  Logare Google Analytics
	define('GA_USER','cipbranea@gmail.com');
	define('GA_PASS','dariusmihai');
	define('GA_PROFILE_ID','60393761');	
	
// set Timezone
	date_default_timezone_set('Europe/Bucharest');

	define( 'MODEL_SQL_LOG', true ); //false
	define( 'SKIN_NAME', 'default' );		//	default

	/**
	 * overwrite this in config-local.php
	 */
	if(!defined('MODEL_USE_SRC')){
		define('MODEL_USE_SRC', false );	//	true - for real debug
	}
	define ("DISABLE_MySQL_STRICT_MODE", true);
	define ("DISABLE_MYSQL_ERROR_THROW", true); //disable echoing mysql errors

	//	 permission are
	define ('PERM_CLIENT', 'Clienti');
	define ('PERM_CONTRACT', 'Contract');
	define ('PERM_LUCRARE', 'Lucrare');
	define ('PERM_DET_LUCRARE', 'Detalii_lucrare');
	define ('PERM_COMANDA', 'Comanda');
	define ('PERM_SERVICE', 'Service');	
	define ('PERM_PROGRAMARI', 'Programari');
	define ('PERM_ACHIT', 'Achit');
	define ('PERM_SETTINGS', 'Settings');
	define ('PERM_REPORT', 'Report');
	define ('PERM_STATS', 'Stats');
	define ('PERM_FINANCE', 'Finance');
	define ('PERM_FISASERVICE', 'Fisa_service');
	define ('PERM_SOLICITARE', 'Solicitari');
	define ('PERM_VANZARI', 'Vanzari');
	define ('PERM_CRM', 'CRM');
	
	//integrare gestiune/contabilitate externa
	define ('GEST_EXT', 'Saga');
	define ('OPENAPI_KEY', '84nVJk1ssqK5Cmeaj-6fysS1RiVxb-xa55VxtgT1tKxVMVQoNQ');
	define ('OPENAPI_PROD', '1');