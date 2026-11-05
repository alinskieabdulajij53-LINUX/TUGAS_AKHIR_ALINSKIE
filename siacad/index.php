<?php
require_once 'auth.php';
require_login();
redirect(beranda()); // Dashboard sesuai role
