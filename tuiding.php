<html>
<head>
    <meta charset="utf-8"></head></html>
<?php
session_start();
$bb=$_SESSION["user"];
$aa = $_POST["loucheng"];
echo "这是------$aa";
if ($aa != null) {
    $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
    mysqli_set_charset($con, "utf8");
    $sql = "DELETE FROM zhucei WHERE loucheng=\"$aa\"";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "<script>";
        echo "alert('$bb 您好！退订成功!  有任何问题都能联系酒店前台或致电联系17808817737！谢谢');";
        echo "window.location.href = 'home.php';";
        echo "</script>";
    }
    mysqli_close($con);
}
?>
