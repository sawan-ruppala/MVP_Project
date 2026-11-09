<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body>


    <?php include "navbar.php"; ?>

    <div class="flex flex-col items-center min-h-screen bg-gray-100">

        <div class="mt-16 text-left text-2xl font-bold text-black mb-1">Support</div>
          <p class="text-sm text-left text-gray-500 mb-6">Use this Form to Submit a Formal Complaint</p>

        <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">

            <form method="POST" class="space-y-4">

                <div>
                    <label for="title" class="block text-xs text-gray-500 uppercase mb-1">Title of Issue</label>
                    <input type="text" id="title" name="title" required
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md">
                </div>


                <div>
                    <label for="description" class="block text-xs text-gray-500 uppercase mb-1">Describe Issue</label>
                    <input type="text" id="description" name="description" required
                        class="w-full px-4 py-16 bg-gray-100 border border-gray-300 rounded-md">
                </div>

                <br>


                <button type="submit" class="w-full mt-4 bg-black text-white py-2 rounded-md hover:bg-gray-800">
                    Submit Report
                </button>

            </form>

        </div>
    </div>
</body>

</html>