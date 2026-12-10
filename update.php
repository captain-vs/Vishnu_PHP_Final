<?php 
session_start(); 
include 'db.php'; 

if (isset($_GET['id'])) { 
    $id = $_GET['id']; 
    $sql = $conn->prepare("select * from menu WHERE id = ?"); 
    $sql->bind_param("i", $id); 
    $sql->execute(); 
    $user = $sql->get_result()->fetch_assoc(); 
} 


if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    $id = $_POST["id"]; 
    $dish_name = $_POST["dish_name"]; 
    $category = $_POST["category"]; 
    $food_type = $_POST["food_type"]; 
    $price = $_POST["price"]; 
    $available_date = $_POST["available_date"]; 
    $description = $_POST["description"]; 

    $sql = $conn->prepare("update menu SET dish_name=?, category=?, food_type=?, price=?, available_date=?, description=? WHERE id=?"); 
    
    $sql->bind_param("sssdssi", $dish_name, $category,$food_type,$price, $available_date, $description, $id); 
    
    if ($sql->execute()) { 
        header("Location: dashboard.php"); 
        exit(); 
    } else {
        echo "Error updating record: ";
    }
} 
?> 
<!doctype html> 
<html lang="en" data-bs-theme="light"> 
<head> 
    <title>Update Employee</title> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" /> 
</head> 
<body> 
<header> 
    <nav class="navbar navbar-expand-sm navbar-light bg-light" > 
        <div class="container"> 
            <a class="navbar-brand" href="dashboard.php">Restaurant Management</a> 
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation" > 
                <span class="navbar-toggler-icon"></span> 
            </button> 
            <div class="collapse navbar-collapse" id="collapsibleNavId"> 
                <ul class="navbar-nav me-auto mt-2 mt-lg-0"> 
                    <li class="nav-item"> 
                        <a class="nav-link active" href="#" aria-current="page" >Hello <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?></a> 
                    </li> 
                </ul> 
                <form class="d-flex my-2 my-lg-0" action="logout.php" method="post"> 
                    <input class="form-control me-sm-2" type="text" placeholder="Search" /> 
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit" > Logout </button> 
                </form> 
            </div> 
        </div> 
    </nav> 
</header> 
<main> 
    <h1 class="text-center mt-4">Update Menu Product</h1> 
    <div class="container col-4 border rounded p-3 mt-5 shadow" > 
        <form action="" method="post"> 
            <input type="hidden" name="id" value="<?php echo isset($user['id']) ? $user['id'] : ''; ?>" />

            <div class="mb-3"> 
                <label for="" class="form-label">Dish Name</label> 
                <input type="text" class="form-control" name="dish_name" value="<?php echo isset($user['dish_name']) ? $user['dish_name'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Dish Category</label> 
                <input type="text" class="form-control" name="category" value="<?php echo isset($user['category']) ? $user['category'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Food Type</label> 
                <select class="form-select" name="food_type"> 
                    <option value="">Select one</option> 
                    <option value="Veg" <?php echo (isset($user['food_type']) && $user['food_type'] == 'Veg') ? 'selected' : ''; ?>>Veg</option> 
                    <option value="Non_Veg" <?php echo (isset($user['food_type']) && $user['food_type'] == 'Non-Veg') ? 'selected' : ''; ?>>Non-Veg</option> 
                </select> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Price</label> 
                <input type="text" class="form-control" name="price" value="<?php echo isset($user['price']) ? $user['price'] : ''; ?>" /> 
            </div> 
            
            
            <div class="mb-3"> 
                <label for="" class="form-label">Available Date</label> 
                <input type="date" class="form-control" name="available_date" value="<?php echo isset($user['available_date']) ? $user['available_date'] : ''; ?>" /> 
            </div>

             <div class="mb-3"> 
                <label for="" class="form-label">Description</label> 
                <input type="text" class="form-control" name="description" value="<?php echo isset($user['description']) ? $user['description'] : ''; ?>" /> 
            </div> 
            <button type="submit" class="btn btn-primary" > Submit </button> 
        </form> 
    </div> 
</main> 
<footer> 
</footer> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" ></script> 
</body> 
</html>


