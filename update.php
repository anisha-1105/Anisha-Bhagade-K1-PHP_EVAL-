<?php
include "db.php";
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql=$conn->prepare("select*from charging_stations where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $s_name=$_POST["s_name"];
    $s_location=$_POST["s_location"];
    $city = $_POST["city"];
    $connector_type = $_POST["connector_type"];
    $charging_power = $_POST["charging_power"];
    $s_status = $_POST["s_status"];
    $technician_name = $_POST["technician_name"];
    $technician_email = $_POST["technician_email"];
    $last_inspection_date = $_POST["last_inspection_date"];
    $sql=$conn->prepare("update charging_stations set s_name=?,s_location=?,city=?,connector_type=?,charging_power=?,s_status=?,technician_name=>,technician_email=?,last_inspection_date=? where id=?");
    $sql->bind_param( "ssssissss", $s_name,$s_location, $city, $connector_type,$charging_power, $s_status,$technician_name,$technician_email,$last_inspection_date );
   
    if($sql->execute()){
        header("Location:add.php");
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
          
            
        </header>
        <main>
          <div
                class="container text-center mt-5"
            >
                <h2>Update Stations</h2>
            </div>
            <div
                class="container col-5"
            >
            <form method="POST">
               <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="s_name"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['s_name']?>"
                />
                <label for="formId1">Station Name</label>
               </div>
                   <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="s_location"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['s_location']?>"
                />
                <label for="formId1">Station Location</label>
               </div>
                   <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="city"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['city']?>"
                />
                <label for="formId1">city</label>
               </div>
                   <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="connector_type"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['connector_type']?>"
                />
                <label for="formId1">Connector_type</label>
               </div>
                <div class="form-floating mb-3">
                <input
                    type="number"
                    class="form-control"
                    name="charging_power"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['charging_power']?>"
                />
                <label for="formId1">Charging power</label>
               </div>
                <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="status"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['status']?>"
                />
                <label for="formId1">status</label>
               </div>
            </form>
             </div>
               <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="technician_name"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['technician_name']?>"
                />
                <label for="formId1">technician_name</label>
               </div>
                <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="technician_email"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['technician_email']?>"
                />
                <label for="formId1">technician_email</label>
               </div>
                <div class="form-floating mb-3">
                <input
                    type="date"
                    class="form-control"
                    name="last_inspection_date"
                    id="formId1"
                    placeholder=""
                    value="<?=$user['last_inspection_date']?>"
                />
                <label for="formId1">last_inspection_date</label>
               </div>
               
     
        </main>
        <footer>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
