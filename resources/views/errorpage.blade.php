<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - 404</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white flex flex-col justify-center items-center min-h-screen text-center">
    <h1 class="text-9xl font-extrabold text-blue-500">404</h1>
    <p class="text-2xl mt-4">Oops! The page you’re looking for doesn’t exist.</p>
    <a href="{{ url('/') }}" class="mt-8 px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold">
        Go Back Home
    </a>
</body>
</html>
