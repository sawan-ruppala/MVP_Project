<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //gets the information from the user
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    //looks for the user with that email
    $stmt = $conn->prepare("SELECT id, first_name, password, access FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();


    $user_info = $stmt->get_result();

    //returns the users info as an object
    $user = $user_info->fetch_assoc();

    //checks the user exists and the password matches the hash in the db
    if ($user && password_verify($password, $user["password"])) {

            //stores the user's information while logged in
            $_SESSION["user_id"] = $user["id"];

            //redirects the user based on their access
            if ($user["access"] == "admin") {
            header("Location: usermanagement.php");

            } else {

            header("Location: map.php");
            }

            exit();

        } else {
        $error = "Wrong email or password.";
        }
    }
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>


    <body>


        <?php include "navbar.php"; ?>

    <div class="flex items-center justify-center min-h-screen bg-gray-100">

        <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">
            <div class="text-2xl font-bold text-center text-black mb-1">Login</div>
            <p class="text-sm text-center text-gray-500 mb-6">Welcome back</p>


                        <?php if ($error != "") { ?>
                <p class="text-red-500 text-sm mb-4"><?php echo $error ?></p>
                        <?php } ?>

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


                <button type="submit" class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800">
                    Login
                </button>

            </form>
            
            <br>
            <a class="text-slate-500 hover:text-slate-700 hover:underline" href="register.php">Don't have an account?
                Click here.</a>

        </div>
    </div>
</body>

</html>