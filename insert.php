<?php
session_start();
include 'db.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dish = $_POST["dish"];
    $category = $_POST["category"];
    $food_type = $_POST["food_type"];
    $price = $_POST["price"];
    $avail = $_POST["avail"];
    $description = $_POST["description"];

    $sql = $conn->prepare("insert into menu(dish_name, category, food_type ,price, available_date, description) VALUES (?, ?, ?, ?, ?,?)");
    $sql->bind_param("sssdss", $dish, $category, $food_type, $price, $avail, $description);
    $sql->execute();

    header("Location: dashboard.php");
    exit();
}

?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>


        <h1 class="text-center my-5">Add Products onto Menus</h1>

 <div
            class="container col-4 border rounded p-4 mt-5"
        >
            <form action="" method="post">


            <div class="mb-3">
                <label for="" class="form-label">Dish  Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="dish"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Category</label>
                <input
                    type="text"
                    class="form-control"
                    name="category"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">Food Preference</label>
                <select
                    class="form-select form-select-lg"
                    name="food_type"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="Veg">Veg</option>
                    <option value="Non-Veg">Non-Veg</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Price</label>
                <input
                    type="text"
                    class="form-control"
                    name="price"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Available Date</label>
                <input
                    type="date"
                    class="form-control"
                    name="avail"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">Address</label>
                <textarea class="form-control" name="description" id="" rows="3"></textarea>
            </div>
            

            <button
                type="submit"
                class="btn btn-primary"
            >
                Submit
            </button>
            
            
            

            


            </form>
        </div>
        

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

