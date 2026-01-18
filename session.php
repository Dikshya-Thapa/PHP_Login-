<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,   //  HTTP = false
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
