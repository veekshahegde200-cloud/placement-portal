<html>
<head>
<title>Student information</title>
</head>
<?php
if(isset($_POST['btn']))
{
$errors=array();
if(empty($_POST['fname']))
{
$errors[]="Fisrt name required";
}
if(empty($_POST['lname']))
{
$errors[]="Last name required";
}
if(empty($_POST['address']))
{
$errors[]="Address required";
}
if(empty($_POST['email']))
{
$errors[]="e-mail required";
}
if(empty($_POST['mobile']))
{
$errors[]="mobile required";
}
if(empty($_POST['city']))
{
$errors[]="city required";
}
if(empty($_POST['state']))
{
$errors[]="State required";
}
if(empty($_POST['gender']))
{
$errors[]="gender required";
}
if(empty($_POST['hob']))
{
$errors[]="hobbies required";
}
if(empty($_POST['blood_group']))
{
$errors[]="blood group is required";
}
if(!empty($errors))
{
$msg="";
foreach($errors as $er)
{
$msg=$msg."\\n".$er;
}
echo "<script>alert('$msg');</script>";
echo "<script>window.location.href='file5.html';</script>";
}
else
{
?>
<body>
<table border="1" cellspaceing="5" cellpadding="5">
<tr>
<th>Fields</th>
<th>Values</th>
</tr>
<?php
foreach($_POST as $key=>$value)
{
if($key!='btn')
{
if(is_array($value))
{
$value=implode(",",$value);
}
echo "<tr><td>".ucwords(str_replace('_',' ',$key))."</td><td>".$value."</td></tr>";
}
}
}
}
?>
</table>
</body>
</html>
