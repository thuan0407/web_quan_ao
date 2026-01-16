<?php

$action = $_GET['action'] ?? '/';
$id = $_GET['id'] ?? '/';

match ($action) {
    '/'         => (new HomeController)->index(),

};