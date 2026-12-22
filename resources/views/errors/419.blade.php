<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Session Expired</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-navy-50 text-navy-900 min-h-screen flex items-center justify-center p-6">
<div class="max-w-md text-center">
    <p class="text-6xl font-bold text-navy-800">419</p>
    <h1 class="mt-4 text-2xl font-bold text-navy-900">Session expired</h1>
    <p class="mt-2 text-navy-600">Your session has expired. Please refresh and try again.</p>
    <a href="{{ url('/') }}" class="mt-6 inline-block bg-navy-800 hover:bg-navy-900 text-white font-semibold text-sm px-6 py-2.5 rounded-lg">Go Home</a>
</div>
</body>
</html>