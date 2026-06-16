<?php

/**
 * If you define same page-key-name as in route that one from 'accept_pages' will be used
 */


$app = $GLOBALS['app'];

$app->storeSetting(
	array(
		'ro' => array(
			'home' => array(
						'dashboard',
						'schimba-cabinet',
						'pagina-inaccesibila'
					),
			'client' => 'info-clienti',
			'furnizor' => 'info-furnizori',
			'contract' => array('contract', 'facturare_recurenta'),
			//'comanda' => 'comenzi',
			'lucrare' => 'lucrari',
			//'fisaservice' => 'fisa_service',
			'service' => array(
					'solicitari',
					'fisa_service',
			        'reclamatii',
			        'biblioteca',
			        'reclamatii_client',
			        'mentenanta'
			),
			'schedule' => array (
					'agenda',
					'recall',
			),
			'crm' => array(
					'leads',
					'proforma',
			),
			'vanzari' => array(
					'contacte',
					'oferte',
			        'comenzi',
			        'sms',
			        'facturi',
			        'liste_pret',
			        'jurnal_vanzari',
			        'comision_vanzari'
			),
			'maps' => array(
					'rute_service'
			),
			'gestiune' => array(
					'articole',
					'miscari',
					'inventar',
			        'stocuri',
			        'solduri',
			        'intrari',
			        'comenzi_furnizor',
			        'furnizori',
			        'saga'
			),
			'login' => 'autentificare',
			'logout' => 'parasire-aplicatie',
			'paro' => 'oglinda-parodontala',
			'protetica' => 'oglinda-protetica',
			'treatment' => 'plan-tratament',
			'technician' => 'comanda-tehnician',
			'image' => 'imagistica',
			'settings' => array(
					'generale',
					'utilizatori',
					'manopere',
					'materiale',
					'serii_documente',
					'editare_documente',
					'gestiune'
			),
			'statistics' => 'statistici',
			'image' => 'imagistica',
			'report' => array(
					'rapoarte',
					'previzualizare',
					'print-options',
					'download',
			),
			'finance' => array(
					'fisa_client',
					'restante',
					'factura'
			),
		    'alerte' => 'alerte',
			'admReport' => 'administrare-rapoarte',
		    'api' => 'api'
		)
	),
	'route'
);

$app->storeSetting(
	array(
		'admin', 'static', 'dev' /*, 'update', 'admin'*/
	),
	'accept_pages'
);