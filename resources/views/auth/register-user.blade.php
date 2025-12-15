<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md rounded-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-semibold mb-6 text-center">User Registration</h1>
        <form method="POST" action="{{ route('register', ['role' => 'user']) }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-medium" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                 class="w-full px-3 py-2 border rounded @error('name') border-red-500 @enderror" />
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium" for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                 class="w-full px-3 py-2 border rounded @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium" for="password">Password</label>
                <input type="password" name="password" id="password" required
                 class="w-full px-3 py-2 border rounded @error('password') border-red-500 @enderror" />
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1 font-medium" for="password_confirmation">Confirm the Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                 class="w-full px-3 py-2 border rounded" />
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Register</button>

            <p class="mt-4 text-center">
                Already have an account?<a href="{{ route('login.show', ['role' => 'user']) }}" class="text-blue-600 hover:underline">Login here</a>
            </p>
        </form>
    </div>
</body>
</html>
