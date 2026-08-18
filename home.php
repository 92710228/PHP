<html>
<head>
    <meta charset="utf-8">
    <title>房间管理系统</title>
    <style>
        .webbody {
            width: 80%;
            height: 100%;
            margin: 0 auto;
        }
        .webtitle {
            height: 100px;
            background-color:#99ffdd;
            text-align: center;
            line-height:100px;
            font-size: 20px;
        }
        .content {
            border: 1px ;
            height: 600px;
            display:block;
        }
        .menu {
            width: 25%;
            height:100%;
            display: inline-block;
            background-color: #f2f2f2;
            border: solid 1px lightgray;
            padding: 10px 10px;
        }
        .menu li h3 a {
            text-decoration: none;
            color: #006600;
            padding: 10px 20px;
            border: 2px solid transparent;
            border-radius: 5px;
            transition: border-color 0.3s;
            display: inline-block;
        }
        .menu li h3 a:focus {
            border-color:#009999 ;
            outline: none;
        }
        .conlist {
            width: 66%;
            height:100%;
            display: inline-block;
            vertical-align:top;
            border: solid 1px lightgray;
            padding: 10px 10px;
        }
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #f2f2f2;
            border-radius: 10px;
            border-color: bisque;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
            border-radius: 10px 10px 0 0;
        }
        form {
            text-align: center;
        }
        .button {
            padding: 8px 16px;
            text-decoration: none;
            background-color: #ff4d4d;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .button1 {
            padding: 8px 16px;
            text-decoration: none;
            background-color: #00e699;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="text"], select, textarea {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        input[type="submit"], input[type="reset"] {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #5cb85c;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-right: 10px;
        }

        input[type="reset"] {
            background-color: #d9534f;
        }

        input[type="submit"]:hover, input[type="reset"]:hover {
            opacity: 0.9;
        }


    </style>
</head>
<?php
$sho=0;
// 连接服务器
$con = mysqli_connect("localhost","root","root","xiaozhu");
// 设置编码
mysqli_set_charset($con,"utf8");

?>
<body>
<div class="webbody">
    <div class="webtitle"><h1>房间管理系统</h1>
    </div>
    <div class="content">
        <div class="menu">
            <h2 style="text-align:center;">房间管理</h2>
            <ul>
                <li><h3><a href="home.php?sho=3">订阅房间</a></h3></li>
                <li><h3><a href="home.php?sho=1">查询已定房间</a></h3></li>
                <?php
                session_start();
                if($_SESSION["app"]==1){
                    ?>

                    <li><h3><a href="home.php?sho=2">添加房号</a></h3></li>
                <?php } ?>
            </ul>
        </div>
        <div class="conlist">
            <?php
            if(isset($_GET['sho']))
            $sho = $_GET['sho'];
            switch($sho){
            case 1:
            ?>
                <h1 style="text-align: center;">查询已定房间</h1>
                <hr>
                <table>
                    <form action="tuiding.php" method="post">
                        <tr>
                            <th>酒店名</th>
                            <th>房号</th>
                            <th>用户名</th>
                            <th>类型</th>
                            <th>退订</th>
                        </tr>
                        <?php
                        session_start();
                        $cc = $_SESSION["user"];

                        $con = mysqli_connect("localhost", "root", "root", "xiaozhu");
                        mysqli_set_charset($con, "utf8");
                        $sql = "SELECT * FROM zhucei WHERE idname=\"$cc\"";
                        $result = mysqli_query($con, $sql);
                        if ($result) {
                            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['loucheng']}</td>
                            <td>{$row['idname']}</td>
                            <td>{$row['leixing']}</td>
                            <td>
                                <input type='hidden' name='loucheng' value='{$row['loucheng']}'>
                                <input class='button' name='a' type='submit' value='退订'>
                            </td>
                        </tr>";
                            }
                        }
                        ?>
                    </form>
                </table>
                        <?php break; case 3:    ?>
    <h1 align="center">订阅房间页面</h1>
            <hr>
                <?php session_start();

                ?>
<form name="form" action="df.php" method="post">
    <table border="1">
        <tr><th>酒店名称</th><th>房间类型</th><th>单价</th><th>房号</th><th>酒店介绍</th><th>订阅</th></tr>
        <tr><td>西雅图</td><td>自定义选择</td><td>180￥</td><td><?php echo $_SESSION["title"] ?></td><td>西雅图夹在普吉特海湾波光粼的水域和太平洋西北部郁郁葱葱的常绿森林之间是一个充满活力的大都市文化横流、创意无限、
                美食众多。 从世界级的餐厅和时尚的酒吧到令人惊叹的博物馆和激动人心的户外探险之旅翡翠城能满足每位旅行者的需求。
                在这本综合指南中我们将带您穿越西雅图市中心探索当地的美食、文化地标、户外奇观等。</td>
            <td><input name="a" type="submit" value="确定订阅" class="button1" ></td></tr>



        <tr><td>南昌国际大酒店</td><td>自定义选择</td><td>220￥</td> <td><?php  echo $_SESSION["title"] ?></td><td>西雅图夹在普吉特海湾波光粼的水域和太平洋西北部郁郁葱葱的常绿森林之间是一个充满活力的大都市文化横流、创意无限、
                美食众多。 从世界级的餐厅和时尚的酒吧到令人惊叹的博物馆和激动人心的户外探险之旅翡翠城能满足每位旅行者的需求。
                在这本综合指南中我们将带您穿越西雅图市中心探索当地的美食、文化地标、户外奇观等。</td>
            <td><input name="b" type="submit" value="确定订阅" class="button1" ></td></tr>
<?php
$con = mysqli_connect("localhost", "root", "root", "xiaozhu");
mysqli_set_charset($con, "utf8");
$sql = "SELECT * FROM tianjia ";
$result = mysqli_query($con, $sql);
if ($result) {
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['lingx']}</td>
                            <td>{$row['danj']}</td>
                            <td>{$row['fanhao']}</td>
                            <td>{$row['js']}</td>
 <td><input type='hidden' name='name' value='{$row['name']}'>
                     <input type='hidden' name='lingx' value='{$row['lingx']}'>
                    <input type='hidden' name='danj' value='{$row['danj']}'>
                    <input type='hidden' name='fanhao' value='{$row['fanhao']}'>
                    <input type='hidden' name='js' value='{$row['js']}'>
                    <input name='c' type='submit' value='确定订阅' class='button1'>
               </td></tr>";
    } } ?>
    </table>
</form>
                <?php break; case 2:   {?>
            <h1 align="center">添加房号</h1>
            <hr>
            <div class="ctable">
                <form method="post" action="tianjia.php">
                    <table border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td><div align="right">酒店</div></td>
                            <td><input name="a" type="text" style="width: 300px;"></td>
                        </tr>
                        <tr>
                            <td><div align="right">单价</div></td>
                            <td><input name="b" type="text" style="width: 300px;"></td>
                        </tr>
                        <tr>
                            <td><div align="right">房号</div></td>
                            <td><input name="c" type="text" style="width: 300px;"></td>
                        </tr>
                        <tr>
                            <td><div align="right">房型</div></td>
                            <td>
                                <select name="d" style="width: 300px;">
                                    <option value="大床房">大床房</option>
                                    <option value="双人房">双人房</option>
                                    <option value="总统房">总统房</option>
                                    <option value="情侣房">情侣房</option>
                                    <option value="亲子房">亲子房</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td><div align="right">描述</div></td>
                            <td>
                                <textarea id="story" name="f" rows="10" style="width: 300px;"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="tijiao" value="添加">
                                <input type="reset" name="chongzhi" />
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
    <div class="footer">@朱宝飞 22012100337--
        <?php
        echo "姓名:".$_SESSION["user"]."; 身份:管理员";
break;
        ?></div>
</div>

<script language="javascript">
    function check(form){
        if(form.roomnom.value==""){
            alert("请输入房号");form.roomnom.focus();
            return false;
        }
        if(form.floor.value==""){
            alert("请输入楼层");form.floor.focus();
            return false;
        }
        if(form.roomstyle.value==""){
            alert("请选择房型");form.roomstyle.focus();
            return false;
        }
        if(form.description.value==""){
            alert("请输入房间描述");form.description.focus();
            return false;
        }
        form.submit();
    }
</script>
<?php } default:?>
                            <h3><<<----请选择你的操作!</h3>
                            <?php
                }
                mysqli_close($con);
                ?>

        </div>

</body>
</html>