<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <style>
    body{
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #d8b4fe, #ffffff);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container{
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        width: 400px;
        text-align: center;
    }

    h1{
        color: #7e22ce;
        margin-bottom: 20px;
    }

    p{
        font-size: 18px;
        color: #444;
        margin: 10px 0;
    }

    .result{
        font-size: 24px;
        font-weight: bold;
        color: #9333ea;
        margin-top: 15px;
    }

    a{
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #9333ea;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }

    a:hover{
        background: #7e22ce;
    }
</style>
<?php
    $pound = $_POST["pound"];

    $kg = $pound * 0.453592;

    echo "<p>น้ำหนักที่กรอก : <strong>$pound ปอนด์</strong></p>";
    echo "<p class='result'>= " . number_format($kg, 2) . " กิโลกรัม</p>";
?>

<a href="index.php">กลับหน้าแรก</a>
</body>
</html>