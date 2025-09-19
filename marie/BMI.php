<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BMI Calculator</title>
  <!-- ✅ Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg rounded-4">
        <div class="card-header bg-primary text-white text-center fw-bold">
          BMI Calculator
        </div>
        <div class="card-body">
          <form id="bmiForm" action = "bmicalcu.php" method = "post">
            <div class="mb-3">
              <label for="weight" class="form-label">Name</label>
              <input type="text" name ="name" class="form-control" id="weight" required min="1" step="0.1" placeholder="Enter your full name">
            </div>
            <div class="mb-3">
              <label for="weight" class="form-label">Weight (kg)</label>
              <input type="number" name ="weight" class="form-control" id="weight" required min="1" step="0.1" placeholder="Enter your weight in kg">
            </div>
            <div class="mb-3">
              <label for="height" class="form-label">Height (cm)</label>
              <input type="number" name ="height" class="form-control" id="height" required min="1" step="0.1" placeholder="Enter your height in cm">
            </div>
            <button type="submit" class="btn btn-primary w-100">Calculate</button>
          </form>

          <div class="alert alert-info mt-3 d-none" id="resultBox"></div>
        </div>
      </div>
    </div>
  </div>
</div>
</script>
</body>
</html>
