<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold">Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Logout</button>
        </form>
    </header>

    <main class="max-w-4xl mx-auto mt-10 p-4 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Welcome, {{ auth()->user()->name }}!</h2>
        <p class="mb-4">You are logged in as a <strong>{{ ucfirst(auth()->user()->role) }}</strong>.</p>

        <!-- Additional dashboard content can be added here -->

    </main>
</body>
</html>
