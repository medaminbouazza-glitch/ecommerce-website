<?php
// pages/logout.php
startSession();
session_destroy();
header('Location: index.php');
exit;
