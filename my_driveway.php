<?php

session_start();
include "db.php";

//if user hasnt signed in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}


//Delete driveway from db, db cascades changes but retains integrity of records
if (isset($_POST["delete_driveway"])) {

    $id = $_POST["delete_driveway_id"];

    $stmt = $conn->prepare("DELETE FROM driveways WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION["user_id"]);
    $stmt->execute();

    header("Location: my_driveway.php");
    exit();
}

//get the driveway info from the database
$stmt = $conn->prepare("SELECT * FROM driveways WHERE owner_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$driveway = $stmt->get_result()

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Driveways</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body>


    <?php include "navbar.php"; ?>

    <div class="min-h-screen bg-gray-100 py-10 px-4">
  <div class="text-center">
  <div class="text-2xl font-bold text-black mb-8">My Driveways</div>
  <a class="text-slate-500 hover:text-slate-700 hover:underline" href="apply_1.php">Want To Submit a Driveway? Click Here.</a>
</div>
  <br>
  <br>
  <table class="w-full mx-auto max-w-4xl bg-white border border-gray-200">
    <thead>
      <tr class="bg-slate-500 text-white">

                                <th class="border  px-4 py-2">Title</th>
                                <th class="border  px-4 py-2">Description</th>
                                <th class="border  px-4 py-2">Address</th>
                                <th class="border  px-4 py-2">Postal</th>
                                <th class="border  px-4 py-2">Hourly Cost</th>
                                <th class="border bg-blue-500 text-white px-4 py-2">Options</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            //copied the while loop statement style from
                            //stackoverflow.com/questions/51573338/
                        
                            while ($driveways = $driveway->fetch_assoc()): ?>

                                <tr class="border ">

                                    <td class="border  px-4 py-2"><?php echo $driveways["title"]; ?></td>
                                    <td class="border  px-4 py-2"><?php echo $driveways["description"]; ?></td>
                                    <td class="border  px-4 py-2"><?php echo $driveways["address"]; ?></td>
                                    <td class="border  px-4 py-2"><?php echo $driveways["postal"]; ?></td>
                                    <td class="border  px-4 py-2"><?php echo "$" . $driveways["hourly_cost"]; ?></td>



                                    <td class="border justify-between space-y-4  px-4 py-2 text-center">


                                        <?php if ($driveways["status"] === "open"): ?>
                                
                                            <form method="POST" action="toggle.php">
                                   
                                            <input type="hidden" name="id" value="<?php echo (int) $driveways["id"]; ?>">
                                   
                                            <input type="hidden" name="status" value="closed">
                                  
                                            <input class="bg-red-600 hover:bg-red-900 text-white font-bold py-2 px-4 rounded"
                                        type="submit" value="Set Closed">
                                         </form>
                           
                                    <?php endif; ?>

                                     <!-- Delete button -->
                                    <form method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this driveway this will remove all existing bookings and reports.');">

                                        <input type="hidden"
                                            name="delete_driveway_id"
                                            value="<?php echo (int) $driveways["id"]; ?>">

                                        <button type="submit"
                                                name="delete_driveway"
                                                class="bg-red-600 hover:bg-red-900 text-white font-bold py-2 px-4 rounded">
                                            Delete
                                        </button>
                                    </form>

                            <?php if ($driveways["status"] === "closed"): ?>
                                 <form method="POST" action="toggle.php">

                                <input type="hidden" name="id" value="<?php echo (int) $driveways["id"]; ?>">

                                <input type="hidden" name="status" value="open">

                                <input class="bg-green-600 hover:bg-green-900 text-white font-bold py-2 px-4 rounded"
                                        type="submit" value="Set Open">
                                </form>
                                
                            <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>
                    </table>

            </div>

</body>

</html>