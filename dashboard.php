<?php
include 'db.php';
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    

   

}

$result = $conn->query("select * from menu");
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
          <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
          >
            <div class="container">
                <a class="navbar-brand" href="#">Restaurant Menu Management</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page"
                                >Hello <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?>
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="insert.php" aria-current="page"
                                >Insert
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                       
                    </ul>
                    <form action="csv_file.php" method="post" class="d-flex my-2 my-lg-0">
                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                            Generate PDF
                        </button>

                    </form>
                    <form class="d-flex my-2 my-lg-0" method="post" action="logout.php">
                        
                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
          </nav>
          
        </header>
        <main>


        <div
            class="container col-8 border rounded p-4 mt-5"
        >
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://www.shutterstock.com/image-photo/food-products-representing-balanced-diet-260nw-2730333185.jpg"
                            class="w-100 d-block"
                            alt="First slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Dish 1</h3>
                            <p>Description</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://t3.ftcdn.net/jpg/02/60/12/88/360_F_260128861_Q2ttKHoVw2VrmvItxyCVBnEyM1852MoJ.jpg"
                            class="w-100 d-block"
                            alt="Second slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Dish 2</h3>
                            <p>Description</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://t3.ftcdn.net/jpg/02/60/12/88/360_F_260128861_Q2ttKHoVw2VrmvItxyCVBnEyM1852MoJ.jpg"
                            class="w-100 d-block"
                            alt="Third slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Dish 3</h3>
                            <p>Description</p>
                        </div>
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            
        </div>
        



        <h1 class="text-center my-5">Menu Table</h1>

        <div
            class="table-responsive"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">Dish Name </th>
                        <th scope="col">Category 2</th>
                        <th scope="col">Food Type</th>
                        <th scope="col">Price</th>
                        <th scope="col">Available Date</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>
                        
                        
                        
                    </tr>
                </thead>
                <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['dish_name'] ?></td>
                                <td><?= $row['category'] ?></td>
                                <td><?= $row['food_type'] ?></td>
                                <td><?= $row['price'] ?></td>
                                <td><?= $row['available_date'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm" href="update.php?id=<?= $row['id'] ?>" role="button">Edit</a>
                                </td>
                                <td>
                                    <a
                                        class="btn btn-danger btn-sm"
                                        href="delete.php?id=<?= $row['id'] ?>"
                                        role="button"
                                        onclick="return confirm('Are you sure you want to delete this product?')"
                                    >Delete</a>
                                  
                                    
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
            </table>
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
