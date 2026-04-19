<?php
$next_url = "/step1.php";

//base64 编码
$next_url_base64 = base64_encode($next_url);

// 设置一个 Cookie，里面放下一步的 URL
setcookie("next", $next_url_base64, time() + 3600, "/");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cookie Challenge</title>
</head>
<body>
    <h1>你还记得 Cookie 是什么吗？</h1>
    <p>按 F12 打开开发者工具，看看浏览器里有什么线索。</p>
</body>
</html>
