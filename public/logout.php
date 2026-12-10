<?php
require __DIR__.'/../src/common.php';
requirePost();
$_SESSION=[];
session_destroy();
urlTo('/');
