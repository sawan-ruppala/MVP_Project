<?php
session_start();
include "db.php";


//if the user has not signed in yet
// will take them to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$driver_id = $_SESSION["user_id"];

//https://www.w3schools.com/sql/sql_join_inner.asp
//https://stackoverflow.com/a/31634253


//selects every booking that belonged to a user
//uses a join between the driveway id in booking table
//and the id in the driveway table
$stmt = $conn->prepare("

    SELECT book.*, drive.title
    FROM booking book
    INNER JOIN driveways drive ON book.driveway_id = drive.id
    WHERE drive.owner_id = ?
    ORDER BY book.start_time DESC


");


$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();

//calculates total earnings by adding it each to total
$earning=0;

while ($money = $result->fetch_assoc()) {
    $earning += $money["total_cost"];
}

//https://www.sitepoint.com/community/t/reset-a-query/343505/4
//restarts the search of the result so it loops back to beginning
$result->data_seek(0);

//https://stackoverflow.com/questions/3404699/how-to-get-am-pm-from-a-datetime-in-php
//https://stackoverflow.com/questions/44105427/how-to-display-date-as-day-month-year
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Earnings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="min-h-screen bg-gray-100 py-10 px-4">
        <div class="text-2xl font-bold text-center text-black mb-2">My Earnings</div>
        <div class="text-center text-lg text-slate-700 mb-8">
            Total: $<?php echo number_format($earning, 2); ?>
        </div>

        <table class="w-full mx-auto max-w-4xl bg-white border border-gray-200">
            <thead>
                <tr class="bg-slate-500 text-white">
                    <th class="border  px-4 py-2">Driveway</th>
                    <th class="border  px-4 py-2">Plate</th>
                    <th class="border  px-4 py-2">Start</th>
                    <th class="border  px-4 py-2">End</th>
                    <th class="border  px-4 py-2">Hourly Rate</th>
                    <th class="border  px-4 py-2">Total</th>
                    <th class="border  px-4 py-2">Options</th>
                </tr>
            </thead>
            <tbody>
               
                <?php while ($drive = $result->fetch_assoc()): ?>


                    
                    <tr class="border">
                        <td class="border  px-4 py-2"><?php echo ($drive["title"]); ?></td>
                        <td class="border  px-4 py-2"><?php echo ($drive["plate"]); ?></td>


                        <td class="border  px-4 py-2"><?php echo date("jS F Y, g:i A", strtotime($drive["start_time"])); ?></td>

                        <td class="border  px-4 py-2"><?php echo date("jS F Y, g:i A", strtotime($drive["end_time"])); ?></td>


                        <td class="border  px-4 py-2">$<?php echo number_format($drive["hourly_rate"], 2); ?></td>
                        <td class="border  px-4 py-2">$<?php echo number_format($drive["total_cost"], 2); ?></td>

                        <td class="border  px-4 py-2">
                    
                        <form method="POST" action="support.php">
                                    <input type="hidden" name="id" value="<?php echo (int) $drive["id"]; ?>">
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