<?php
require 'vendor/autoload.php';

use Izzy\Composer\myApp;
// use GuzzleHttp\Client;

// $client = new Client();

// $response = $client->request('GET', 'https://api.github.com');

// echo $response->getBody();
 $app = new myApp();
 $app->run();
?>