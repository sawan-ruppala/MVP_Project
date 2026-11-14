<?php

//Sawan Notes:
//Used to remove errors from showing on the page
error_reporting(0);
ini_set("display_errors", 0);

//starts session
session_start();
include "db.php";

//blank variable storing any errors after registration like invalid email or wrong password
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    //gets the information from the user
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    //filter_var checks if the email is valid, if not it will return an error
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    }

    //checks if both passwords in the two input fields match
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }

    
    else {
        
        //checks if the email is already exists in the mvp_db database
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        //if the email exists, it would return one row
        //aka the email exists in the database row and can't be used to register again
        if ($result->num_rows > 0) {
            $error = "That email is already registered.";
        }


        //creates the new user part
        else {
          
        //hashes the password so it is not stored as plain text
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            //saves the new user
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);
            $stmt->execute();

            //sends them to login after creating the account
            header("Location: login.php");
            exit();
        }
    }
}
?>

  <!-- //boilerplate code  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
<?php include "navbar.php"; ?>

<div class="flex items-center justify-center min-h-screen bg-gray-100">


    <div class="w-full max-w-md bg-white p-8 border border-gray-200 rounded-xl">
        <div class="text-2xl font-bold text-center text-black mb-12">Register</div>

  <!-- https://stackoverflow.com/questions/1100354/how-can-i-echo-html-in-php -->
<?php if($error != "") { ?>
    <p class="text-red-500 text-sm mb-4"><?php echo $error ?></p>
<?php } ?>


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

        <br>
<a class="mt-4 pt-8 text-slate-500 hover:text-slate-700 hover:underline" href="login.php">Already a user? Click here.</a>
    </div>
</div>

</body>

</html>
