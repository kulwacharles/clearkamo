<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@txt('notfound_title') | @txt('site_name')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/modern.css') }}?v={{ @filemtime(public_path('assets/css/modern.css')) }}">
</head>
<body style="margin:0;background:#020618;font-family:system-ui,sans-serif">
    <main class="ckm" style="min-height:100vh;display:grid;place-content:center;text-align:center;padding:24px">
        <h1>@txt('notfound_title')</h1>
        <p class="ckm-sub">@txt('notfound_text')</p>
        <p><a class="ckm-btn" href="/">@txt('notfound_button')</a></p>
    </main>
</body>
</html>
