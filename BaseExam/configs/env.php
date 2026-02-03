<?php

define('BASE_URL',          'http://localhost/website_ban_quan_ao/BaseExam/');

define('PATH_ROOT',         __DIR__ . '/../');

define('PATH_VIEW',         PATH_ROOT . 'views/');

define('PATH_VIEW_MAIN',    PATH_ROOT . 'views/main.php');

define('BASE_ASSETS_UPLOADS_IA',   BASE_URL . 'assets/uploads/'); 
define('BASE_ASSETS_UPLOADS_IM',   BASE_URL . 'assets/uploads/ImgLienHe/'); 
define('BASE_ASSETS_UPLOADS_ISP',   BASE_URL .'assets/uploads/ImgSanPham/'); 
define('BASE_ASSETS_UPLOADS_VI',   BASE_URL . 'assets/uploads/VideoSanPham/'); 

define('PATH_ASSETS_UPLOADS',   PATH_ROOT . 'assets/uploads/');

define('PATH_CONTROLLER',       PATH_ROOT . 'controllers/');

define('PATH_MODEL',            PATH_ROOT . 'models/');

define('DB_HOST',     'localhost');
define('DB_PORT',     '3306');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'web_quan_ao');
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
