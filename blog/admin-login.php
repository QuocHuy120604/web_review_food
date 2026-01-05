<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Food Review | Admin Login</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	<style>
		body {
			min-height: 100vh;
			background: url("https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80")
			            no-repeat center center fixed;
			background-size: cover;
			font-family: 'Segoe UI', sans-serif;
		}

		body::before {
			content: "";
			position: fixed;
			inset: 0;
			background: rgba(0,0,0,0.4);
			z-index: -1;
		}

		.login-box {
			background: #fffaf5;
			width: 420px;
			border-radius: 20px;
			padding: 35px 30px;
			box-shadow: 0 20px 40px rgba(0,0,0,0.25);
		}

		.logo {
			font-size: 28px;
			font-weight: bold;
			color: #e66a00;
		}

		.subtitle {
			font-size: 14px;
			color: #777;
		}

		.input-group {
			border: 1px solid #ddd;
			border-radius: 30px;
			padding: 5px 15px;
			background: #fff;
		}

		.input-group-text {
			background: transparent;
			border: none;
			color: #e66a00;
		}

		.form-control {
			border: none;
			box-shadow: none;
		}

		.form-control:focus {
			box-shadow: none;
		}

		.btn-main {
			background: linear-gradient(to right, #ff7a18, #ffb347);
			border: none;
			border-radius: 30px;
			color: #fff;
			font-weight: bold;
			padding: 12px;
			font-size: 16px;
		}

		.btn-main:hover {
			opacity: 0.9;
		}

		.link {
			color: #e66a00;
			font-weight: 600;
			text-decoration: none;
			font-size: 14px;
		}

		.link:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>

<div class="d-flex justify-content-center align-items-center vh-100">
	<form class="login-box" action="admin/auth.php" method="post">

		<div class="text-center mb-4">
			<div class="logo">
				🍽️ Food Review Admin
			</div>
			<div class="subtitle">
				Only for Administrator
			</div>
		</div>

		<!-- ERROR MESSAGE (GIỮ LOGIC CŨ) -->
		<?php if(isset($_GET['error'])){ ?>
			<div class="alert alert-danger text-center">
				<?php echo htmlspecialchars($_GET['error']); ?>
			</div>
		<?php } ?>

		<!-- USERNAME -->
		<div class="mb-3 input-group">
			<span class="input-group-text">
				<i class="fa-regular fa-user"></i>
			</span>
			<input type="text"
			       class="form-control"
			       name="uname"
			       placeholder="Tên đăng nhập"
			       value="<?php echo isset($_GET['uname']) ? htmlspecialchars($_GET['uname']) : ''; ?>">
		</div>

		<!-- PASSWORD -->
		<div class="mb-4 input-group">
			<span class="input-group-text">
				<i class="fa-solid fa-lock"></i>
			</span>
			<input type="password"
			       class="form-control"
			       name="pass"
			       placeholder="Mật khẩu">
		</div>

		<button type="submit" class="btn btn-main w-100">
			Đăng nhập quản trị
		</button>

		<div class="text-center mt-3">
			<a href="login.php" class="link">← Quay lại User Login</a>
		</div>

	</form>
</div>

</body>
</html>
