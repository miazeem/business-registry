<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md text-center">
        <h1 class="text-2xl font-bold mb-4">
            Welcome, {{ auth()->check() ? auth()->user()->name : 'Guest' }}
        </h1>

        <p class="mb-6 text-gray-600">You are now logged in.</p>

        <a 
            href="/logout" 
            class="inline-block bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-lg transition-colors"
        >
            Logout
        </a>
    </div>

</body>
</html>
