<html>
<head>
    <title>订阅酒店</title>
    <style>
        body, html {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .conlist {
            background-color: lemonchiffon;
            width:100%;
            height: 100%;
            display:flex;
            flex-direction:column ;

            flex-wrap: wrap;
            border: solid 1px ;
            padding: 10px 10px;
        }
        hr {
            margin: 10px 0; /* 添加一些上下间距 */
            border: none; /* 移除默认的边框 */
            border-top: 1px solid black; /* 添加一个黑色的边框作为水平线 */
        }
        .myButton {
            width: 350px;
            height: 50px;
            border-radius: 20px;
            background-color:#66ff66; /* Green */
            border: none;
            color: white;
            text-align: center;
            text-decoration: none;
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            font-size: 20px;
        }
    </style>
</head>
<body >
<?php
date_default_timezone_set("Asia/Shanghai");
$time = date('Y-m-d');
$DateTime = date('Y-m-d H');
$date = date('Y-m-d', strtotime('+1 day'));
?>
<div class="conlist">

<table width="100%">
    <h2>预定信息</h2>
    <tr><td>&nbsp &nbsp&nbsp &nbsp适用人群 &nbsp &nbsp</td><td>&nbsp持中国身份证的居民，需持对应证件入住</td></tr>
    <tr><td>&nbsp &nbsp&nbsp &nbsp入离日期</td>&nbsp<td><?php echo $time; ?> 到 <?php  echo $date;?>,  &nbsp 入住时间：14:00以后 离店时间：12:00以前</td></tr>
    <tr><td>&nbsp &nbsp&nbsp &nbsp餐食</td>&nbsp<td>抱歉，本酒店暂时未提供餐食</td></tr>
</table>
<hr>
    <table border="1" width="77%" bgcolor="#f0ffff">
        <h2>取消规则</h2>
        <tr bgcolor="aqua"><th>北京时间</th><th>取消&修改费用</th></tr>
        <tr><td><?php echo $time?> 12:00前</td><td>免费取消</td></tr>
        <tr><td><?php echo $time?>14:00后</td><td>不可取消</td></tr>
    </table>
    <hr>
<table width="55%">
    <form method="post" action="zhuc.php">
 <h2>入住信息</h2>

    <tr><th> 选择房间类型：</th><td>
            <select name="data" size="1" >
                <option value="大床房">大床房</option>
                <option value="双人房">双人房</option>
                <option value="总统房">总统房</option>
                <option value="情侣房">情侣房</option>
                <option value="亲子房">亲子房</option>
            </select></td></tr>
<tr></tr>
        <tr> <td><input name="we" type="submit" value="确定" class="myButton"></td></form>
            <form action="home.php">
            <td><input name="bb" type="submit" value="取消" class="myButton"></td></form>
        </tr></form>
</table>

    </div>
</body>
</html>

