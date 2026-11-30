<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>welcome</title>
  <style>
    body { font-family: sans-serif; background:#0b1220; color:#e8eefc; margin:0; padding:32px; }
    .card { max-width:720px; margin:auto; background:#121a2b; padding:24px; border-radius:16px; }
    code { color:#7dd3fc; }
  </style>
</head>
<body>
  <div class="card">
    <h1>welcome</h1>
    <p>This PHP project is served by Runix on Android.</p>
    <p>PHP <?= PHP_VERSION ?> · <?= PHP_OS ?></p>
    <p>Document root: <code><?= htmlspecialchars(__DIR__) ?></code></p>
  </div>
</body>
</html>