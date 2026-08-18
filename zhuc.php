
<html>
<head>
    <meta charset="utf-8"></head></html>
<?php


if ($_POST["we"] == "确定") {
    $bb = $_POST["data"];
    session_start();
    $CC = $_SESSION["name"];
    $aa = $_SESSION["user"];
    $dd = $_SESSION["title"];
    if ($aa != null) {
        $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
        mysqli_set_charset($con, "utf8");
        $sql = "INSERT INTO zhucei(name,idname,leixing,loucheng) VALUES(\"$CC\",\"$aa\",\"$bb\",\"$dd\")";
        $result = mysqli_query($con, $sql);
        if ($result) {
            echo "<script>";
            echo "alert('$aa 您好！恭喜你订阅成功！欢迎入住 $CC 酒店');";
            echo "window.location.href = 'home.php';";
            echo "</script>";
        }else{
  echo "alert('$aa 您好！订阅失败！');";
        }

        mysqli_close($con);
    }
}
