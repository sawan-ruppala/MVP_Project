<?php

//basic importation
session_start();
include "db.php";           

//user authentication/ access level check
require "admincheck.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $action = $_POST["action"];



    //if user selected approve and checks if 
    if ($action == "resolved") {
        
        $id = (int) $_POST["id"];
        $stmt = $conn->prepare("UPDATE report SET resolved = 'Resolved' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    $error = "";

    // Redirect so refreshing doesn't repeat the action
    $_SESSION["error"] = $error;
    header("Location: reportmanagement.php");
    exit;
}


// Load all applications from id from first to last submitted
$stmt = $conn->prepare("SELECT * FROM report ORDER BY id ASC");
$stmt->execute();
$apps = $stmt->get_result();


// Show the flash error after redirect
//note for sawan: prevents glitches
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Management - MetroVanPark</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<?php include "adminnavbar.php"; ?>

<main class="p-6">
    <div class="text-xl font-semibold">Applications</div>

    <?php if ($error != ""): ?>

    <p class="my-4 p-3 bg-blue-50 text-blue-800 rounded text-sm"><?php echo htmlspecialchars($error) ?></p>

    <?php endif; ?>

    <table class="w-full bg-white border text-sm text-left mt-5">
        
    <tr class="bg-gray-100 text-xs uppercase">
            <th class="p-3">Booking ID</th>
            <th class="p-3">User ID Submission</th>
            <th class="p-3">Title</th>
            <th class="p-3">Description of Event</th>
            <th class="p-3">See Image</th>

            <th class="p-3">Actions</th>
        
    </tr>

        <?php while ($applic = $apps->fetch_assoc()): ?>


        <tr class="border-t">
            <td class="p-3"><?php echo $applic["booking_id"] ?></td>
            <td class="p-3"><?php echo $applic["user_id"] ?></td>
            <td class="p-3"><?php echo $applic["title"] ?></td>
            <td class="p-3"><?php echo $applic["description"] ?></td>
            <td> 
                
            <a target="_blank" href="problem/<?php echo $applic["problem"]; ?>" class="bg-gray-600 hover:bg-blue-700 text-white px-3 py-2 rounded">See Image of Issue</a>
       
        </td>
            <td class="p-3 flex gap-2">



          <?php if($applic["resolved"] == "Needs Support"): ?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $applic["id"] ?>">
                    <button name="action" value="resolved" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">Mark as Resolved</button>
                </form>

            <?php else: ?>

                <div class="text-green-500 font-bold px-3 py-2">Resolved</div>

            <?php endif; ?>
            </td>
        </tr>


        <?php endwhile; ?>
    </table>
</main>
</body>
</html>