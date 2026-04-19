<?php

$flag = "NBUCTF{Cookie_is_easy}";

// 只要不是 POST，就给教学提示
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Step 2</title>
    </head>
    <body>
        <h1>Step 2</h1>
        <p>你已经学会用 GET 参数了。</p>
        <p>GET 请求一定万能吗？试想一下这个场景，现在你要提交敏感信息，比如密码。</p>
        <p>请用 <strong>POST 请求</strong> 访问本页面，并提交字段 <code>password</code>。</p>
        <p>建议使用 BurpSuite 抓包修改并重放请求。</p>
    </body>
    </html>
    <?php
    exit;
}

$password = $_POST['password'] ?? '';

header('Content-Type: application/json; charset=utf-8');

if ($password === 'ctf_training_pass') {
    echo json_encode([
        "status" => "ok",
        "msg"    => "good job",
        "flag"   => "$flag"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "msg"    => "password wrong"
    ]);
}
