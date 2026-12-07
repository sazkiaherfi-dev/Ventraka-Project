<div id="navigation">
		<ul>
			<li><a href="index.php">Katalog</a></li>
			<li><a href="checkout.php">Keranjang</a></li>
			<?php if (isset($_SESSION['user_id'])): ?>
				<?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
					<li><a href="admin.php">Dashboard Admin</a></li>
					<li><a href="../../auth/switch_role.php?to=customer">Mode Customer</a></li>
				<?php else: ?>
					<li><a href="../../auth/switch_role.php?to=admin">Mode Admin</a></li>
				<?php endif; ?>
				<li><a href="../../auth/logout.php">Logout</a></li>
			<?php else: ?>
				<li><a href="login.php">Login</a></li>
				<li><a href="register.php">Register</a></li>
                <li><a href="/Ventraka-Project/auth/password.php">Ganti Password</a></li>
			<?php endif; ?>
		</ul>
	</div>