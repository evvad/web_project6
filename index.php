<?php

require 'get.php';

$get = Get::getInstance();

$page = $get->page ?? 'home';
$page = htmlspecialchars($page);

session_start();

date_default_timezone_set('Europe/Kyiv');
if ($page === 'faq') {
    setcookie("last_faq_visit", date("H:i:s"), time() + 3600);
}

require 'header.php';
require "pages/$page.php";
require 'footer.php';