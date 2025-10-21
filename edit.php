<?php
include("php/query.php")
?>
<?php
if (isset($_GET['categoryId'])) {
    $cId = $_GET['categoryId'];

    $query = $pdo->prepare("SELECT * FROM meratable WHERE id = :catId");
    $query->bindParam(":catId", $cId, PDO::PARAM_INT);
    $query->execute();
    $category = $query->fetch(PDO::FETCH_ASSOC);

    if ($category) {
        $cName = $category['name'];
        $cDes = $category['des'];
        $oldImageName = $category['image'];
    } else {
        echo "Category not found!";
        exit;
    }
} 
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

   <form class='container p-5' method='post' enctype="multipart/form-data">
       
   <div class="form-group">
     <label for="cName">Name</label>
     <input type="text" name="cName" value='<?php echo $cName ?>' class="form-control" placeholder="Enter name" aria-describedby="helpId">
     <small id="helpId" class="text-danger"><?php echo $cNameErr ?></small>
   </div>
   <div class="form-group">
     <label for="cImage" >Image</label>
     <input type="file" name="cImage" id="" class="form-control" placeholder="" aria-describedby="helpId">
     <small id="helpId" class="text-danger"><?php echo $cImageNameErr ?></small>
   </div>
   <div class="form-group">
     <label for="cDescription" ></label>
     <input type="text" name="cDescription"  value='<?php echo $cDes ?>' id="" class="form-control" placeholder="" aria-describedby="helpId">
     <small id="helpId" class="text-danger"><?php echo $cDesErr ?></small>
     <img height='100px' src='images/<?php echo $category['image'] ?>'>
   </div>
   <button class='btn btn-info' name='updateCategory'>Edit Category</button>
</form>
  </body>
</html>

