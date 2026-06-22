<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงหน่วยปอนด์เป็นกิโลกรัม</title>
</head>
<body>
   
     <style>
    *{ 
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background: linear-gradient(135deg, #d8b4fe, #ffffff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container{
        background: white;
        width: 400px;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        text-align: center;
    }

    h1{
        color: #7e22ce;
        font-size: 24px;
        margin-bottom: 10px;
    }

    h2{
        color: #9333ea;
        margin-bottom: 25px;
    }

    label{
        display: block;
        margin-bottom: 10px;
        color: #444;
        font-size: 18px;
    }

    input[type="number"]{
        width: 100%;
        padding: 10px;
        border: 2px solid #c084fc;
        border-radius: 8px;
        font-size: 16px;
        margin-bottom: 20px;
    }

    input[type="number"]:focus{
        outline: none;
        border-color: #9333ea;
    }

    input[type="submit"]{
        width: 100%;
        padding: 12px;
        background-color: #9333ea;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
    }

    input[type="submit"]:hover{
        background-color: #7e22ce;
    }
</style>
<div class="container">
    <h1>งานที่ 3</h1>
    <h2>แปลงหน่วยปอนด์เป็นกิโลกรัม</h2>

    <form action="result.php" method="post">
        <label>น้ำหนัก (ปอนด์)</label>
        <input type="number" step="any" name="pound" required>

        <input type="submit" value="คำนวณ">
    </form>
</div>
</body>
</html>