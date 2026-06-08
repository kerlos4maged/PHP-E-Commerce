<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .btn { background: #f06623; color: white; padding: 10px 20px;
               text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Hello, {{ $userName }}! 👋</h1>
    <p>{{ $body }}</p>
    <p><a class="btn" href="#">Get Started</a></p>
    <hr>
    <small>You're receiving this because you signed up.</small>
</body>
</html>
