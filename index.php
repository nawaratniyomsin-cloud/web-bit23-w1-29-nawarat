<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:linear-gradient(135deg,#0d0d0d,#1a1a1a,#000);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:550px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,215,0,0.4);
            border-radius:25px;
            padding:35px;
            text-align:center;
            box-shadow:0 15px 40px rgba(0,0,0,.7);
        }

        h1{
            color:#FFD700;
            font-size:28px;
            margin-bottom:20px;
            text-shadow:0 0 10px rgba(255,215,0,.6);
        }

        a{
            display:inline-block;
            text-decoration:none;
            background:linear-gradient(135deg,#FFD700,#C89B00);
            color:#111;
            padding:12px 30px;
            border-radius:50px;
            font-weight:bold;
            margin-bottom:25px;
            transition:.3s;
            box-shadow:0 5px 20px rgba(255,215,0,.4);
        }

        a:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 30px rgba(255,215,0,.7);
        }

        label{
            color:#FFD700;
            font-size:18px;
            font-weight:600;
        }

        input[type="number"]{
            width:100%;
            margin-top:15px;
            padding:14px;
            border-radius:12px;
            border:2px solid #FFD700;
            background:rgba(255,255,255,.08);
            color:#fff;
            font-size:17px;
            outline:none;
            transition:.3s;
        }

        input[type="number"]:focus{
            border-color:#fff;
            box-shadow:0 0 15px rgba(255,215,0,.6);
        }

        input[type="submit"]{
            width:100%;
            margin-top:20px;
            padding:14px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#FFD700,#B8860B);
            color:#111;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
            transition:.3s;
            box-shadow:0 5px 20px rgba(255,215,0,.5);
        }

        input[type="submit"]:hover{
            transform:scale(1.03);
            box-shadow:0 10px 30px rgba(255,215,0,.8);
        }

        .result{
            margin-top:25px;
            padding:20px;
            background:rgba(255,255,255,.05);
            border-radius:15px;
            border:1px solid rgba(255,215,0,.4);
        }

        .result h2{
            color:#FFD700;
            margin-bottom:15px;
        }

        .result p{
            color:#fff;
            padding:10px;
            margin:8px 0;
            border-radius:8px;
            background:rgba(255,215,0,.08);
            transition:.3s;
        }

        .result p:hover{
            background:rgba(255,215,0,.18);
            transform:translateX(5px);
        }
    </style>

</head>
<body>

<div class="container">

<?php
    echo "<h1>✨ W1 - Nawarat Niomsin ✨<br>BIT.2/3 No.29</h1>";
?>

<a href="while.php">🔁 While Loop</a>

<form action="" method="GET">
    <label>📖 เลือกแม่สูตรคูณ</label><br>
    <input type="number" name="a1" placeholder="กรอกตัวเลข" required>
    <input type="submit" value="✨ คำนวณ ✨">
</form>

<?php
if(isset($_GET["a1"])){
    $a1 = $_GET["a1"];

    echo "<div class='result'>";
    echo "<h2>📚 สูตรคูณแม่ $a1</h2>";

    for($i=1;$i<=12;$i++){
        echo "<p>$a1 × $i = ".($a1*$i)."</p>";
    }

    echo "</div>";
}
?>

</div>

</body>
</html>