<?php

/*Install Midtrans PHP Library (https://github.com/Midtrans/midtrans-php)
composer require midtrans/midtrans-php
                              
Alternatively, if you are not using **Composer**, you can download midtrans-php library 
(https://github.com/Midtrans/midtrans-php/archive/master.zip), and then require 
the file manually.   

require_once dirname(__FILE__) . '/pathofproject/Midtrans.php'; */

require_once dirname(__FILE__) . '/../midtrans-php-master/Midtrans.php';
//SAMPLE REQUEST START HERE

// Set your Merchant Server Key
\Midtrans\Config::$serverKey = 'SB-Mid-server-I~Ypx7CD0h_utAIva35v~B6j';
// Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
\Midtrans\Config::$isProduction = false;
// Set sanitization on (default)
\Midtrans\Config::$isSanitized = true;
// Set 3DS transaction for credit card to true
\Midtrans\Config::$is3ds = true;
// Arahkan cURL ke file sertifikat bawaan library (perbaiki error SSL di Windows/WAMP)
\Midtrans\Config::$curlOptions = [
    CURLOPT_CAINFO     => realpath(__DIR__ . '/../midtrans-php-master/data/cacert.pem'),
    CURLOPT_HTTPHEADER => [],   // wajib ada, library membacanya
];
define('MIDTRANS_CLIENT_KEY', 'Mid-client-H60rWJHxAes-BVZi');

?>