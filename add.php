<?php
include "connection.php";

// When Save button clicked
if(isset($_POST['save'])){

    // Get input values
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Insert Query
    $insert = mysqli_query($conn,
        "INSERT INTO products(product_name,category,price,stock)
         VALUES('$name','$category','$price','$stock')"
    );

    // Check if successful
    if($insert){
        echo "<script>alert('Product Added Successfully!'); window.location='add.php';</script>";
    } else {
        echo "<script>alert('Failed to Add Product');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #cfe9ff, #eaf6ff);
}

.container{
    width:420px;
    background:white;
    margin:60px auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,123,255,.25);
    animation: slideUp 0.6s ease;
}

h2{
    text-align:center;
    color:#0077cc;
    margin-bottom:20px;
}

/* Labels */
label{
    font-weight:bold;
    color:#333;
    display:block;
    margin-top:10px;
}

/* Inputs */
input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:25px;
    border:1px solid #b3dcff;
    outline:none;
    transition:0.3s;
    font-size:14px;
}

input:focus{
    border-color:#4facfe;
    box-shadow:0 0 10px rgba(79,172,254,.4);
}

/* Save Button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:30px;
    background: linear-gradient(135deg, #4facfe, #00c6ff);
    color:white;
    font-weight:bold;
    cursor:pointer;
    margin-top:18px;
    transition:0.3s;
}

button:hover{
    transform: translateY(-2px);
    box-shadow:0 6px 15px rgba(0,123,255,.4);
}

/* Secondary Button */
.btn{
    background: linear-gradient(135deg, #6c757d, #495057);
}

.btn:hover{
    box-shadow:0 6px 15px rgba(0,0,0,.3);
}

/* Links */
a{
    text-decoration:none;
}

/* Animation */
@keyframes slideUp{
    from{
        opacity:0;
        transform: translateY(25px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

</style>

</head>

<body>

<div class="container">
<h2>Palengkekioks</h2>

<form method="POST">

    <label>Product Name</label>
    <input type="text" name="product_name" required>

    <label>Category</label>
    <input type="text" name="category" required>

    <label>Price</label>
    <input type="number" step="0.01" name="price" required>

    <label>Stock</label>
    <input type="number" name="stock" required>

    <button type="submit" name="save">Save Product</button>
<button type="button" class= "btn"onclick="window.location.href='view_product.php'">
    View Product
</button>


</form>


</div>

</body>
</html>