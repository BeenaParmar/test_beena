<?php
session_start();
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $date_of_birth = $_POST["date_of_birth"];
    $food_preference = $_POST["food_preference"];
    $city = $_POST["city"];
    $pass =password_hash($_POST["password"],PASSWORD_DEFAULT);
}
?>

<style>
    form{

        background-color:linear-gradient(to right, #ff7e5f, #feb47b);
        }

    </style>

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

        <main>
        <h1 class="text-center my-4 p-2">Registration Form</h1>
        <form method="POST" action="login.php" class="m-4 p-4">
            <div class="form-floating mb-3">
                <label for="formId1">Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="name"
                    id="formId1"
                    placeholder="Your Name"
                />
                
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control"
                    name="email"
                    id=""
                    aria-describedby="emailHelpId"
                    placeholder="abc@mail.com"
                />
            </div>
            <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="mobile"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">Mobile</label>
            </div>
            
            <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="date_of_birth"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">Date Of Birth</label>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Food Preference</label>
                <select
                    class="form-select form-select-lg"
                    name="food_preference"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="">Veg</option>
                    <option value="">Non-Veg</option>
                </select>
            </div>
            
            
            <div class="mb-3">
                <label for="" class="form-label">City</label>
                <select
                    multiple
                    class="form-select form-select-lg"
                    name="city"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="">Mumbai</option>
                    <option value="">Pune</option>
                    <option value="">Nashik</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input
                    type="password"
                    class="form-control"
                    name="password"
                    id=""
                    placeholder=""
                />
            </div>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Submit
            </button>
            
            </form>
        </main>

        
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
