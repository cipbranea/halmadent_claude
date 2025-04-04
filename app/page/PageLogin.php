<?php

/**
 * bage login. the autentification page
 */
class PageLogin extends PageBase implements PageModel{
    
    
    public $pname = 'login';
    //private $conn;
    
    
    
    public function getCss(){
        return array(
            'skin/' . SKIN_NAME . '/css/page/'.ucfirst($this->pname),
        );
    }
    
    
    public function getJs(){
        return array(
            'js/app',
            'js/forms',
            'js/sw2a',
            'js/page/'.ucfirst($this->pname)
        );
    }
    
    
    function render ( $registry ){
        parent::render($registry);
        $this->pageData();
        parent::displayPage();
    }
    
    
    /**
     * Data for this page !
     **/
    public function pageData(){
        parent::pageData();
        if($this->isUserLogged()){
            header("Location: " . openPage('dashboard'));
            exit();
        }
    }
    
    
    protected function processForm(){
        
        //session_destroy();
        //session_start();
        
        //session_regenerate_id(TRUE);
        
        
        $this->valid->filled_out(array('Username','Password'));
        if(!$this->valid->isValid()){
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Completati utilizatorul si parola.";
            $this->response['errFields'] = array_unique($this->valid->getErrFields());
            return json_encode($this->response);
        }
        
        // verifica expirarea formularului de login
        /*
         if(!$this->securityCheck()){
         return $this->_throwError("Eroare la procesarea formularului. <a href='javascript:location.reload(true)'>Reincearca</a>.");
         }
         */
        
        $pass_post = $this->getPost("Password",false);
        $salt = md5($pass_post);
        $pass = crypt($pass_post, '$2a$07$' . $salt . '$');
        $username = $this->getPost('Username',false);
        
        if ($this->getPost('company',false)) {
            $u = $this->login($this->getPost('Username',false), $pass, (int)$this->getPost('company',false));
            $this->response['callFn'] = array( 'Login.success', array(openPage('home'), 'user', $u));
        }
        else {
            
            //$a = DboAngajati::finder()->findAll("isActive = ? AND email = ? AND parola = ?", 1, $username, $pass);
            $query = sprintf("SELECT * FROM angajati WHERE isActive = 1 AND email = '%s' and parola = '%s' LIMIT 1 ", $username, $pass);
            $a = DboAngajati::finder()->findAllBysql($query);
            
            if(count(array($a)) > 0){
                $u = $this->login($username, $pass);
                //$this->response['callFn'] = array( 'Login.success', array(openPage('home'), 'user', $u));
                $this->response['callFn'] = array( 'Login.success', array(openPage('home'), 'user', $u));
            }
            else{
                $ipusr = $this->userIP();// . $username;
                $query = sprintf("INSERT INTO wflogins (ctime,vtime,action,username,userid,IP, fail) VALUES (floor(unix_timestamp() / 60), NOW(), '%s', '%s', 1, '%s', 1) ON DUPLICATE KEY UPDATE fail = fail + 1", $username, $username, $ipusr);
                $cs = DboWfLogins::finder()->findBySql($query);
                
                $qry = sprintf("SELECT fail FROM wflogins WHERE IP='%s' AND username='%s'", $ipusr, $username);
                $csf = DboWfLogins::finder()->findBySql($qry);
                if (count(array($csf)) > 0) {
                    if($csf){
                        $count = $csf->fail;
                        sleep($count);
                        header("refresh:0");
                    }
                }
                $this->response['err'] = true;
                $this->response['msg'] = "Autentificare esuata!";
            }
        }
        return json_encode($this->response);
    }
    
    
    public function loginByEmail($e){
        $u = DboAngajati::finder()->findByemail($e);
        $this->login($e, $u->parola);
    }
    
    
    private function login($e, $p){
        DboAngajati::strictFields(false);
        //$u = DboAngajati::finder()->findByemailAndparola($e, $p);
        $u = DboAngajati::finder()->findBySql("SELECT * FROM angajati WHERE email = '" . $e . "' AND parola = '" . $p . "' AND isActive = 1");
        
        //print_r($u);
        //echo count($u);
        if ((count($u)) == 0) {  
            $this->response['err'] = true;
            $this->response['msg'] = "Autentificare esuata!";
            return json_encode($this->response);
            exit();
        }

        
        $this->response['err'] = false;
        $this->response['msg'] = "Login reusit!";
        $_SESSION['UserID'] = $u->angajatid;
        
        $pr = new RepUser();
        $pr->UserID = $u->angajatid;
        $pr->Name = $u->nume;
        $pr->Type = $u->grad;
        $pr->Email = $u->email;
        $pr->Grad = $u->grad;
        $pr->Comision = $u->comision;
        $pr->Acces = $u->acces;
        $pr->IsAdmin = true;
        $pr->Permissions = array();
        
        //	permissions
        $all = DboPermission_user::finder()->findAllByUserID($u->angajatid);
        
        $perms = array();
        $a = array('C', 'R', 'U', 'D');
        if(!empty($all)){
            foreach ($all as $prms){
                foreach ($a as $l){
                    $perms[$prms->PermissionID][$l] = $prms->$l;
                }
            }
        }
        
        $pr->Permissions = $perms;
        $pr->save();
        $u = $this->getRep('user');
        
        
        $ab = DboSetari::finder()->findByset_name('company');
        
        if ((count(array($ab))) > 0) {
            $json = json_decode(stripslashes($ab->set_option), true);
        }
        
        $gb = new RepGlobal();
        //$gb->CursEuro = $euro;//curs("EUR");
        //$gb->CursUSD = $dolar;//curs("USD");
        $gb->DateFirma = $json;
        $gb->save();
        
        $sess = new DboSession();
        $sess->UserID = $_SESSION['UserID'];
        $sess->Session = session_id();
        $sess->DateCreated = date("Y-m-d H:i:s");
        $sess->IP = $this->userIP();
        $sess->save();
        //print_r($u);
        return $u;
        
    }
    
    
    protected function RecoverPass(){
        
        $this->valid->valid_email('recover_email');
        if(!$this->valid->isValid()){
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Email invalid. Va rugam corectati!";
            $this->response['errFields'] = array_unique($this->valid->getErrFields());
            return json_encode($this->response);
        }
        DboAngajati::strictFields(false);
        $u = DboAngajati::finder()->find("email = '?' AND isActive=1", $this->getPost("recover_email"));
        
        $new_pass = substr(md5(rand()), 0, 8);
        $salt = md5($new_pass);
        $pass = crypt($new_pass, '$2a$07$' . $salt . '$');
        
        $u->parola = $pass;
        $u->save();
        //echo $new_pass;
        
        if ($u) {
            $t = new Tools();
            
            $data = array(
                'from' => 'cipbranea@gmail.com',
                'subject' => 'resetare parola',
                'Nume' => $u->nume,
                'Parola' => $new_pass,
                'App' => APP_NAME,
                'Link' => openPage('login'),
            );
            
            $mail = $t->sendEmail($u->email, 'Resetare parola', '', $template='recover_pass', APP_NAME, '', $data);
            
            if ($mail) {
                $this->response['err'] = FALSE;
                $this->response['msg'] = "A fost trimis un email cu noua parola.";
                return json_encode($this->response);
            }
            else {
                $this->response['err'] = TRUE;
                $this->response['msg'] = "A aparut o eroare la trimiterea emailului.";
                return json_encode($this->response);
            }
        }
        else {
            $this->response['err'] = TRUE;
            $this->response['msg'] = "Email inexistent.";
            return json_encode($this->response);
        }
        
    }
    
    
    
    
    
    protected static function userIP(){
        $IP = 0;
        if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $IP = $_SERVER['HTTP_X_FORWARDED_FOR'];
            if(is_array($IP) && isset($IP[0])){ $IP = $IP[0]; } //It seems that some hosts may modify _SERVER vars into arrays.
        }
        if((! preg_match('/(\d+)\.(\d+)\.(\d+)\.(\d+)/', $IP)) && isset($_SERVER['HTTP_X_REAL_IP'])){
            $IP = $_SERVER['HTTP_X_REAL_IP'];
            if(is_array($IP) && isset($IP[0])){ $IP = $IP[0]; } //It seems that some hosts may modify _SERVER vars into arrays.
        }
        if((! preg_match('/(\d+)\.(\d+)\.(\d+)\.(\d+)/', $IP)) && isset($_SERVER['REMOTE_ADDR'])){
            $IP = $_SERVER['REMOTE_ADDR'];
            if(is_array($IP) && isset($IP[0])){ $IP = $IP[0]; } //It seems that some hosts may modify _SERVER vars into arrays.
        }
        
        //return sprintf("%u", ip2long($IP));//$IP;
        return $IP;
    }
    
    protected function getUserIP(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            //ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            //ip pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
    
}
