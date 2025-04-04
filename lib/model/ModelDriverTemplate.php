<?php   interface ModelDriverTemplate{
 public function initSql($type);
 public function setupWhere($w);
 public function getSql();
 public function setSql($s);
 public function doSql();
 public function setFields($f);
 //public function getLink();
 
}
 