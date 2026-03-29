<?php
include('connection.php');

if (isset($_GET['id'])) {
    $category_id = $_GET['id'];

    $sql = "SELECT category_name, comment FROM category WHERE category_id = $category_id";
    $result = mysqli_query($connection, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $category_name = $row['category_name'];
        $comment = $row['comment'];
    } else {
        echo "<h3 class='text-danger text-center mt-5'>Comment not found!</h3>";
        exit;
    }
} else {
    echo "<h3 class='text-danger text-center mt-5'>No category ID provided!</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Category Comment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3 class="text-center">Comment for Category: <span class="text-success"><?= htmlspecialchars($category_name); ?></span></h3>
    <div class="card mt-4">
        <div class="card-body">
            <?= $comment ? nl2br(htmlspecialchars($comment)) : "<i>No comment available.</i>"; ?>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="list_of_category.php" class="btn btn-secondary">Back to Category List</a>
    </div>
</body>
</html>
