
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    //tailwindcss cdn for styling
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">
        <h2 class="text-2xl font-bold text-center text-black mb-1">Register</h2>

        <form method="POST" class="space-y-4">

            <div class="flex gap-3">
                <div class="w-1/2">
                    <label for="first_name" class="block text-xs text-gray-500 uppercase mb-1">First Name</label>
                    <input type="text" id="first_name" name="first_name" required
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
                </div>

                <div class="w-1/2">
                    <label for="last_name" class="block text-xs text-gray-500 uppercase mb-1">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
                </div>
            </div>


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


            <div>
                <label for="confirm_password" class="block text-xs text-gray-500 uppercase mb-1">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required
                    class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
            </div>


            <button type="submit"
                class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800">
                Register
            </button>

        </form>


    </div>
</body>
</html>
