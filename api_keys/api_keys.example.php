<?php

// Salin file ini menjadi api_keys.php lalu isi API key Anda sendiri,
// atau atur melalui environment variable AVIATIONSTACK_API_KEY & RAPIDAPI_BOOKING_KEY.
defined('AVIATIONSTACK_API_KEY')  || define('AVIATIONSTACK_API_KEY',  getenv('AVIATIONSTACK_API_KEY') ?: 'YOUR_AVIATIONSTACK_API_KEY');
defined('AVIATIONSTACK_BASE_URL') || define('AVIATIONSTACK_BASE_URL', 'http://api.aviationstack.com/v1');

defined('RAPIDAPI_BOOKING_KEY')   || define('RAPIDAPI_BOOKING_KEY',   getenv('RAPIDAPI_BOOKING_KEY') ?: 'YOUR_RAPIDAPI_BOOKING_KEY');
defined('RAPIDAPI_BOOKING_HOST')  || define('RAPIDAPI_BOOKING_HOST',  'booking-com15.p.rapidapi.com');
