<?php include('connection.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Product Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class = "navbar">
<a href = "index.php">Home</a>
<a href = "index.php">Products</a>
<a>About</a>
<a>Contact Us</a>
</nav>

<section class = "product-section sec-pd1">
  <h1 class = "main-heading">Mini Product Catalog</h1>

  <div class = "filter-box">
    <input type = "text" id = "search-box" placeholder = "Enter product name">
    <button class ='search' onclick = "productDisplay()">search</button>
  </div>
  
  <h1 class = "main-heading small">Available Products</h1> 
  <div class="product-container">
    <?php
   $sql = "SELECT * FROM products";
   $result = $conn-> query($sql);
   if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
      echo '
      <div class="product">
      <img src = "uploads/' . htmlspecialchars($row['image']) .'" alt="' . htmlspecialchars($row['name']) . '" 
      height = "200px"> 
      <div class = "name-desc">
      <p class = "name">' .htmlspecialchars($row['name']) .'</p>
      <p>$' . htmlspecialchars($row['price']) . '</p>
      <p>' . htmlspecialchars($row['description']) . '</p>
      </div>
      </div>
      ';
    }
    }else{
       echo "<p>No Products found</p>";
    }
    ?>
  </div>

  <div class = 'only-admin'>
    <h3>For admin use</h3>
   <button id = 'admin-id' class = 'search'>Add Products</button>
  </div>

  </section>
<script src = "script.js"></script>
</body>
</html>



