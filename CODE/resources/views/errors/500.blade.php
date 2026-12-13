{{--
    Week 7 review: shown when APP_DEBUG=false and something breaks on the server.
    Plain HTML on purpose: no layout, no database, no session, so this page still works
    when the database or a view composer is the thing that failed.
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 · Lỗi hệ thống | VoltCart</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, sans-serif; background: #f4f8fc; color: #10233f; }
        main { max-width: 480px; padding: 32px; text-align: center; }
        h1 { font-size: 28px; margin: 0 0 12px; }
        p { line-height: 1.6; color: #44546a; }
        a { display: inline-block; margin-top: 16px; padding: 12px 22px; border-radius: 10px; background: #0756c4; color: #fff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <main>
        <h1>Đã có lỗi xảy ra</h1>
        <p>Hệ thống đang gặp sự cố. Đơn hàng và giỏ hàng của bạn không bị ảnh hưởng. Vui lòng thử lại sau ít phút.</p>
        <a href="/">Về trang chủ</a>
    </main>
</body>
</html>
