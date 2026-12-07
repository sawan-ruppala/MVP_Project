<?php
session_start();
include "db.php";

//user authentication/ access level check
require "admincheck.php";

//Read search filters
$user_id = trim($_GET['user_id'] ?? '');
$first_name = trim($_GET['first_name'] ?? '');
$last_name = trim($_GET['last_name'] ?? '');
$email = trim($_GET['email'] ?? '');
$search = isset($_GET['search']);

//Deletion of user from DB is delete button is pressed
if (isset($_POST['delete_user'])) {

    //retrieves the users unique ID for deletion
    $delete_id = (int) $_POST['delete_user_id'];

    //query for deletion of particular user ID
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: usermanagement.php?search=1");
    exit();
}

//Displays ordinary text for cross site scripting 
function info($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


//Getting columns from database
$users = [];

if ($search) {

    $sql = "SELECT id AS user_id, first_name, last_name,
                   email, total_hours, total_cost
            FROM users WHERE 1=1";

    $params = [];

if ($user_id != "") {
    $sql = $sql . " AND id = ?";
    $params[] = $user_id;
}

if ($first_name != "") {
    $sql = $sql . " AND first_name LIKE ?";
    $params[] = "%" . $first_name . "%";
}

if ($last_name != "") {
    $sql = $sql . " AND last_name LIKE ?";
    $params[] = "%" . $last_name . "%";
}

if ($email != "") {
    $sql = $sql . " AND email LIKE ?";
    $params[] = "%" . $email . "%";
}

    //Searchs when at least one filter is entered
    if (!empty($params)) {

        $sql .= " ORDER BY id ASC";

        $stmt = $conn->prepare($sql);

        $types = str_repeat("s", count($params));
        $stmt->bind_param($types, ...$params);

        $stmt->execute();

        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>User Management - MetroVanPark</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

<?php include "adminnavbar.php"; ?>

<main class="p-6">

    <h1 class="text-xl font-semibold">
        User Management
    </h1>
    <p class="text-sm text-gray-500 mb-5">
        Search and manage registered users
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
                        User id
                    </label>
                    <input name="user_id"
                           value="<?= info($user_id) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter ID">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        FIRST NAME
                    </label>
                    <input name="first_name"
                           value="<?= info($first_name) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter name">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        LAST NAME
                    </label>
                    <input name="last_name"
                           value="<?= info($last_name) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter last name">
                </div>

                <div>
                    <label class="block text-xs mb-1">
                        EMAIL
                    </label>
                    <input name="email"
                           value="<?= info($email) ?>"
                           class="w-full border rounded p-2 text-sm"
                           placeholder="enter email">
                </div>
            </div>

            <div class="flex gap-3 mt-4">
                <button type="submit" name = "search" value = "1"
                        class="bg-black text-white px-4 py-2 rounded text-sm">
                    Search
                </button>
                <!-- refreshs page to clear filters -->
                <a href="usermanagement.php"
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
                    <th class="p-4">User ID</th>
                    <th class="p-4">First Name</th>
                    <th class="p-4">Last Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Total Hours</th>
                    <th class="p-4">Total Cost</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                <!-- retrieved results to be displayed -->
                <?php foreach ($users as $user): ?>
                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4 text-gray-500">
                        <?php echo($user['user_id']); ?>
                    </td>
                    <!-- First Name -->
                    <td class="p-4 font-medium">
                        <?= info($user['first_name']) ?>
                    </td>
                    <!-- Last Name -->            
                    <td class="p-4">
                        <?= info($user['last_name']) ?>
                    </td>
                    <!-- Email -->
                    <td class="p-4 text-gray-500">
                        <?= info($user['email']) ?>
                    </td>

                    <!-- Total Hours -->
                        <td class="p-4 text-gray-400">
                    </td>

                    <!-- Total Cost -->
                    <td class="p-4 text-gray-400">
                        —
                    </td>
                        
                    <!-- Delete button -->
                    <td class="p-4">
                        <form method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this user?');">

                            <input type="hidden"
                                name="delete_user_id"
                                value="<?= info($user['user_id']) ?>">

                            <button type="submit"
                                    name="delete_user"
                                    class="bg-red-600 text-white px-3 py-2 rounded text-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                    
                </tr>
                <?php endforeach; ?>

                <!-- message displayed on table if no results are retrieved from DB -->
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6"
                        class="p-8 text-center text-gray-500">
                        No users found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
</body>
</html>