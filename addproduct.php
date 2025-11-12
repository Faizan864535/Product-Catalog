<?php include('connection.php'); ?>
<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = @$_FILES['image']['name'];
    $target = "uploads/" .@basename($image);

$sql = "INSERT INTO products (name, price , description , image)
VALUES ('$name' , '$price' , '$description' , '$image')";

if(mysqli_query($conn , $sql)){
    if(isset($_FILES['image']['tmp_name']) && $_FILES['image']['tmp_name'] != '')
    move_uploaded_file($_FILES['image']['tmp_name'] , $target);
    echo "product added successfully";
}else{
    echo "Error: " . mysqli_error($conn);
}

};

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class = "navbar">
<a href = "index.php">Home</a>
<a href = "index.php">Products</a>
<a>About</a>
<a>Contact Us</a>
</nav>
    <form action='addproduct.php' method="post" class = "admin-form sec-pd1" enctype="multipart/form-data">
        <h2 class="main-heading">Admin Product addition</h2>
        <input name="name" type="text" placeholder="enter product name" required>
        <input name="price" type="number" placeholder="enter product price" required>
        <textarea name="description" placeholder="Enter description" required></textarea>
        <input name="image" type="file" placeholder="Add product image" required>
        <button class = 'search' type="submit" name="submit">Add Product</button>
    </form>
</body>

</html>
