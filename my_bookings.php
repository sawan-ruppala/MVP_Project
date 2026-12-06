<?php

//session starts
session_start();
include "db.php";

//https://www.php.net/manual/en/function.date-default-timezone-set.php
date_default_timezone_set('America/Vancouver');

//if user hasnt signed in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

//saves a variable with session id
$driver_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM booking WHERE driver_id = ? ORDER BY start_time DESC");

$stmt->bind_param("i", $driver_id);

$stmt->execute();

$bookings = $stmt->get_result();

//current time
$now = date_create("now");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body>


    <?php include "navbar.php"; ?>

    <div class="min-h-screen bg-gray-100 py-10 px-4">
        <div class="text-2xl font-bold text-center text-black mb-8">My Bookings</div>
        <table class="w-full mx-auto max-w-4xl bg-white border border-gray-200">
            <thead>
                <tr class="bg-slate-500 text-white">
                    <th class="border px-4 py-2">Plate</th>
                    <th class="border px-4 py-2">Start Time</th>
                    <th class="border px-4 py-2">End Time</th>
                    <th class="border px-4 py-2">Hourly Rate</th>
                    <th class="border px-4 py-2">Total Cost</th>
                    <th class="border bg-blue-500 text-white px-4 py-2">Options</th>
                </tr>
            </thead>
            <tbody>

                <?php while ($book = $bookings->fetch_assoc()): ?>
                    
                    <?php

                        //if user booked it by accident, they can quickly cancel especially
                        //if booking just started
                        $temp_cancel = date_create($book["created_at"]);

                        //https://stackoverflow.com/a/26132079
                        date_modify($temp_cancel, "+10 minutes");

                        //when the user supposed to be parked in driveway
                        $start = date_create($book["start_time"]);

                        //basically in $now < $temp_cancel || $now < $start
                        //if the user booked it before it starts, then they can cancel it
                        //if the user booked it like 5:59 and starts at 6:00, they can cancel it
                        //with a 10 minute cancel period

                    ?>

                    <tr class="border">

                        <td class="border px-4 py-2"><?php echo $book["plate"]; ?></td>
                        
                        <td class="border  px-4 py-2"><?php echo date("jS F Y, g:i A", strtotime($book["start_time"])); ?></td>

                        <td class="border  px-4 py-2"><?php echo date("jS F Y, g:i A", strtotime($book["end_time"])); ?></td>



                        <td class="border px-4 py-2"><?php echo "$" . number_format($book["hourly_rate"], 2); ?></td>
                        <td class="border px-4 py-2"><?php echo "$" . number_format($book["total_cost"], 2); ?></td>

                        <td class="border px-4 py-2 text-center">


                            <?php if ($now < $temp_cancel || $now < $start): ?>

                                <form method="POST" action="cancelbook.php">
                                    <input type="hidden" name="id" value="<?php echo (int) $book["id"]; ?>">
                                    <input class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Cancel">
                                </form>

                            <?php else: ?>

                                <div class="text-gray-500 text-sm">Cant cancel</div>

                            <?php endif; ?>

                            <br>

                            <form method="POST" action="support.php">
                                    <input type="hidden" name="id" value="<?php echo (int) $book["id"]; ?>">
                                    <input class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded" type="submit" value="Support">
                                </form>

                        </td>

                    </tr>

                <?php endwhile; ?>

            </tbody>
        </table>

    </div>

</body>

</html>