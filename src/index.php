<?php
// Generar nonce por request
$nonce = base64_encode(random_bytes(16));

// Enviar CSP con el mismo nonce
header(
    "Content-Security-Policy: " .
    "default-src 'self'; " .
    "script-src 'self' 'nonce-$nonce'; " .
    "style-src 'self' 'nonce-$nonce'; " .
    "img-src 'self' data:;"
);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>POC CSP Nonce</title>

  <!-- Ajustado a tu ruta real -->
  <base href="/poc-csp/">

  <!-- Estilo inline protegido con nonce -->
  <style nonce="<?= htmlspecialchars($nonce, ENT_QUOTES) ?>">
    body {
      background-color: #f0f0f0;
      border: 5px solid green;
      font-family: sans-serif;
    }
  </style>

</head>
<body>

  <h2>POC CSP con nonce</h2>

  <!-- MUY importante: ngCspNonce con mayúsculas correctas -->
  <app-root ngCspNonce="<?= htmlspecialchars($nonce, ENT_QUOTES) ?>"></app-root>

  <!-- Script inline protegido con nonce -->
  <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES) ?>">
    console.log("¡Script inline ejecutado con nonce válido!");
  </script>

  <!-- Bundles de Angular (ajusta los nombres a los tuyos reales) -->
  <script src="polyfills-B6TNHZQ6.js"
          type="module"
          nonce="<?= htmlspecialchars($nonce, ENT_QUOTES) ?>"></script>

  <script src="main-XAC47CYN.js"
          type="module"
          nonce="<?= htmlspecialchars($nonce, ENT_QUOTES) ?>"></script>

</body>
</html>
