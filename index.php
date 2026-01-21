<?php

$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$target = ($base === '' || $base === '.') ? '/public/' : $base . '/public/';
header('Location: ' . $target);
exit;
