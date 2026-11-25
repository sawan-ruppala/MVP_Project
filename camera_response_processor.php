<?php

function process_results($plate, $vehicle) {  // Also accepts null values

    if (isset($plate)) {       // Checks if plate value is null
        $userid = get_user_id($plate);
        if ($userid) {         // Checks if userid value is null
            create_booking($userid, $plate);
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

function get_user_id(string $plate) {                   // *** Placeholder funciton for getting userID from plate ***
    return 123;
}
function create_booking(int $userid, string $plate) {   // *** Placeholder function for creating booking from userID and plate ***
    echo "\nBooking created. UserID: $userid Plate: $plate";
}


?>