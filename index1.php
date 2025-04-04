<?php
//echo SESS_TIMEOUT;

function my_session_start($timeout = 28800) {
    ini_set('session.gc_maxlifetime', $timeout);
    session_start();

    if (isset($_SESSION['timeout_idle']) && $_SESSION['timeout_idle'] < time()) {
        session_destroy();
        session_start();
        session_regenerate_id();
        $_SESSION = array();
    }

    $_SESSION['timeout_idle'] = time() + $timeout;
}
	
	//ini_set('session.gc_maxlifetime', 60); // 60*60*2 ore
	//ini_set('session.cookie_lifetime', 300);
	//session_save_path('/home/prodent/public_html/tmp');
	ini_set('session.cookie_lifetime', 86400);////315360000
	ini_set('session.gc_maxlifetime', 86400); // 3 hours, 10*60*60
	//ini_set('session.gc_probability', 1);
	//ini_set('session.gc_divisor', 100);
	ini_set('session.cookie_secure', true);
	ini_set('session.use_only_cookies', TRUE);


	ob_start();

//	first and foremost, start our sessions
	//session_start();
	my_session_start(36000);

//	add config file !
	require_once ('config.php'); 
	require_once ('functions.php');

	//maintenance(TRUE);
	
//	@TODO make a setting
	error_reporting(E_ALL);	//	|E_STRICT
	date_default_timezone_set("Europe/Bucharest");
	//ini_set('dispay_errors', 'on');

	$app = Registry::singleton();
	include_once( "routing.php" );
	
//	store those core objects
	$app->storeCoreObjects(
		array(
			'lang' => 'Lang',
			'tools' => 'Tools'
		)
	);
	
//	Languages -------------------------------------------------------------------	
	$flags=array();
	if (($handle = opendir(APP_PATH . 'locale'))==true) {
		while (false !== ($file = readdir($handle))) {
			if($file!='.' && $file!='..' && $file!='.svn' && !is_file($file) ){$flags[] = $file;}
		}closedir($handle);
	}
	define ('ALL_LANGUAGES', implode('_', $flags));
//	------------------------------------------------------------------- Languages

//	build segments	
	$_PX = explode("/", $_SERVER["REQUEST_URI"]);
	$segments = array();
    foreach($_PX as $item){
		if($item && $item!=WEB_NAME){
			$segments[] = $item;
			//print_r($segments);
		}
	}
	
	$app->storeSetting( $segments, 'segments');

//	set language	
	if(isset($segments[0]) && in_array( $segments[0], $flags)) $_SESSION['system_lang'] = $segments[0]; 
	else $_SESSION['system_lang'] = isset($_SESSION['system_lang']) ? $_SESSION['system_lang'] : DEFAULT_LANG;
	define ('SYSTEM_LANG', $_SESSION['system_lang']);

	$currentPage = getCurrentPage();
	
	if(!class_exists($currentPage)){
		createNewPage($currentPage, SYSTEM_LANG);
	}
	
//	this page: create page instance
	$app->storePage( $currentPage, $currentPage);
//	render this page

//	echo phpinfo();

	$app->getObject($currentPage)->render($app);
	ob_end_flush();
	exit();

?>