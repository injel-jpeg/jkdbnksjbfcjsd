<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator Result</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">

            <?php
            if ($_SERVER ['REQUEST_METHOD'] == "POST") {
             $name = $_POST['name'];
             $kg = $_POST['weight'];
             $cm = $_POST['height'];
            } else {
                echo "<div class = 'alert alert-danger'>No Data Received!";
                exit;
            }
            
            $m = $cm / 100;
            $height = $m * $m;
            $bmi = $kg / $height;

            if ($bmi <= 18.5) {
                $result = "Underweight";
            }
            elseif ($bmi <= 24.9) {
                $result = "Normal";
            }
            elseif ($bmi <= 29.9) {
                $result = "Overweight";
            } 
            else {
                $result = "Obese";
            }            
            ?>
       
            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Full Name:</strong> <?php echo $name;?> </li>
                <li class="list-group-item"><strong>Height:</strong> <?php echo $cm; ?> </li>
                <li class="list-group-item"><strong>Weight:</strong> <?php echo $kg;?> </li>
                <li class="list-group-item"><strong>BMI Result:</strong> <?php echo $bmi;?> </li>
                <li class="list-group-item"><strong>Classification:</strong> <?php echo $result;?> </li>
            </ul>

            <div class="mt-4">
                <a href="BMI.php" class="btn btn-primary">Calculate Another</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>