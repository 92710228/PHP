
<html>
<head>
    <meta charset="utf-8"></head></html>
<?php
if( $_POST["a"]!="") {
    session_start();
    $aa = $_POST["a"];
    $bb = $_POST["b"];
    $cc = $_POST["c"];
    $dd = $_POST["d"];
    $ff = $_POST["f"];
    echo "$aa";
    $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
// 设置编码
    mysqli_set_charset($con, "utf8");
    $sql = "INSERT INTO tianjia(name,lingx,danj,fanhao,js) VALUES(\"$aa\",\"$dd\",\"$bb\",\"$cc\",\"$ff\")";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "<script>";
        echo "alert('$aa 您好！恭喜你成功加入酒店信息！');";
        echo "window.location.href = 'home.php';";
        echo "</script>";
    } else {
        echo "alert('$aa 您好！添加失败！');";
    }

    mysqli_close($con);
}else{
    echo "<script>";
    echo "alert('抱歉！请正确填写酒店数据！');";
    echo "window.location.href = 'home.php';";
    echo "</script>";
}