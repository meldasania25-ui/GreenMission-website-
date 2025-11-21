<?php
session_start();
session_destroy();
header("Location: Loginwebpage.php");
exit();

?>