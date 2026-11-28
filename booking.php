<?php

session_start();
include "db.php";

//if user didnt select a driveway. 
if (!isset($_POST["name"])) {
    header("Location: map.php");
    exit();
}

// if user didnt login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

//i have to save this as int, crashes when i tested inseerting into booking table
$driveway_id = (int) $_POST["name"];
$driver_id = (int) $_SESSION["user_id"];

//get the driveway info from the database
$stmt = $conn->prepare("SELECT * FROM driveways WHERE id = ?");
$stmt->bind_param("i", $driveway_id);
$stmt->execute();
$driveway = $stmt->get_result()->fetch_assoc();

//if driveway diesbt exist
if (!$driveway) {
    header("Location: map.php");
    exit();
}

if ($driveway['status'] = "closed") {
    echo "Driveway is closed";
    header("Location: map.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$book_date   = $_POST["book_date"];
$book_time   = $_POST["book_time"];
$hours       = (int) ($_POST["book_end_time"]);
$plate       = trim($_POST["vehicle_info"]);

if ($driveway_id <= 0 || $hours < 1 || $hours > 8 || $plate === "" || $book_date === "" || $book_time === "") {
    echo "Invalid booking details.";
    die();
}

#https://www.php.net/manual/en/datetime.modify.php
$start = new DateTime("$book_date $book_time");


}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>



<body>


    <?php include "navbar.php"; ?>

    <div class="min-h-screen bg-gray-100 py-10 px-4">
        <div class="max-w-4xl justify-center mx-auto">

            <a class="text-sm text-gray-500 hover:text-black" href="map.php">← Back to Map.PHP</a>

            <div class="mt-4 mb-6">
                <div class="text-xs text-gray-500 uppercase">Driveway ID: <?php echo $_POST["name"]; ?></div>
                <div class="text-2xl font-bold text-black mt-2 pt-2">Book Driveway</div>
                <div class="text-sm text-gray-500"><?php echo $driveway["address"]; ?></div>
            </div>


            <div class="flex justify-center gap-6">


            <div class="bg-white border border-gray-500 p-6 w-3/5">
                <form accept="" method="POST" class="space-y-4">


                    <div class="font-bold">Enter Date & Time</div>
                    
                    <div class="flex flex-col space-y-4">
                        <label class="">Select Date</label>
                        <input type="date" name="book_date" class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500"
                            required>

                        <label class="mt-4">Select Start Time</label>
                        <input type="time" name="book_time" class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500"
                            required>

                        <label class="mt-4">Select Driveway Duration</label>
                            <select name="book_end_time" class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500 mb-4" required>
                                <option value="1">1 hr</option>
                                <option value="2">2 hrs</option>
                                <option value="3">3 hrs</option>
                                <option value="4">4 hrs</option>
                                <option value="5">5 hrs</option>
                                <option value="6">6 hrs</option>
                                <option value="7">7 hrs</option>
                                <option value="8">8 hrs</option>
                            </select>


                            <br>
                        <div class="mt-4 font-bold">Vehicle Details</div>

                        <label class="mt-4">Enter Your Car Plate</label>
                        <input type="text" name="vehicle_info"
                            class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500" required>

                    </div>


                    <br>

                    <button type="submit"
                        class="w-1/2 bg-black text-white px-2 py-2 hover:bg-slate-600 hover:text-white border border-black">
                        Book Now
                        </button>

                </form>

            </div>

            
                <div class="bg-white border border-gray-500 p-6 w-2/5 h-1/4 space-y-4">
                
                <img class="h-48 w-96 object-contain"
                        src="driveway_pics/<?php echo $driveway['image']; ?>"
                        alt="Driveway photo">


                <div class="font-bold">Driveway Information</div>
                
                <div class="text-sm text-black">Driveway ID: <?php echo $driveway["id"]; ?></div>
                <div class="text-sm text-black">Postal Code: <?php echo $driveway["postal"];?></div>
                <div class="text-sm text-black">Hourly Rate: <?php echo "$" . number_format($driveway["hourly_cost"], 2); ?></div>


                </div>

        </div>



    </div>

</body>

</html>