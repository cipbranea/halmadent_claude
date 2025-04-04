CREATE TABLE service_claim
(
  claimid INT PRIMARY KEY AUTO_INCREMENT,
  serviceid INT,
  articolid INT,
  angajatid INT,
  producator INT,
  clientid INT,
  data_in_service date,  
  cod_ext varchar(45),
  denumire text,
  serie varchar(45),
  data_facturii date,
  defect text,
  garantie varchar(45),
  timp_manopera double,
  pret_manopera double,
  cod_ext_replace text,
  status varchar(45),
  attach text,
  isActive tinyint(3) UNSIGNED NOT NULL DEFAULT '1'  
);