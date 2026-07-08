<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Bloqueado</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="text-center max-w-md mx-auto p-8">
        <div class="text-6xl mb-6">🔒</div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Sistema Bloqueado</h1>
        <p class="text-lg text-gray-600 mb-6">
            {{ $negocio?->mensaje_bloqueo ?? 'Sistema en mantenimiento. Contacte al administrador.' }}
        </p>
        <p class="text-sm text-gray-400 mb-8">
            Si ya realizó el pago, espere unos minutos o contacte a soporte.
        </p>
        <a href="/master" class="text-sm text-gray-500 hover:text-gray-700 underline">
            Acceso Master →
        </a>
    </div>
</body>
</html>
