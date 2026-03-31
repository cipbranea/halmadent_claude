<?php
// API endpoint
$url = 'http://localhost/halmadent/mobile_api.php?action=solicitare_service';
//$url = 'http://onservice.halmadent.ro/mobile_api.php?action=solicitare_service';

// Data to send
$data = [
    'cif' => '27066210',
    'solicitant' => 'numele persoanei', //pune numele tau aici
    'telefon' => '1234567891',
	'email' => 'email',
	'adresa' => 'adresa',
	'serie' => 'serie',
	'deranjament' => 'aici intra povestea despre avaria intampinata',
    //'images' => 'https://drive.google.com/file/d/1xswrE5kC5znaBMwJ4CSUaUoYf9n3u72B/view;https://drive.google.com/file/d/1eVyOmU5vLsIBiOiU1slP8M1vgren4T5b/view',
	'images' => 'https://drive.google.com/file/d/1A3Y0PSGa6FNCX36eXlDaU5mKybupwg24/view;https://drive.google.com/file/d/1TmpTiMiTK39v7OiFh_L3JKExfSR3adUJ/view',
    'key' => '5tDntiQ1dMV1knXfgUo7LZRL4vPbKtc61VSAnDh0EAiuNwABo4hAHCMnGjjHYPfsOpcJnU5MBdIvCqbVlMRQJ6WGyguf4cKMaIkxNyABX374bVC2ArjEm2V4CG43KqCA'
];

// Initialize cURL
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

// Execute cURL request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    // Decode and display response
    $result = json_decode($response, true);
    if ($result) {
        print_r($result);
    } else {
        echo "Failed to decode JSON response or invalid response received.\n";
        echo "Raw response: $response\n";
    }
}

// Close cURL session
curl_close($ch);
?>