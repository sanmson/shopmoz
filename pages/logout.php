<?php
session_start();
session_destroy();
header('Location: /shopmoz/index.php');
exit;
