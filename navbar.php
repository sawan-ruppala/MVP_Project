
<?

//https://www.php.net/manual/en/function.date-default-timezone-set.php
date_default_timezone_set('America/Vancouver');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<nav class="bg-white border-b border-gray-200">

    <!-- //max w - 6xl ensures that its the max width of the page at all times    -->
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">

        <a href="map.php" class="flex items-center gap-2">
            <div class="bg-black text-white text-lg font-bold px-2 py-1 rounded">MVP</div>
        </a>




        <div class="flex items-center gap-1">
            <a href="map.php" class="text-sm px-3 py-2 text-gray-500 hover:text-black">Search Driveways</a>
            <a href="my_driveway.php" class="text-sm px-3 py-2 text-gray-500 hover:text-black">My Driveways</a>
            <a href="my_bookings.php" class="text-sm px-3 py-2 text-gray-500 hover:text-black">My Bookings</a>
            <a href="my_earning.php" class="text-sm px-3 py-2 text-gray-500 hover:text-black">My Earnings</a>
        </div>



        
       

        <?php if (isset($_SESSION["user_id"])) { ?>

            <div>
                <a href="logout.php" class="px-4 py-2 text-sm bg-black text-white rounded-md hover:bg-gray-800">
                    Log out
                </a>
            </div>


        <?php } ?>

        <!-- if user hasnt even signed in yet, redirects them login page -->
        <?php if (!isset($_SESSION["user_id"])) { ?>

            <div>
                <a href="login.php" class="px-4 py-2 text-sm bg-black text-white rounded-md hover:bg-gray-800">
                    Log in
                </a>
            </div>


        <?php } ?>

    </div>


</nav>