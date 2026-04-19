<?php
if (!isset($_GET['id'])) {
    // 没有 id 参数时给提示
    ?>
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Step 1</title>
    </head>
    <body>
        <h1>Step 1</h1>
        <p>你已经从Cookie拿到了下一步的 URL，现在需要用 GET 请求附带参数访问它。</p>
        <p>提示：请用 GET 参数访问本页面，例如：<code>?id=123</code></p>
    </body>
    </html>
    <?php
    exit;
}

// 有 id 参数就进入下一步
$id = $_GET['id'];
header("Location: /step2.php?id=" . urlencode($id));
exit;
