<?php

/*
 * Set the script max execution time
 */
ini_set('max_execution_time', 120);

//define('UPDATE_DIR_TEMP', dirname(__FILE__).'/temp/');
//define('UPDATE_DIR_INSTALL', dirname(__FILE__).'/../');

class AutoUpdate {
	/*
	 * Enable logging
	 */
	private $_log = false;
	
	/* 
	 * Log file
	 */
	public $logFile = 'updatelog.txt';
	
	/*
	 * The last error
	 */
	private $_lastError = null;
	
	/*
	 * Current version
	 */
	public $currentVersion = 0;
	
	/*
	 * Name of the latest version
	 */
	public $latestVersionName = '';
	
	/*
	 * The latest version
	 */
	public $latestVersion = null;
	
	/*
	 * Url to the latest version of the update
	 */
	public $latestUpdate = null;
	
	/*
	 * MD5 checksum version of the update
	 */
	public $latestUpdateMD5 = null;
	
	/*
	 * Url to the update folder on the server
	 */
	public $updateUrl = UPDATE_URL;//'http://example.com/updates/';
	
	/*
	 * Version filename on the server
	 */
	public $updateIni = 'update.ini';
	
	/*
	 * Temporary download directory
	 */
	public $tempDir = UPDATE_DIR_TEMP;
	
	/*
	 * Remove temprary directory after installation
	 */
	public $removeTempDir = true;
	
	/*
	 * Install directory
	 */
	public $installDir = UPDATE_DIR_INSTALL;
	
	/*
	 * Create new folders with this privileges
	 */
	public $dirPermissions = 0755;
	
	/*
	 * Update script filename
	 */
	public $updateScriptName = '_upgrade.php';
	
	/*
	 * Create new instance
	 *
	 * @param bool $log Default: false
	 */
	public function __construct($log = false) {
		$this->_log = $log;
	}
	
	/* 
	 * Log a message if logging is enabled
	 *
	 * @param string $message The message
	 *
	 * @return void
	 */
	public function log($message) {
		if ($this->_log) {
			$this->_lastError = $message;
			
			$log = fopen($this->logFile, 'a');
			
			if ($log) {
				$message = date('<Y-m-d H:i:s>').$message."\n";
				fputs($log, $message);
				fclose($log);
			}
			else {
				die('Fisierul de erori nu se poate scrie!');
			}
		}
	}
	
	/*
	 * Get the latest error
	 *
	 * @return string Last error
	 */
	public function getLastError() {
		if (!is_null($this->_lastError))
			return $this->_lastError;
		else
			return false;
	}
	
	private function _removeDir($dir) {
		if (is_dir($dir)) {
			$objects = scandir($dir);
			foreach ($objects as $object) {
				if ($object != "." && $object != "..") {
					if (filetype($dir."/".$object) == "dir") 
						$this->_removeDir($dir."/".$object); 
					else 
						unlink($dir."/".$object);
				}
			}
			reset($objects);
			rmdir($dir);
		}
	}
	
	/*
	 * Check for a new version
	 *
	 * @return string The latest version
	 */
	public function checkUpdate() {
		//$this->log('Checking for a new update. . .');
		
		$updateFile = $this->updateUrl.'/update.txt';
		//echo $updateFile;
		$update = @file_get_contents($updateFile);
		//echo $update;
		if ($update === false) {
			$this->log('Nu pot verifica daca exista noi versiuni');
			return false;
		}
		else {
			$versions = parse_ini_string($update, true);
			if (is_array($versions)) {
				$keyOld = 0;
				$latest = 0;
				$update = '';
				$md5 = 0;
				
				foreach ($versions as $key => $version) {
					if ($key > $keyOld) {
						$keyOld = $key;
						$latest = $version['version'];
						$update = $version['url']; 
						$md5 = $version['md5'];
					}
				}
				//echo $keyOld;
				//$this->log('New version found `'.$latest.'`.');
				$this->latestVersion = $keyOld;
				$this->latestVersionName = $latest;
				$this->latestUpdate = $update;
				$this->latestUpdateMD5 = $md5;
				
				return $keyOld;
			}
			else {
				$this->log('Nu pot citi fisierul de update');
				return false;
			}
		}
	}
	
	/*
	 * Download the update
	 *
	 * @param string $updateUrl Url where to download from
	 * @param string $updateFile Path where to save the download
	 */
	public function downloadUpdate($updateUrl, $updateFile) {
		$this->log('Descarc update-ul ...');
		$update = @file_get_contents($updateUrl);
		
		if ($update === false) {
			$this->log('Nu pot descarca update-ul `'.$updateUrl.'`!');
			return false;
		}
		
		$handle = fopen($updateFile, 'w');
		
		if (!$handle) {
			$this->log('Nu pot salva fisierul `'.$updateFile.'`!');
			return false;
		}
		
		if (!fwrite($handle, $update)) {
			$this->log('Nu pot scrie fisierul `'.$updateFile.'`!');
			return false;
		}
		
		fclose($handle);
		
		return true;		
		
	}
	
	/*
	 * Install update
	 *
	 * @param string $updateFile Path to the update file
	 */
	public function install($updateFile) {
		$zip = zip_open($updateFile);
			
		while ($file = zip_read($zip)) {				
			$filename = zip_entry_name($file);
			$foldername = $this->installDir.dirname($filename);
			
			$this->log('Actualizez `'.$filename.'`!');
			
			if (!is_dir($foldername)) {
				if (!mkdir($foldername, $this->dirPermissions, true)) {
					$this->log('Nu pot crea directorul `'.$foldername.'`!');
				}
			}
			
			$contents = zip_entry_read($file, zip_entry_filesize($file));
			
			//Skip if entry is a directory
			if (substr($filename, -1, 1) == '/')
				continue;
				
				
			if ( file_exists($this->installDir.$filename) ) {
			
				//Write to file
				if (!is_writable($this->installDir.$filename)) {
					$this->log('Nu pot actualiza directorul `'.$this->installDir.$filename.'`, nu are permisiunea de scriere!');
					return false;
				}
				
			}
				
			$updateHandle = @fopen($this->installDir.$filename, 'w');
			
			if (!$updateHandle) {
				$this->log('Nu pot actualiza fisierul `'.$this->installDir.$filename.'`!');
				return false;
			}
			
			if (!fwrite($updateHandle, $contents)) {
				$this->log('Nu pot actualiza fisierul `'.$this->installDir.$filename.'`, nu are permisiunea de scriere!');
				return false;
			}
			
			fclose($updateHandle);

			
			//If file is a update script, include
			if ($filename == $this->updateScriptName) {
				$this->log('Try to include update script `'.$this->installDir.$filename.'`.');
				require($this->installDir.$filename);
				$this->log('Update script `'.$this->installDir.$filename.'` included!');
				unlink($this->installDir.$filename);
			}
		}
		
		zip_close($zip);
		
		if ($this->removeTempDir) {
			$this->log('Am sters directorul temporar `'.$this->tempDir.'`.');
			$this->_removeDir($this->tempDir);
		}
		
		$this->log('Actualizare `'.$this->latestVersion.'` finalizata.');
		
		return true;
	}
	
	
	/*
	 * Update to the latest version
	 */
	public function update() {
		//Check for latest version
		if ((is_null($this->latestVersion)) or (is_null($this->latestUpdate))) {
			$this->checkUpdate();
		}
		
		if ((is_null($this->latestVersion)) or (is_null($this->latestUpdate))) {
			return false;
		}
		
		//Update
		if ($this->latestVersion > $this->currentVersion) {
			$this->log('Actualizare...');
			
			//Add slash at the end of the path
			if ($this->tempDir[strlen($this->tempDir)-1] != '/');
				$this->tempDir = $this->tempDir.'/';
			
			if ((!is_dir($this->tempDir)) and (!mkdir($this->tempDir, 0777, true))) {
				$this->log('Directorul temporar `'.$this->tempDir.'` nu exista si nu poate fi creat!');
				return false;
			}
			
			if (!is_writable($this->tempDir)) {
				$this->log('Directorul temporar `'.$this->tempDir.'` nu are drepturi de scriere!');
				return false;
			}
			
			$updateFile = $this->tempDir.'/'.$this->latestVersion.'.zip';
			$updateUrl = $this->updateUrl.'/'.$this->latestVersion.'.zip';
			
			//Download update
			if (!is_file($updateFile)) {
				if (!$this->downloadUpdate($updateUrl, $updateFile)) {
					$this->log('Descarcarea update-ului a esuat!');
					return false;
				}
				
				$this->log('Fisierul update a fost descarcat in `'.$updateFile.'`.');
			}
			else {
				$this->log('Fisierul update exista deja in `'.$updateFile.'`.');
			}
			
			//check MD5 of the dowloaded file
			$md5 = md5_file($updateFile);
			
			if($md5 != $this->latestUpdateMD5) {
				$this->log('Validarea actualizarii `'.$updateFile.'` a esuat!');
				$this->_removeDir($this->tempDir);
				return false;
			}
			else {
				//backup
				//return $this->backup();
				
				//Unzip
				return $this->install($updateFile);
			}			
			
		}
		else {
			//$this->log('No update available!');
			return false;
		}
	}
	
	
	/*
	 * BACKUP FILES AND DATA
	 * 
	 */
	public function backup(){
		//backup files
		ini_set('max_execution_time', 600);
		ini_set('memory_limit','1024M');
		
		// Start the backup!
		echo $this->zipData(APP_PATH, APP_PATH . '/backup/' . date("Y-m-d") . '.zip');
		echo APP_PATH . '/backup/' . date("Y-m-d") . '.zip';
		echo 'Finished.';
		
	}
	
	
	public function zipData($source, $destination) {
        if (extension_loaded('zip')) {
            if (file_exists($source)) {
                $zip = new ZipArchive();
                if ($zip->open($destination, ZIPARCHIVE::CREATE)) {
                    $source = realpath($source);
                    if (is_dir($source)) {
                        $iterator = new RecursiveDirectoryIterator($source);
                        // skip dot files while iterating 
                        $iterator->setFlags(RecursiveDirectoryIterator::SKIP_DOTS);
                        $files = new RecursiveIteratorIterator($iterator, RecursiveIteratorIterator::SELF_FIRST);
                        foreach ($files as $file) {
                            $file = realpath($file);
                            if (is_dir($file)) {
                                $zip->addEmptyDir(str_replace($source . '/', '', $file . '/'));
                            } else if (is_file($file)) {
                                $zip->addFromString(str_replace($source . '/', '', $file), file_get_contents($file));
                            }
                        }
                    } else if (is_file($source)) {
                        $zip->addFromString(basename($source), file_get_contents($source));
                    }
                }
                return $zip->close();
            }
        }
        return false;
    }
	
}