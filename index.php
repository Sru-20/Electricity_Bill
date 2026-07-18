<!-- <!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill</title>
</head>
<body>

<h2>Electricity Bill Generation</h2>

<form action="calculate.php" method="post">

    <label>Month :</label><br>
    <input type="text" name="month" required><br><br>

    <label>Name :</label><br>
    <input type="text" name="name" required><br><br>

    <label>Address :</label><br>
    <textarea name="address" required></textarea><br><br>

    <label>Mobile No :</label><br>
    <input type="text" name="mobile" required><br><br>

    <label>Units Consumed :</label><br>
    <input type="number" name="units" required><br><br>

    <input type="submit" value="Generate Bill">

</form>

</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Generation</title>

    <style>

        body{
            margin:0;
            padding:0;
            background:#e8f1f8;
            font-family:Arial, Helvetica, sans-serif;
        }

        .container{
            width:450px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 15px gray;
        }

        h2{
            text-align:center;
            color:#003366;
            margin-bottom:25px;
        }

        label{
            font-weight:bold;
            color:#333;
        }

        input[type=text],
        input[type=number],
        textarea,
        select{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:15px;
            box-sizing:border-box;
        }

        textarea{
            resize:none;
            height:70px;
        }

        input[type=submit]{
            width:100%;
            background:#007BFF;
            color:white;
            padding:12px;
            border:none;
            border-radius:5px;
            font-size:16px;
            cursor:pointer;
        }

        input[type=submit]:hover{
            background:#0056b3;
        }

    </style>

</head>

<body>

<div class="container">

<h2>⚡ Electricity Bill Generation</h2>

<form action="calculate.php" method="post">

<label>Month</label>

<select name="month" required>
<option value="">Select Month</option>
<option>January</option>
<option>February</option>
<option>March</option>
<option>April</option>
<option>May</option>
<option>June</option>
<option>July</option>
<option>August</option>
<option>September</option>
<option>October</option>
<option>November</option>
<option>December</option>
</select>

<label>Customer Name</label>
<input type="text" name="name" required>

<label>Address</label>
<textarea name="address" required></textarea>

<label>Mobile Number</label>
<input type="text" name="mobile" required>

<label>Units Consumed</label>
<input type="number" name="units" required>

<input type="submit" value="Generate Bill">

</form>

</div>

</body>
</html>