<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>酒店预订系统</title>
<link rel="stylesheet" type="text/css" href="home.css">
</head>

<body>
<div class="mainpage">
<h2 class="header">酒店预订系统</h2>
<div class="mainbody">
  <form name="loginform" id="loginform" method="post" action="verification.php">    
	<table border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td></td>
		<td></td>
	  </tr>
	  <tr>
		<td><div align="right">用户名</div></td>
		<td><input name="user" type="text" id="user" size=30></td>
	  </tr>
	  <tr>
		<td><div align="right">密&nbsp;&nbsp;&nbsp;码</div></td>
		<td><input name="pwd" type="password" id="pwd" size=30></td>
	  </tr>
	  <tr>
		<td></td>
		<td>
			<input type="button" name="tijiao" value="登录" onClick="return check(form);">
			<input type="reset" name="chongzhi" />
		</td>
	  </tr>
	</table>
  </form>
</div>
<div class="footer">@朱宝飞22012100337</div>
</div>
</body>
<script language="javascript">
	function check(form){
		if(form.user.value==""){
			alert("请输入用户名");form.user.focus();
			return false;
		}
		if(form.pwd.value==""){
			alert("请输入密码");form.pwd.focus();
			return false;
		}
		form.submit();
	}
</script>

</html>