<?php

require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf(postValue('csrf_token'))) {
    logoutUser();
}

header('Location: universities.php');
exit;