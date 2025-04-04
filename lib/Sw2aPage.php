<?php  class Sw2aPage extends Base{
	
 public $pname = "home";
 
	private $variable = array ();
	public $jsFiles = array ();
	public $cssFiles = array ();
	
	function __construct() {
		parent::__construct ();
	}
	
	function render($registry) {
		parent::render ( $registry );
	}
	
	public function displayPage() {
		include_once (APP_PATH . "web/view/" . SKIN_NAME . "/" . ucfirst ( $this->pname ) . ".phtml");
	}
}

?>