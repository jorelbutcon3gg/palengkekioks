 <?php
include "connection.php";

// Fetch all products
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Product List</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #cfe9ff, #eaf6ff);
}

.container{
    width:900px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,123,255,.2);
    animation: fadeIn 0.6s ease-in-out;
}

h2{
    color:#0077cc;
    margin-bottom:15px;
}

/* Add button */
.add-btn{
    display:inline-block;
    margin-bottom:15px;
    background: linear-gradient(135deg, #4facfe, #00c6ff);
    color:white;
    padding:10px 16px;
    border-radius:30px;
    font-weight:bold;
    transition: all 0.3s ease;
}

.add-btn:hover{
    transform: translateY(-2px);
    box-shadow:0 6px 15px rgba(0,123,255,.4);
}

/* Table */
table{
    width:100%;
    border-collapse: collapse;
    overflow:hidden;
    border-radius:10px;
}

th{
    background: linear-gradient(135deg, #4facfe, #00c6ff);
    color:white;
    padding:12px;
    text-transform: uppercase;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #e0e0e0;
    transition: background 0.3s ease;
}

/* Zebra rows */
tr:nth-child(even) td{
    background:#f4faff;
}

/* Hover effect on products */
tr:hover td{
    background:#dff1ff;
}

/* Action link */
a{
    text-decoration:none;
    font-weight:bold;
}

td a{
    background:#007bff;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    transition: all 0.3s ease;
}

td a:hover{
    background:#0056b3;
    box-shadow:0 4px 10px rgba(0,123,255,.4);
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity:0;
        transform: translateY(20px);
    }
    to {
        opacity:1;
        transform: translateY(0);
    }
}
/* Search box */
.search-box{
    width:100%;
    padding:12px 16px;
    margin-bottom:15px;
    border-radius:30px;
    border:1px solid #b3dcff;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

.search-box:focus{
    box-shadow:0 0 10px rgba(79,172,254,.4);
    border-color:#4facfe;
}

/* Product row card effect */
tr{
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

tr:hover{
    transform: scale(1.01);
    box-shadow:0 6px 15px rgba(0,123,255,.15);
}

/* Price badge */
.price{
    background:#e3f2ff;
    color:#0077cc;
    padding:5px 10px;
    border-radius:15px;
    font-weight:bold;
}

/* Stock badge */
.stock{
    padding:5px 10px;
    border-radius:15px;
    color:white;
    font-weight:bold;
}

.stock.in{
    background:#28a745;
}

.stock.low{
    background:#ffc107;
    color:black;
}

.stock.out{
    background:#dc3545;
}

</style>

</head>
<body>

<div class="container">
<h2>Product List</h2>

<a class="add-btn" href="add.php">+ Add New Product</a>

<table>
    <input type="text" id="searchInput" placeholder="🔍 Search product or category..." class="search-box">

<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>
</table>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("table tr");

    rows.forEach((row, index) => {
        if(index === 0) return; // skip header
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>