<?php

session_start();
include "db.php";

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
  <div class="text-2xl font-bold text-center text-black mb-8">My Driveways</div>
  <a class="text-slate-500 text-center hover:text-slate-700 hover:underline" href="apply_1.php">Submit a Driveway? Click here.</a>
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
                                        <form method="POST" action="edit.php">

                                          <input class="bg-green-500 md-4 pd-4 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Edit">
                                        </form>

                                        <?php if ($driveways["status"] === "open"): ?>
                                
                                            <form method="POST" action="toggle.php">
                                   
                                            <input type="hidden" name="id" value="<?php echo (int) $driveways["id"]; ?>">
                                  
                                   
                                            <input type="hidden" name="status" value="closed">
                                  
                                    
                                            <input class="bg-slate-500 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded"
                                        type="submit" value="Set Closed">
                                         </form>
                           
                                    <?php endif; ?>

                            <?php if ($driveways["status"] === "closed"): ?>
                                 <form method="POST" action="toggle.php">

                                <input type="hidden" name="id" value="<?php echo (int) $driveways["id"]; ?>">

                                <input type="hidden" name="status" value="open">

                                <input class="bg-slate-500 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded"
                                        type="submit" value="Set Open">
                                </form>
                                
                            <?php endif; ?>


                                        <form method="POST" action="delete.php">

                                          <input class="mt-4 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Delete">
                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>
                    </table>

            </div>

</body>

</html>