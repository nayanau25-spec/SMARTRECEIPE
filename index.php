<!DOCTYPE html>
<html>
<head>
<title>Smart Recipe Finder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body{
    background:#f8f9fa;
}
.carousel img{
    height:450px;
    object-fit:cover;
}
.navbar-brand{
    font-weight:bold;
    font-size:22px;
}
.card img{
    height:200px;
    object-fit:cover;
}
footer{
    background:#212529;
    color:white;
    padding:15px 0;
    margin-top:40px;
}
</style>
</head>

<body>

<!-- 🔹 NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand animate__animated animate__fadeInDown">
        Smart Recipe Finder
    </a>
    <div>
      <a href="register.php" class="btn btn-success">Register</a>
      <a href="login.php" class="btn btn-primary">Login</a>
    </div>
  </div>
</nav>

<!-- 🔹 CAROUSEL -->
<div class="container mt-4 animate__animated animate__fadeIn">
<div id="foodCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="1500">

<div class="carousel-inner">
  <div class="carousel-item active">
    <img src="./im2.jpg" class="d-block w-100">
  </div>
  <div class="carousel-item">
    <img src="./im3.jpg" class="d-block w-100">
  </div>
  <div class="carousel-item">
    <img src="./im4.jpg" class="d-block w-100">
  </div>
  <div class="carousel-item">
    <img src="./im6.jpg" class="d-block w-100">
  </div>
  <div class="carousel-item">
    <img src="./im7.jpg" class="d-block w-100">
  </div>
  <div class="carousel-item">
    <img src="./im10.jpeg" class="d-block w-100">
  </div>
</div>

</div>
</div>

<!-- 🔹 THREE MODELS (CARDS) -->
<div class="container mt-5">
<div class="row text-center">

<div class="col-md-4">
<div class="card animate__animated animate__zoomIn">
<img src="./im2.jpg" class="card-img-top">
<div class="card-body">
<h5 class="card-title">Healthy Recipes</h5>
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal1">View</button>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card animate__animated animate__zoomIn">
<img src="./im3.jpg" class="card-img-top">
<div class="card-body">
<h5 class="card-title">Fast Food</h5>
<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal2">View</button>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card animate__animated animate__zoomIn">
<img src="./im4.jpg" class="card-img-top">
<div class="card-body">
<h5 class="card-title">Desserts</h5>
<button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modal3">View</button>
</div>
</div>
</div>

</div>
</div>

<!-- 🔹 MODAL 1 -->
<div class="modal fade" id="modal1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Healthy Recipes</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
<img src="./im2.jpg" class="img-fluid mb-2">
<img src="./im3.jpg" class="img-fluid mb-2">
</div>
</div>
</div>
</div>

<!-- 🔹 MODAL 2 -->
<div class="modal fade" id="modal2">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Fast Food</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
<img src="./im6.jpg" class="img-fluid mb-2">
<img src="./im7.jpg" class="img-fluid mb-2">
</div>
</div>
</div>
</div>

<!-- 🔹 MODAL 3 -->
<div class="modal fade" id="modal3">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Desserts</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
<img src="./im4.jpg" class="img-fluid mb-2">
<img src="./im10.jpeg" class="img-fluid mb-2">
</div>
</div>
</div>
</div>

<!-- 🔹 FOOTER -->
<footer class="text-center">
<div class="container">
<p class="mb-0">© 2025 Smart Recipe Finder | College Mini Project</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
