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

    $sql = $conn->prepare("insert into menu(dish_name, category, food_type, price, available_date, description)values(?,?,?,?,?,?)");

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
            <!-- place navbar here -->
        </header>
        <main>
            <h2 class = "text-center">Insert Menu Data Here</h2>
            <form method = "POST" action="dashboard.php" class = "m-4 p-4">
                
            <div class="form-floating mb-3">
            <input
                type="text"
                class="form-control"
                name="dish_name"
                id="formId1"
                placeholder=""
            />
            <label for="formId1">Dish Name</label>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Category</label>
            <select
                class="form-select form-select-lg"
                name="category"
                id=""
            >
                <option selected>Select one</option>
                <option value="">Indian</option>
                <option value="">Chinese</option>
                <option value="">Italian</option>
                <option value="">Mexican</option>
                <option value="">Korean</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label for="" class="form-label">Food Type</label>
            <select
                class="form-select form-select-lg"
                name="food_type"
                id=""
            >
                <option selected>Select one</option>
                <option value="">Veg</option>
                <option value="">Non-Veg</option>
            </select>
        </div>
        

        <div class="form-floating mb-3">
            <input
                type="text"
                class="form-control"
                name="price"
                id="formId1"
                placeholder=""
            />
            <label for="formId1">Price</label>
        </div>

        <div class="form-floating mb-3">
            <input
                type="text"
                class="form-control"
                name="available_date"
                id="formId1"
                placeholder=""
            />
            <label for="formId1">Available Date</label>
        </div>

        <div class="form-floating mb-3">
            <input
                type="text"
                class="form-control"
                name="description"
                id="formId1"
                placeholder=""
            />
            <label for="formId1">Description</label>
        </div>
        
        
        <button
            type="submit"
            class="btn btn-primary"
        >
            Submit
        </button></form>
                
        </main>

        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
