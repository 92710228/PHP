
<html>
<head>
    <meta charset="utf-8"></head></html>
<?php  if($_POST["a"]=="确定订阅") {
    session_start();
    $_SESSION["name"]="西雅图";

    if (isset($_SESSION["title"])) {
        $_SESSION["title"] += 20;
    }else{
        $_SESSION["title"]="2222";
    }
    header("location:zhucheng.php");
    exit;
}

         elseif ($_POST["b"] == "确定订阅") {
             session_start();
             $_SESSION["name"] = "南昌国际大酒店";

             if (isset($_SESSION["title"])) {
                 $_SESSION["title"] += 30;
             }else{
                 $_SESSION["title"]="8888";
             }
             header("location:zhucheng.php");
             exit;
         }

elseif($_POST["c"] == "确定订阅"){
    session_start();
    $aa = $_SESSION["user"];
    $name = $_POST['name'];
    $lingx = $_POST['lingx'];
    $fanhao = $_POST['fanhao'];
    $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
// 设置编码
    mysqli_set_charset($con, "utf8");
    $sql = "INSERT INTO zhucei(name,idname,leixing,loucheng) VALUES(\"$name\",\"$aa\",\"$lingx\",\"$fanhao\")";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "<script>";
        echo "alert('$aa 您好！恭喜你订阅成功！欢迎入住 $name 酒店');";
        echo "window.location.href = 'home.php';";
        echo "</script>";
    }else{
        echo "alert('$aa 您好！订阅失败！');";
    }
    mysqli_close($con);

        $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
    mysqli_set_charset($con, "utf8");
    $sql = "DELETE FROM tianjia WHERE fanhao=\"$fanhao\"";
    $result = mysqli_query($con, $sql);
    mysqli_close($con);
}
?>
