<?php

include "db.php";

$month = $_POST['month'];
$name = $_POST['name'];
$address = $_POST['address'];
$mobile = $_POST['mobile'];
$units = $_POST['units'];

$amount = 0;

// Bill Calculation
if($units <= 50)
{
    $amount = $units * 3.5;
}
elseif($units <= 150)
{
    $amount = (50 * 3.5) + (($units-50) * 4);
}
elseif($units <= 250)
{
    $amount = (50 * 3.5) + (100 * 4) + (($units-150) * 5.2);
}
else
{
    $amount = (50 * 3.5) + (100 * 4) + (100 * 5.2) + (($units-250) * 6.5);
}

$sql="INSERT INTO bill(month,customer_name,address,mobile,units,amount)
VALUES('$month','$name','$address','$mobile','$units','$amount')";

mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Electricity Bill</title>

<style>

body{
background:#e8f1f8;
font-family:Arial;
}

.container{

width:500px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0px 0px 15px gray;

}

h2{

text-align:center;
color:#003366;

}

table{

width:100%;
font-size:18px;

}

td{

padding:10px;

}

.button{

display:inline-block;
background:#007BFF;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;

}

.button:hover{

background:#0056b3;

}

</style>

</head>

<body>

<div class="container">

<h2>⚡ Electricity Bill</h2>

<hr>

<table>

<tr>
<td><b>Month</b></td>
<td><?php echo $month; ?></td>
</tr>

<tr>
<td><b>Name</b></td>
<td><?php echo $name; ?></td>
</tr>

<tr>
<td><b>Address</b></td>
<td><?php echo $address; ?></td>
</tr>

<tr>
<td><b>Mobile</b></td>
<td><?php echo $mobile; ?></td>
</tr>

<tr>
<td><b>Units</b></td>
<td><?php echo $units; ?></td>
</tr>

<tr>
<td><b>Total Bill</b></td>
<td>Rs. <?php echo number_format($amount,2); ?></td>
</tr>

</table>

<br>

<form action="download.php" method="post">

<input type="hidden" name="month" value="<?php echo $month;?>">
<input type="hidden" name="name" value="<?php echo $name;?>">
<input type="hidden" name="address" value="<?php echo $address;?>">
<input type="hidden" name="mobile" value="<?php echo $mobile;?>">
<input type="hidden" name="units" value="<?php echo $units;?>">
<input type="hidden" name="amount" value="<?php echo $amount;?>">

<input class="button" type="submit" value="Download PDF">

</form>

<br>

<a class="button" href="index.php">Generate Another Bill</a>

</div>

</body>

</html>