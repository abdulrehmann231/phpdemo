<?php
include("php/query.php")
?>
<?php
if (isset($_GET['categoryId'])) {
    $cId = $_GET['categoryId'];

    $query = $pdo->prepare("DELETE FROM meratable WHERE id = :catId");
    $query->bindParam(":catId", $cId, PDO::PARAM_INT);
    $query->execute();
    $category = $query->fetch(PDO::FETCH_ASSOC);

    
} 
?>