<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Logging Out...</title>
</head>

<body style="
    font-family: Arial;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
">

<div style="
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
">
    <h2>You have been logged out</h2>
    <p><a href="login.php">Login again</a></p>
</div>

</body>
</html>

