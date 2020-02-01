<?php

// Import our needed files
require_once '../vendor/autoload.php';

@session_start();
echo "<pre>"; print_r($_SESSION); exit;