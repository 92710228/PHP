<html>
<head>
<meta charset="utf-8">
<title>酒店预订系统</title>
<meta charset="utf-8">
</head>
<?php
session_start(); 
$_SESSION["user"]=$_POST["user"];       
$_SESSION["pwd"]=$_POST["pwd"];  


$con = mysqli_connect("localhost","root","root");
if (!$con) 
{ 
    echo "连接 MySQL 失败: " . mysqli_connect_error(); 
} 
$dbs = mysqli_select_db($con, "xiaozhu");
mysqli_set_charset($con,"utf8");
$sql = "SELECT pass,name FROM user where name=\"".$_SESSION["user"]."\"";
if ($result=mysqli_query($con,$sql))
{
	$obj=mysqli_fetch_object($result);
	$_SESSION["isAdmin"]=$obj->is_admin;
	// echo "$obj->username, $obj->pass";
	if($_SESSION["user"]!=$obj->name){

	    echo "<script language='javascript'>
			alert('用户名不存在！');
			history.back();
			</script>";
	}else if ($_SESSION["pwd"]!=$obj->pass){

		echo "<script language='javascript'>
			alert('密码不正确！');
			history.back();
			</script>";
	}
    elseif($_SESSION["user"]=="王五"){
        $_SESSION["app"]=1;
        mysqli_free_result($result);
        mysqli_close($con);
        header("location:home.php");
    }
    else {
        $_SESSION["app"]=0;
		mysqli_free_result($result);
		mysqli_close($con);
		header("location:home.php"); 
	}


}


?>
