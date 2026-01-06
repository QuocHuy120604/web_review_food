<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Food Review | Sign Up</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<style>
		body {
			min-height: 100vh;
			background:
				linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
				url("https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg")
				no-repeat center/cover;
			font-family: 'Arial', sans-serif;
		}

		.auth-card {
			background: #fffaf3;
			border-radius: 20px;
			padding: 35px;
			width: 420px;
			box-shadow: 0 15px 40px rgba(0,0,0,0.25);
		}

		.logo {
			font-size: 30px;
			font-weight: bold;
			color: #e86b1c;
			text-align: center;
		}

		.subtitle {
			text-align: center;
			font-size: 14px;
			color: #777;
			margin-bottom: 25px;
		}

		.form-control {
			border-radius: 30px;
			padding: 12px 18px;
			border: 1px solid #ddd;
		}

		.form-control:focus {
			border-color: #e86b1c;
			box-shadow: none;
		}

		.btn-main {
			background: #e86b1c;
			border: none;
			border-radius: 30px;
			padding: 12px;
			font-weight: bold;
			color: #fff;
			width: 100%;
			transition: 0.3s;
		}

		.btn-main:hover {
			background: #cf5d15;
		}

		.links {
			text-align: center;
			margin-top: 15px;
			font-size: 14px;
		}

		.links a {
			color: #e86b1c;
			font-weight: bold;
			text-decoration: none;
		}

		.alert {
			border-radius: 30px;
			font-size: 14px;
			text-align: center;
		}
	</style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center vh-100">
	<form class="auth-card" action="php/signup.php" method="post">

		<div class="logo">🍽️ Food Review</div>
		<div class="subtitle">Tạo tài khoản để chia sẻ trải nghiệm ẩm thực</div>

		<!-- ERROR -->
		<?php if(isset($_GET['error'])){ ?>
			<div class="alert alert-danger">
				<?php echo htmlspecialchars($_GET['error']); ?>
			</div>
		<?php } ?>

		<!-- SUCCESS -->
		<?php if(isset($_GET['success'])){ ?>
			<div class="alert alert-success">
				<?php echo htmlspecialchars($_GET['success']); ?>
			</div>
		<?php } ?>

		<!-- FULL NAME -->
		<div class="mb-3">
			<input type="text"
				   class="form-control"
				   name="firstname"
				   placeholder="👤 Họ và tên"
				   value="<?php echo isset($_GET['firstname']) ? htmlspecialchars($_GET['firstname']) : ''; ?>">
		</div>

		<!-- USERNAME -->
		<div class="mb-3">
			<input type="text"
				   class="form-control"
				   name="username"
				   placeholder="🆔 Tên đăng nhập"
				   value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>">
		</div>

		<!-- PASSWORD -->
		<div class="mb-3">
			<input type="password"
				   class="form-control"
				   name="pass"
				   placeholder="🔒 Mật khẩu">
		</div>

		<button type="submit" class="btn-main">
			Tạo tài khoản 🚀
		</button>

		<div class="links">
			Đã có tài khoản?
			<a href="login.php">Đăng nhập</a>
		</div>

	</form>
</div>

</body>
</html>
