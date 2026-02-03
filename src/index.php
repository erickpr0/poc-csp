<?php
$nonce = $_SERVER['CSP_NONCE'] ?? '';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>POC CSP nonce</title>
</head>
<body>

<h2>POC mod_cspnonce</h2>

<p>Nonce recibido por PHP:</p>
<pre><?= htmlspecialchars($nonce) ?></pre>

<script nonce="<?= htmlspecialchars($nonce) ?>">
    console.log("OK: script con nonce ejecutado");
    document.body.insertAdjacentHTML(
        "beforeend",
        "<p>Script con nonce ejecutado</p>"
    );
</script>

<script>
    console.log("NO debería ejecutarse este script");
</script>

</body>
</html>
