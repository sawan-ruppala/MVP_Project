
<!-- //boilerplate code  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply- Part 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body>
    <div>Apply for a driveway part 1</div>

    <form method="post">
        <label>address</label><br>
        <input type="text" name="address" required><br><br>

        <label>postal</label><br>
        <input type="text" name="postal" required><br><br>

        <label>title</label><br>
        <input type="text" name="title" required><br><br>

        <label>description</label><br>
        <textarea name="description" required></textarea><br><br>

        <label>hourly_cost</label><br>
        <input type="number" name="hourly_cost" step="0.01" required><br><br>

        <button type="submit">Next Step</button>
    </form>
</body>
</html>
