<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unauthorized - PKBM LMS + CBT</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white shadow-lg rounded-3xl p-10 text-center">
        <div class="text-5xl">🚫</div>
        <h1 class="mt-6 text-3xl font-semibold text-gray-900">Unauthorized</h1>
        <p class="mt-4 text-sm text-gray-600">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <div class="mt-8">
            <a href="{{ url()->previous() ?? route('login') }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition-colors">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
