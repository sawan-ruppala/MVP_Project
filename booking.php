<?php

//for html code down below
//https://www.php.net/manual/en/function.number-format.php

session_start();
include "db.php";

$error = "";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_POST["name"])) {
    header("Location: map.php");
    exit();
}

//gets info from map.php, and user_id
$driveway_id = (int) $_POST["name"];
$driver_id = (int) $_SESSION["user_id"];

//selects all info
$stmt = $conn->prepare("SELECT * FROM driveways WHERE id = ?");
$stmt->bind_param("i", $driveway_id);
$stmt->execute();
$driveway = $stmt->get_result()->fetch_assoc();

// check if the driveway exists and is open
if (!$driveway || $driveway["status"] !== "open") {
    $error = "driveway not available.";
}

// handle the booking only when the form fields were sent
//added isset book_date because it weirdly handles crashes
if ($error == "" && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["book_date"])) {

    //added the ?? to avoid crashes
    $book_date = $_POST["book_date"];
    $book_time = $_POST["book_time"] ?? "";
    $hours = (int) ($_POST["book_end_time"] ?? 0);
    $plate = trim($_POST["vehicle_info"] ?? "");


    //additional validation, got a ton of crashes
    if ($hours < 1 || $hours > 8 || $plate == "" || $book_date == "" || $book_time == "") {
        $error = "Invalid booking details.";
    }

    if ($error === "") {
        //https://www.php.net/manual/en/function.date-create.php
        //https://www.w3schools.com/php/func_date_date_create.asp
        $start = date_create("$book_date $book_time");
        $end = date_create("$book_date $book_time");

        //https://www.w3schools.com/php/func_date_modify.asp
        //adds the hours to end time, so if you book 2 hours, it adds 2 hours to the end time
        date_modify($end, "+$hours hours");

        //https://www.php.net/manual/en/datetime.format.php
        //formats it with year month date, then hour minute seconds
        $start_time = date_format($start, "Y-m-d H:i:s");
        $end_time = date_format($end, "Y-m-d H:i:s");

        //if start time bigger than end time
        if ($start_time >= $end_time) {
            $error = "Invalid time range.";
        }


        if($start < date_create()) {
            $error = "Cannot book in past.";
        }

        //if no errors found
        if($error == ""){

        $hourly_rate = (float) $driveway["hourly_cost"];
        $total_cost = $hourly_rate * $hours;

        // check for overlapping bookings on this driveway
        //aka the time range
        $stmt = $conn->prepare(
            "SELECT id FROM booking
             WHERE driveway_id = ?
               AND start_time < ?
               AND end_time > ?"
        );
        $stmt->bind_param("iss", $driveway_id, $end_time, $start_time);
        $stmt->execute();

        //gets the number of rows returned aka a result
        $overlap= $stmt->get_result()->num_rows;

        //if a row exists aka a result occured from sql request
        //means overlap time happened
        if ($overlap > 0) {
            $error = "Driveway already booked for the selected time range.";
        }

        }
    }

    if ($error == "") {
        // insert the booking
        $stmt = $conn->prepare(
            "INSERT INTO booking (driveway_id, driver_id, plate, start_time, end_time, hourly_rate, total_cost)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iisssdd", $driveway_id, $driver_id, $plate, $start_time, $end_time, $hourly_rate, $total_cost);
        $stmt->execute();

        header("Location: my_bookings.php");
        exit();
    }
}


//https://www.php.net/manual/en/function.date-default-timezone-set.php
date_default_timezone_set('America/Vancouver');

//curent date
$now = date('Y-m-d');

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
                <div class="text-xs text-gray-500 uppercase">Driveway ID: <?php echo $driveway_id; ?></div>
                <div class="text-2xl font-bold text-black mt-2 pt-2">Book Driveway</div>
                <div class="text-sm text-gray-500"><?php echo $driveway["address"]; ?></div>
            </div>

            <?php if ($error !== ""): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $error; ?>
                </div>

            <?php endif; ?>


            <div class="flex justify-center gap-6">


                <div class="bg-white border border-gray-500 p-6 w-3/5">
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="name" value="<?php echo $driveway_id; ?>">


                        <div class="font-bold">Enter Date & Time</div>

                        <div class="flex flex-col space-y-4">
                            <label>Select Date</label>
                            <input type="date" name="book_date" id="book_date" min="<?php echo $now ?>"
                                class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500" required>

                            <label class="mt-4">Select Start Time</label>
                            <input type="time" name="book_time" id="book_time"
                                class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500" required>

                            <label class="mt-4">Select Driveway Duration</label>
                            <select name="book_end_time" class="w-1/2 px-2 py-2 bg-gray-100 border border-gray-500 mb-4"
                                required>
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
                        src="driveway_pics/<?php echo htmlspecialchars($driveway['image']); ?>" alt="Driveway photo">


                    <div class="font-bold">Driveway Information</div>

                    <div class="text-sm text-black">Driveway ID: <?php echo $driveway["id"]; ?></div>
                    <div class="text-sm text-black">Postal Code: <?php echo $driveway["postal"]; ?></div>
                    <div class="text-sm text-black">Hourly Rate:
                        <?php echo "$" . number_format($driveway["hourly_cost"], 2); ?></div>


                </div>

            </div>



        </div>

</body>

</html>