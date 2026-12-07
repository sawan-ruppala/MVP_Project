<?php
session_start();
include "db.php";

//user authentication/ access level check
require "admincheck.php";


//Read search filters
$id = trim($_GET['id'] ?? '');
$driveway_id = trim($_GET['driveway_id'] ?? '');
$driver_id = trim($_GET['driver_id'] ?? '');
$plate = trim($_GET['plate'] ?? '');
$search = isset($_GET['search']);

//Deletes the selected booking
if (isset($_POST['delete_booking'])) {

    //retrieves the bookings unique ID for deletion
    $delete_id = (int) $_POST['delete_booking_id'];

    $stmt = $conn->prepare("DELETE FROM booking WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: bookingmanagement.php?search=1");
    exit();
}

//Displays ordinary text, implmented to stop cross site scripting 
function info($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

//Getting columns from DB
$bookings = [];

if ($search) {

    $sql = "SELECT id, driveway_id, driver_id, plate
            FROM booking WHERE 1=1";

    $params = [];


if ($id != "") {
    $sql = $sql . " AND id = ?";
    $params[] = $id;
}

if ($driveway_id != "") {
    $sql = $sql . " AND driveway_id = ?";
    $params[] = $driveway_id;
}

if ($driver_id!= "") {
    $sql = $sql . " AND driver_id = ?";
    $params[] = $driver_id;
}

if ($plate != "") {
    $sql = $sql . " AND plate LIKE ?";
    $params[] = "%" . $plate . "%";
}


    //Executes only when at least one filter is entered
    if (!empty($params)) {

        $sql .= " ORDER BY id ASC";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($params));
        $stmt->bind_param($types, ...$params);

        $stmt->execute();

        $result = $stmt->get_result();
        $bookings = $result->fetch_all(MYSQLI_ASSOC);
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Listing Management - MetroVanPark</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

<?php include "adminnavbar.php"; ?>

<main class="p-6">

    <h1 class="text-xl font-semibold">
        Booking Management
    </h1>
    <p class="text-sm text-gray-500 mb-5">
        Search and manage existing bookings
    </p>

    <!-- Search filters -->
    <div class="bg-white border rounded-lg p-5 mb-5">
        <p class="text-xs text-gray-500 mb-4">
            Filter
        </p>

        <form method="GET">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

                <div>
                    <label class="block text-xs mb-1">
                        id
                    </label>
                    <input name="id"
                           value="<?= info($id) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter ID">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        driveway_id
                    </label>
                    <input name="driveway_id"
                           value="<?= info($driveway_id) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter driveway id">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        driver_id
                    </label>
                    <input name="driver_id"
                           value="<?= info($driver_id) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter driver id">
                </div>
                
                <div>
                    <label class="block text-xs mb-1">
                        plate
                    </label>
                    <input name="plate"
                           value="<?= info($plate) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter plate">
                </div>
            </div>

                <div class="flex gap-3 mt-4">
                <button type="submit" name = "search" value = "1"
                        class="bg-black text-white px-4 py-2 rounded text-sm">
                    Search
                </button>
                <!-- refreshs page to clear filters -->
                <a href="bookingmanagement.php"
                   class="px-4 py-2 text-sm text-gray-500">
                    Clear
                </a>
            </div>

        </form>
    </div>

    <!-- User table UI -->
    <div class="bg-white border rounded-lg overflow-x-auto">
        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">driveway_id</th>
                    <th class="p-4">driver_id</th>
                    <th class="p-4">plate</th>
                    <th class="p-4">Actions</th>

                </tr>
            </thead>

            <tbody>
                <!-- retrieved results to be displayed -->
                <?php foreach ($bookings as $booking): ?>
                <tr class="border-t hover:bg-gray-50">

                    <!-- id -->
                    <td class="p-4 text-gray-500">
                        <?php echo($booking['id']); ?>
                    </td>
                    <!-- driveway_id -->
                    <td class="p-4 font-medium">
                        <?= info($booking['driveway_id']) ?>
                    </td>
                    <!-- driver_id -->            
                    <td class="p-4">
                        <?= info($booking['driver_id']) ?>
                    </td>
                    <!-- Plate number -->
                    <td class="p-4 text-gray-500">
                        <?= info($booking['plate']) ?>
                    </td>

                        
                    <!-- Delete button -->
                    <td class="p-4">
                        <form method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this booking?');">

                            <input type="hidden"
                                name="delete_booking_id"
                                value="<?= info($booking['id']) ?>">

                            <button type="submit"
                                    name="delete_booking"
                                    class="bg-red-600 text-white px-3 py-2 rounded text-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                    
                </tr>
                <?php endforeach; ?>

                <!-- message displayed on table if no results are retrieved from DB -->
                <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="6"
                        class="p-8 text-center text-gray-500">
                        No bookings found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
</body>
</html>