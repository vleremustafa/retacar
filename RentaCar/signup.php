<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Login - Rent a Car</title>
	<link rel="stylesheet" href="style.css">
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		.login {
			display: flex;
			justify-content: center;
			align-items: center;
			height: 150vh;
			background-color: #f8f9fa;
		}
		.form-signin {
			width: 100%;
			max-width: 400px;
			padding: 30px;
			background: #fff;
			border-radius: 10px;
			box-shadow: 0 4px 8px rgba(0,0,0,0.1);
		}
	</style>
</head>
<body>

<div class="login">
	<form class="form-signin" action="register.php" method="post">
		<h1 class="h3 mb-4 text-center">Please sign in</h1>

		<div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Emri</label>
			<input type="text" id="inputEmail" class="form-control" placeholder="emri" name="emri" required autofocus>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Mbiemri</label>
			<input type="text" id="inputEmail" class="form-control" placeholder="mbiemri" name="mbiemri" required autofocus>
		</div>

		<div class="form-group mb-4">
			<label for="inputPassword" class="form-label">Password</label>
			<input type="password" id="inputPassword" class="form-control" placeholder="fjalekalimi" name="fjalekalimi" required>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Email</label>
			<input type="text" id="inputEmail" class="form-control" placeholder="email" name="email" required autofocus>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Telefoni</label>
			<input type="text" id="inputEmail" class="form-control" placeholder="telefoni" name="telefoni" required autofocus>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Numri Personal</label>
			<input type="number" id="inputEmail" class="form-control" placeholder="nrpersonal" name="nrpersonal" required autofocus>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Komuna</label>
			<input type="text" id="inputEmail" class="form-control" placeholder="komuna" name="komuna" required autofocus>
		</div>

        <div class="form-group mb-3">
			<label for="inputEmail" class="form-label">Role</label>
			<input type="number" id="inputEmail" class="form-control" placeholder="role" name="role" required autofocus>
		</div>
		<button class="btn btn-primary w-100 mb-3" type="submit" name="submit">Sign in</button>

		<div class="text-center">
			<small>Don't have an account? <a href="signup.php">Sign Up</a></small>
		</div>

		<p class="mt-5 mb-3 text-muted text-center">Digital School &copy; 2023</p>
	</form>
</div>

<!-- Bootstrap JS (Optional for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("footer.php"); ?>
