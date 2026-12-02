<?php
session_start();
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name = $_POST["dish_name"];
    $category = $_POST["category"];
    $food_type = $_POST["food_type"];
    $price = $_POST["price"];
    $available_date = $_POST["available_date"];
    $description = $_POST["description"];

    $sql = $conn-> query("select * from menu");
        $sql-> bind_param('sssiis',$dish_name,$category,$food_type,$price,$available_date,$description);
    if($sql->execute()){
        header("location:dashboard.php");
    }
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
<!-- Nav tabs -->
<nav
    class="navbar navbar-expand-sm navbar-dark bg-primary"
>
    <a class="navbar-brand" href="#">Resturant Menu Management</a>
    <button
        class="navbar-toggler d-lg-none"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#collapsibleNavId"
        aria-controls="collapsibleNavId"
        aria-expanded="false"
        aria-label="Toggle navigation"
    ></button>
    <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
            <li class="nav-item">
                <a class="nav-link active" href="#" aria-current="page"
                    >Hello <?= $name ?></a
                >
            </li>
            <li class="nav-item">
                <a class="nav-link" href="insert.php">Add Dish</a>
            </li>
 


        </ul>
<a
    name=""
    id=""
    class="btn btn-primary"
    href="csv.php"
    role="button"
    >Download Csv</a
>


 <a
    name=""
    id=""
    class="btn btn-primary"
    href="logout.php"
    role="button"
    >Logout</a
 >
 
        </form>
    </div>
</nav>


<!-- Tab panes -->
<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="tab1Id" role="tabpanel">
        
    </div>
    <div class="tab-pane fade" id="tab2Id" role="tabpanel"></div>
    <div class="tab-pane fade" id="tab3Id" role="tabpanel"></div>
    <div class="tab-pane fade" id="tab4Id" role="tabpanel"></div>
    <div class="tab-pane fade" id="tab5Id" role="tabpanel"></div>
</div>

<!-- (Optional) - Place this js code after initializing bootstrap.min.js or bootstrap.bundle.min.js -->



        
        </header>
        <main>
<div id="carouselId" class="carousel slide" data-bs-ride="carousel m-4 p-4" >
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
    <div class="carousel-inner my-4" role="listbox">
        <div class="carousel-item active ">
            <img
                src="https://static.vecteezy.com/system/resources/thumbnails/047/734/497/small/enjoy-the-delicious-flavors-of-a-vegetarian-pizza-with-fresh-tomatoes-onions-and-green-peas-on-a-crispy-crust-from-a-nearby-pizzeria-add-basil-herbs-parsley-and-spices-for-an-extra-kick-photo.jpg"
                class="w-100  d-block"
                alt="First slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="https://b.zmtcdn.com/data/pictures/chains/7/36577/9258ec264b44653253c492e054a570f6.jpg"
                class="w-100 d-block"
                alt="Second slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="https://thumbs.dreamstime.com/b/tasty-burger-french-fries-fire-close-up-home-made-flames-137249900.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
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


        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        >

    var triggerEl = document.querySelector("#navId a");
    bootstrap.Tab.getInstance(triggerEl).show(); // Select tab by name

    </script>
    </body>
</html>
