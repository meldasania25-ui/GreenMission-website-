<?php
session_start();

// If logged in already → redirect to homepage
if (isset($_SESSION['username'])) {
    header("Location: GreenMission1.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>SAKEC Login</title>
<style>
body{
    margin: 0;
    font-family: "Poppins", Serif, Italic;
    text-align: center;
    justify-content: center;
    background-image: url("https://tse2.mm.bing.net/th/id/OIP.11sBZU9337EIerUGokHbbwHaD8?rs=1&pid=ImgDetMain&o=7&rm=3");
    background-size: cover;
    align-items: center;
}

form{
    padding: 30px;
    border-radius: 12px;
    background: #FEE69F;
    margin: auto;
    width: 35%;
}

fieldset{
    margin: auto;
    padding: 20px;
    border: 5px solid black;
    border-radius: 10px;
    background-color: #F5E3DA;
    width: 92%;
}

input{
    width: 40%;
    padding: 10px;
    margin-top: 10px;
    border: 1px solid #4CAF50;
}

h1{
    text-align: center;
    color: #2E7D32;
    font-size: 26px;
    margin-bottom: 20px;
}

input[type="submit"]{
    background: #61c464ff;
    color: white;
    width: 100%;
    border-radius: 8px;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
}

</style>
</head>

<body>
<h1>GreenMission Login Page</h1>

<form action="Checklogin.php" method="post">
<fieldset>
PRN no.: <input type="text" name="uname" required><br><br>
Password: <input type="password" name="pass" required><br><br>
<input type="submit" name="login" value="Login">
</fieldset>
</form>

</body>
</html>
