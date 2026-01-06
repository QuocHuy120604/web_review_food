<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Food Review | Login</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

	<style>
		body {
			min-height: 100vh;
			background:
				linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
				url("https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg")
				no-repeat center center / cover;
			font-family: 'Segoe UI', sans-serif;
		}

		.food-card {
			max-width: 420px;
			width: 100%;
			background: #fffaf5;
			border-radius: 20px;
			padding: 35px;
			box-shadow: 0 20px 40px rgba(0,0,0,0.35);
		}

		.food-title {
			color: #d35400;
			font-weight: 800;
		}

		.food-subtitle {
			font-size: 14px;
			color: #8d6e63;
		}

		.form-control {
			border-radius: 30px;
			padding-left: 45px;
		}

		.input-icon {
			position: absolute;
			top: 50%;
			left: 18px;
			transform: translateY(-50%);
			color: #d35400;
		}

		.btn-food {
			background: linear-gradient(135deg, #e67e22, #d35400);
			border-radius: 30px;
			border: none;
			font-weight: bold;
		}

		.food-link {
			color: #d35400;
			font-weight: 600;
			text-decoration: none;
		}

		.food-link:hover {
			text-decoration: underline;
		}

		.admin-link {
			font-size: 13px;
			color: #6d4c41;
			text-decoration: none;
		}
	</style>
</head>

<body>
	<div class="d-flex justify-content-center align-items-center vh-100">
		<form class="food-card" action="php/login.php" method="post">

			<h3 class="text-center food-title mb-1">🍽️ Food Review</h3>
			<p class="text-center food-subtitle mb-4">
				Đăng nhập để chia sẻ trải nghiệm ẩm thực
			</p>

			<!-- ERROR MESSAGE (GIỮ NGUYÊN LOGIC CŨ) -->
			<?php if(isset($_GET['error'])){ ?>
				<div class="alert alert-danger text-center">
					<?php echo htmlspecialchars($_GET['error']); ?>
				</div>
			<?php } ?>

			<!-- USERNAME -->
			<div class="mb-3 position-relative">
				<i class="bi bi-person input-icon"></i>
				<input type="text"
					   class="form-control"
					   name="username"
					   placeholder="Tên đăng nhập"
					   value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>">
			</div>

			<!-- PASSWORD -->
			<div class="mb-3 position-relative">
				<i class="bi bi-lock input-icon"></i>
				<input type="password"
					   class="form-control"
					   name="pass"
					   placeholder="Mật khẩu">
			</div>

			<!-- SUBMIT -->
			<button type="submit" class="btn btn-food text-white w-100 py-2 mt-2">
				Bắt đầu thưởng thức 🍜
			</button>

			<!-- LINKS -->
			<div class="text-center mt-3">
				<a href="signup.php" class="food-link">Đăng ký</a> |
				<a href="blogfood.php" class="food-link">Xem đánh giá</a>
			</div>

			<div class="text-center mt-2">
				<a href="admin-login.php" class="admin-link">
					<i class="bi bi-shield-lock"></i> Admin Login
				</a>
			</div>

		</form>
	</div>
</body>
</html>
