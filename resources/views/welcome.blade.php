<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Luna Bot</title>
    <link rel="stylesheet" href="{{ asset('css/lunabot.css') }}?v={{ filemtime(public_path('css/lunabot.css')) }}">
</head>
<body class="kb-landing">
    <span class="kb-brand"><i>L</i>Luna Bot</span>
    <a class="kb-btn is-primary" href="{{ url('/admin') }}">Open the admin panel</a>
</body>
</html>
