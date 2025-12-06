<?php
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location:index.html'); exit(); }
function getv($k){ return htmlspecialchars(trim($_POST[$k]??'')); }
$fn=getv('first_name');$ln=getv('last_name');$email=getv('email');
$ph=getv('phone');$dob=getv('dob');$course=getv('course');$gender=getv('gender');
$full=trim("$fn $ln");
?><!DOCTYPE html><html><head><meta charset='UTF-8'><title>Success</title>
<link rel='stylesheet' href='style.css'></head><body><div class='container'>
<h1>Registration Successful</h1><p class='subtitle'>Details submitted:</p>
<table class='details-table'>
<tr><th>Name</th><td><?= $full ?></td></tr>
<tr><th>Email</th><td><?= $email ?></td></tr>
<tr><th>Phone</th><td><?= $ph ?></td></tr>
<tr><th>DOB</th><td><?= $dob ?></td></tr>
<tr><th>Course</th><td><?= $course ?></td></tr>
<tr><th>Gender</th><td><?= $gender ?></td></tr></table>
<br><a href='index.html' class='btn-secondary'>New</a>
<button onclick='window.print()'>Print</button></div></body></html>