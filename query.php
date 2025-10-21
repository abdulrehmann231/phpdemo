<?php
include("dbcon.php");

$cName = $cImageName = $cDes = "";
$cNameErr = $cImageNameErr = $cDesErr = "";

if (isset($_POST['addCategory'])) {
    $cName = $_POST['cName'];
    $cDes = $_POST['cDescription'];
    $cImageName = $_FILES['cImage']['name'];
    $cImageTmpName = $_FILES['cImage']['tmp_name'];

    $destination = "images/" . $cImageName;
    $extension = pathinfo($cImageName, PATHINFO_EXTENSION); // e.g., im1.docx -> docx

    // Validate category name
    if (empty($cName)) {
        $cNameErr = "Category Name is Required";
    }

    // Validate description
    if (empty($cDes)) {
        $cDesErr = "Category Description is Required";
    }

    // Validate image
    if (empty($cImageName)) {
        $cImageNameErr = "Category Image is Required";
    } else {
        $imagesExtensionArray = ["jpg", "png", "svg", "webp", "jpeg"];

        if (!in_array($extension, $imagesExtensionArray)) {
            $cImageNameErr = "Invalid Extension";
        }
    }

    // Insert if no errors
    if (empty($cNameErr) && empty($cDesErr) && empty($cImageNameErr)) {
        if (move_uploaded_file($cImageTmpName, $destination)) {
            $query = $pdo->prepare("INSERT INTO meratable (name, des, image) 
                                    VALUES (:catName, :catDes, :catImage)");
            $query->bindParam("catName", $cName);
            $query->bindParam("catDes", $cDes);
            $query->bindParam("catImage", $cImageName);
            $query->execute();

            echo "<script>alert('Category added successfully!');location.assign('select.php');</script>";
        }
    }
}

if (isset($_POST['updateCategory'])) {
    $cId = $_GET['categoryId'];           
    $cName = $_POST['cName'];      
    $cDes = $_POST['cDescription'];       

    $query = $pdo->prepare("UPDATE meratable SET name = :cName, des = :cDes WHERE id = :cId");

    if (!empty($_FILES['cImage']['name'])) {
        $cImageName = $_FILES['cImage']['name'];           
        $cImageTmpName = $_FILES['cImage']['tmp_name'];    

        $destination = "images/" . $cImageName;            
        $extension = pathinfo($cImageName, PATHINFO_EXTENSION); 

        if (move_uploaded_file($cImageTmpName, $destination)) {
            $query = $pdo->prepare("UPDATE meratable SET name = :cName, des = :cDes, image = :cImage WHERE id = :cId");
            $query->bindParam(':cImage', $cImageName);
        }
    }

    $query->bindParam(':cName', $cName);
    $query->bindParam(':cDes', $cDes);
    $query->bindParam(':cId', $cId, PDO::PARAM_INT);
    $query->execute();

    echo "<script>alert('Category updated successfully!'); location.assign('select.php');</script>";
}

?>