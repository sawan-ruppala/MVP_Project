
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">
        <h2 class="text-2xl font-bold text-center text-black mb-1">Login</h2>
        <p class="text-sm text-center text-gray-500 mb-6">Welcome back to MVP</p>

        <form method="POST" class="space-y-4">

            <div>
                <label for="email" class="block text-xs text-gray-500 uppercase mb-1">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
            </div>


            <div>
                <label for="password" class="block text-xs text-gray-500 uppercase mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
            </div>


            <button type="submit"
                class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800">
                Login
            </button>

        </form>

    </div>
</body>
</html>
