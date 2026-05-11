<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body{
    background:linear-gradient(to right,#00c6ff,#0072ff);
}
.card{
    margin-top:80px;
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card animate__animated animate__zoomIn">
<div class="card-body">
<h3 class="text-center">Register</h3>

<form action="regauth.php" method="post">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="text" name="phonenumber" class="form-control mb-2" placeholder="Phone Number" required>
<input type="email" name="emailid" class="form-control mb-2" placeholder="Email ID" required>

<button class="btn btn-success w-100">Register</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
