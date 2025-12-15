<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vendor Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-500 via-pink-500 to-yellow-400 p-6">

    <div class="bg-white/90 backdrop-blur-md shadow-2xl rounded-2xl p-8 max-w-md w-full border border-white/50">

        <h1 class="text-3xl font-bold mb-6 text-center text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">
            Vendor Registration
        </h1>

        @if(session('success'))
        <div class="mb-4 p-3 bg-green-300 text-green-900 rounded-lg shadow">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 p-3 bg-red-300 text-red-900 rounded-lg shadow">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('register.perform', ['role' => 'vendor']) }}">
            @csrf

            @if ($errors->any())
            <div class="mb-4 p-3 bg-red-300 text-red-900 rounded-lg shadow">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Input fields -->
            <div class="mb-4">
                <label class="block mb-1 font-medium text-purple-700" for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 @error('full_name') border-red-500 @enderror" />
                @error('full_name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-purple-700" for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-pink-500 @error('phone') border-red-500 @enderror" />
                @error('phone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-purple-700" for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-pink-500 @error('email') border-red-500 @enderror" />
                @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-purple-700" for="password">Password</label>
                <input type="password" name="password" id="password" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-yellow-500 @error('password') border-red-500 @enderror" />
                @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1 font-medium text-purple-700" for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-green-500" />
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-medium text-purple-700" for="address">Address</label>
                <textarea name="address" id="address" required
                class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-2 rounded-lg text-white font-semibold bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 shadow-lg transition">
                Register
            </button>

            <p class="mt-4 text-center text-purple-800">
                Already have an account?
                <a href="{{ route('login', ['role' => 'vendor']) }}" class="font-semibold text-pink-700 hover:underline">
                    Login here
                </a>
            </p>
        </form>
    </div>

</body>
</html>
