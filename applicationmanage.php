<?php

//basic importation
session_start();
include "db.php";         
include "coordinate.php";  

//user authentication/ access level check
require "admincheck.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

//gets the id of the application
//gets the action of whether admin wants to approve or deny application
    $id = (int) $_POST["id"];
    $action = $_POST["action"];

    //selects all the application info
    $stmt = $conn->prepare("SELECT * FROM application WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $applic = $stmt->get_result()->fetch_assoc();




    //if user selected approve and checks if 
    if ($action == "approve" && $applic) {



    //converts the address and postal code into lat and long
        $location = appconvert($applic["address"], $applic["postal"]);


        //if the appconvert returns nothing or null or whatever.
        if ($applic["address"] == "" || $applic["postal"] == "" || $location == null) {

            $error = "Address no exist.";

        } 
        


        //all good from here
        else {

        //gets the lat and long from appconvert
            $long = $location[0];
            $lat  = $location[1];

            //inserts the application data into the driveway
            $stmt = $conn->prepare(


                "INSERT INTO driveways
                    (owner_id, title, description, address, postal, lat, `long`, hourly_cost, image, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')"


            );



            //ddd means double
            //s means string
            // i means integer
            $stmt->bind_param(


                "issssddds",
                $applic["owner_id"],

                $applic["title"],

                $applic["description"],

                $applic["address"],

                $applic["postal"],

                $lat,

                $long,

                $applic["hourly_cost"],

                $applic["image"]


            );

            //if the app was converted to driveway, now delete from application as its been approved
            if ($stmt->execute()) {


                $stmt = $conn->prepare("DELETE FROM application WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $error = "Approved.";


            } 
            
        }
    }



    if ($action == "deny") {
        $stmt = $conn->prepare("DELETE FROM application WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $error = "Denied and deleted.";


    }

    $error = "";

    // Redirect so refreshing doesn't repeat the action
    $_SESSION["error"] = $error;
    header("Location: applicationmanage.php");
    exit;
}


// Load all applications from id from first to last submitted
$stmt = $conn->prepare("SELECT * FROM application ORDER BY id ASC");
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
            <th class="p-3">ID</th>
            <th class="p-3">Owner</th>
            <th class="p-3">Title</th>
            <th class="p-3">Address</th>
            <th class="p-3">Postal</th>
            <th class="p-3">Cost</th>
            <th class="p-3">Actions</th>
        
    </tr>

        <?php while ($applic = $apps->fetch_assoc()): ?>


        <tr class="border-t">
            <td class="p-3"><?php echo $applic["id"] ?></td>
            <td class="p-3"><?php echo $applic["owner_id"] ?></td>
            <td class="p-3"><?php echo $applic["title"] ?></td>
            <td class="p-3"><?php echo $applic["address"] ?></td>
            <td class="p-3"><?php echo $applic["postal"] ?></td>
            <td class="p-3">$<?php echo $applic["hourly_cost"] ?></td>
            <td class="p-3 flex gap-2">


                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $applic["id"] ?>">
                    <button name="action" value="approve" class="bg-green-600 text-white px-3 py-2 rounded">Approve</button>
                </form>

                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $applic["id"] ?>">
                    <button name="action" value="deny" class="bg-red-600 text-white px-3 py-2 rounded">Deny</button>
                </form>

                <a target="_blank" href="ownership/<?php echo $applic["ownership"]; ?>" class="bg-yellow-600 text-white px-3 py-2 rounded">Download Report</a>
                <a target="_blank" href="driveway_pics/<?php echo $applic["image"]; ?>" class="bg-blue-600 text-white px-3 py-2 rounded">View Driveway</a>


            </td>
        </tr>


        <?php endwhile; ?>
    </table>
</main>
</body>
</html>