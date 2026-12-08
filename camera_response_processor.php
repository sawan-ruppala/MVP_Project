<?php

function process_results($plate, $vehicle) {  // Also accepts null values

    if (isset($plate)) {       // Checks if plate value is null
        $driver_id = get_driver_id($plate);
        if ($driver_id) {         // Checks if userid value is null
            $driveway_id = 6;
            $hours = 1;
            $hourly_rate = 15;
            create_booking($driver_id, $plate, $driveway_id, $hours, $hourly_rate);
        }
        else {
            echo "\nPlate not registered";
        }
    }
    else if (isset($vehicle)) {   // Checks if vehicle was detected, based on vehicle type result from API
        echo "\nVehicle detected, but plate could not be read.";
    }
    else {
        echo "\nNo vehicle detected";
    }
}

function get_driver_id(string $plate) {                   // *** Placeholder funciton for getting userID from plate ***
    return 13;
}

function create_booking(int $driver_id, string $plate, int $driveway_id, int $hours, float $hourly_rate) {   // Function for creating booking
    // echo "\nBooking created. UserID: $userid Plate: $plate";

    $book_date = date('Y-m-d H:i:s', strtotime('-8 hours'));    
    $book_time = $book_date;

    $start = new DateTime();  // Creates DateTime object, not string
    $start->modify('-8 hours');
    $end = clone $start;
    $end->modify("+$hours hours");


    session_start();
    include "db.php";

    $error = "";

    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }

    //selects all info
    $stmt = $conn->prepare("SELECT * FROM driveways WHERE id = ?");
    $stmt->bind_param("i", $driveway_id);
    $stmt->execute();
    $driveway = $stmt->get_result()->fetch_assoc();

    // check if the driveway exists and is open
    if (!$driveway || $driveway["status"] !== "open") {
        $error = "driveway not available.";
    }

    //additional validation, got a ton of crashes
    if ($hours < 1 || $hours > 8 || $plate == "" || $book_date == "" || $book_time == "") {
        $error = "Invalid booking details.";
    }

    if ($error === "") {
        //https://www.php.net/manual/en/datetime.format.php
        //formats it with year month date, then hour minute seconds
        $start_time = date_format($start, "Y-m-d H:i:s");
        $end_time = date_format($end, "Y-m-d H:i:s");


        // if start time bigger than end time
        // if ($start_time >= $end_time) {
        //     $error = "Invalid time range.";
        // }

        // if($start < date_create()) {
        //     $error = "Cannot book in past.";
        // }

        //if no errors found
        if($error == ""){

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
        // if ($overlap > 0) {
        //     $error = "Driveway already booked for the selected time range.";
        // }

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

        // header("Location: my_bookings.php");
        // exit();
    }

    echo $error;

}


?>