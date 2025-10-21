
<?php
include("php/query.php"); // for $pdo connection or you can include dbcon.php directly

// Fetch all categories from the database
$query = $pdo->query("SELECT * FROM meratable");
$allCategories = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Categories List</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS for styling -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container p-5">
    <h2 class="mb-4">Categories</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Image</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($allCategories): ?>
                <?php foreach ($allCategories as $category): ?>
                    <tr>
                        <td><?php echo $category['id'] ; ?></td>
                        <td><?php echo $category['name']; ?></td>
                        <td><?php echo $category['des']; ?></td>
                        <td>
                            <img src="images/<?php echo $category['image']; ?>" height="100px" alt="<?php echo $category['name']; ?>">
                        </td>
                        <td>
                            <a href="edit.php?categoryId=<?php echo $category['id']; ?>" class="btn btn-info btn-sm">Edit</a>
                        </td>
                        <td>
                            <a href="delete.php?categoryId=<?php echo $category['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this category?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No categories found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
