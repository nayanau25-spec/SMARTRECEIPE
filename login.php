<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body{
    background:#343a40;
}
.card{
    margin-top:100px;
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card animate__animated animate__fadeInDown">
<div class="card-body">
<h3 class="text-center">Login</h3>

<form action="logauth.php" method="post">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<button class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
