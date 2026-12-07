<?php
session_start();
include "db.php";

//user authentication/ access level check
require "admincheck.php";

//Read search filters
$id = trim($_GET['id'] ?? '');
$owner_id = trim($_GET['owner_id'] ?? '');
$title = trim($_GET['title'] ?? '');
$address = trim($_GET['address'] ?? '');
$search = isset($_GET['search']);

//Deletes the selected driveway
if (isset($_POST['delete_driveway'])) {

    //retrieves the driveway unique ID for deletion
    $delete_id = (int) $_POST['delete_driveway_id'];

    $stmt = $conn->prepare("DELETE FROM driveways WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: listingmanagement.php?search=1");
    exit();
}

//Displays ordinary text for cross site scripting 
function info($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

//Getting columns from DB
$driveways = [];

if ($search) {

    $sql = "SELECT id, owner_id, title, address
            FROM driveways WHERE 1=1";

    $params = [];

if ($id != "") {
    $sql = $sql . " AND id = ?";
    $params[] = $id;
}

if ($owner_id != "") {
    $sql = $sql . " AND owner_id = ?";
    $params[] = $owner_id;
}

if ($title != "") {
    $sql = $sql . " AND title LIKE ?";
    $params[] = "%" . $title . "%";
}

if ($address != "") {
    $sql = $sql . " AND address LIKE ?";
    $params[] = "%" . $address . "%";
}

    //searchs only when at least one filter is entered
    if (!empty($params)) {

        $sql .= " ORDER BY id ASC";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($params));
        $stmt->bind_param($types, ...$params);

        $stmt->execute();

        $result = $stmt->get_result();
        $driveways = $result->fetch_all(MYSQLI_ASSOC);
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
        Listing Management
    </h1>
    <p class="text-sm text-gray-500 mb-5">
        Search and manage existing listings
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
                        owner_id
                    </label>
                    <input name="owner_id"
                           value="<?= info($owner_id) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter owner id">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        title
                    </label>
                    <input name="title"
                           value="<?= info($title) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter title">
                </div>
                
                <div>
                    <label class="block text-xs mb-1">
                        address
                    </label>
                    <input name="address"
                           value="<?= info($address) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter address">
                </div>
            </div>

                <div class="flex gap-3 mt-4">
                <button type="submit" name = "search" value = "1"
                        class="bg-black text-white px-4 py-2 rounded text-sm">
                    Search
                </button>
                <!-- refreshs page to clear filters -->
                <a href="listingmanagement.php"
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
                    <th class="p-4">owner_id</th>
                    <th class="p-4">title</th>
                    <th class="p-4">address</th>

                </tr>
            </thead>

            <tbody>
                <!-- retrieved results to be displayed -->
                <?php foreach ($driveways as $driveway): ?>
                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4 text-gray-500">
                        <?php echo($driveway['id']); ?>
                    </td>
                    <!-- First Name -->
                    <td class="p-4 font-medium">
                        <?= info($driveway['owner_id']) ?>
                    </td>
                    <!-- Last Name -->            
                    <td class="p-4">
                        <?= info($driveway['title']) ?>
                    </td>
                    <!-- Email -->
                    <td class="p-4 text-gray-500">
                        <?= info($driveway['address']) ?>
                    </td>

                        
                    <!-- Delete button -->
                    <td class="p-4">
                        <form method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this listing?');">

                            <input type="hidden"
                                name="delete_driveway_id"
                                value="<?= info($driveway['id']) ?>">

                            <button type="submit"
                                    name="delete_driveway"
                                    class="bg-red-600 text-white px-3 py-2 rounded text-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                    
                </tr>
                <?php endforeach; ?>

                <!-- message displayed on table if no results are retrieved from DB -->
                <?php if (empty($driveways)): ?>
                <tr>
                    <td colspan="6"
                        class="p-8 text-center text-gray-500">
                        No listings found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
</body>
</html>