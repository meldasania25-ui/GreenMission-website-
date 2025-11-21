<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['uname'];
    $password = $_POST['pass'];

    // Hardcoded login for testing
    if ($username === '125BTCS1065' && $password === 'AKSARm2124@') {
        
        $_SESSION['username'] = $username;

        // Redirect to homepage after login
        header("Location: GreenMission1.php");
        exit();

    } else {
        echo "Invalid username or password.";
        exit();
    }
}
?>
