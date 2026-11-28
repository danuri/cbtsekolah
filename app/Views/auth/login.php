<!doctype html>
<html lang="id" data-basalt-palette="dusk" data-bs-theme="light">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title>Masuk · CBT Sekolah</title>
		<meta name="description" content="Masuk ke Sistem Computer-Based Test (CBT) Sekolah untuk Siswa, Guru, dan Admin." />
		<meta name="theme-color" content="#6d3fe0" />

		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/bootstrap.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/basalt.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/pages/multipurpose/sign-in.css') ?>" />

		<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/basalt/icons/basalt-mark.svg') ?>" />
	</head>
	<body class="basalt-doc signin-body signin-body-daylight">
		<div class="signin-page">
			<div data-signin-sky class="signin-sky">
				<div aria-hidden="true" class="signin-sky-art">
					<i class="signin-sky-stars"></i>
					<i class="signin-sky-stars signin-sky-stars-b"></i>
					<i class="signin-sky-sun"></i>
					<i class="signin-sky-clouds"></i>
					<svg aria-hidden="true" class="signin-sky-hills" viewBox="0 0 1440 230" preserveAspectRatio="none">
						<path
							d="M0 120 C160 60 300 90 440 70 S720 20 880 60 S1180 110 1300 70 S1420 60 1440 70 V230 H0Z"
							class="signin-hill-back"
						/>
						<path
							d="M0 160 C180 120 320 150 520 125 S820 100 980 135 S1260 170 1440 130 V230 H0Z"
							class="signin-hill-mid"
						/>
						<path
							d="M0 200 C240 170 480 190 720 182 S1200 170 1440 196 V230 H0Z"
							class="signin-hill-front"
						/>
					</svg>
				</div>
				<header class="signin-top">
					<a aria-label="Beranda CBT Sekolah" href="<?= base_url('/') ?>" class="signin-brand">
						<svg aria-hidden="true" viewBox="0 0 32 32">
							<path
								d="M2.75 27.5V17L5.5 15.5L8.25 17V27.5Z M9.75 27.5V10L12.5 8.5L15.25 10V27.5Z M16.75 27.5V13.5L19.5 12L22.25 13.5V27.5Z M23.75 27.5V6L26.5 4.5L29.25 6V27.5Z"
							/>
						</svg>
						<span>CBT Sekolah</span>
					</a>
					<button
						data-basalt-chrome="mode"
						aria-label="Ganti tema terang atau gelap"
						type="button"
						class="signin-theme-toggle"
					>
						<i class="bi bi-moon"></i>
						<i class="bi bi-brightness-high"></i>
					</button>
				</header>
				<section aria-label="Sambutan" class="signin-intro">
					<p data-signin-clock class="signin-eyebrow">Computer-Based Test</p>
					<h1 data-signin-greeting="" class="signin-title">Selamat datang.</h1>
				</section>
			</div>

			<main class="signin-main">
				<?php if (session()->getFlashdata('error')): ?>
					<div role="alert" class="alert alert-danger basalt-alert basalt-alert-compact mb-3">
						<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
						<p class="basalt-alert-text mb-0"><?= esc(session()->getFlashdata('error')) ?></p>
					</div>
				<?php endif; ?>

				<?php if (session()->getFlashdata('success')): ?>
					<div role="status" class="alert alert-success basalt-alert basalt-alert-compact mb-3">
						<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-check-circle-fill"></i></span>
						<p class="basalt-alert-text mb-0"><?= esc(session()->getFlashdata('success')) ?></p>
					</div>
				<?php endif; ?>

				<form action="<?= base_url('login') ?>" method="post">
					<div class="signin-row">
						<div class="signin-field">
							<div class="signin-label"><label for="usernameInput">Username / NISN / NIP</label></div>
							<div class="signin-box">
								<input
									id="usernameInput"
									type="text"
									name="username"
									value="<?= esc(old('username')) ?>"
									placeholder="Masukkan NISN, NIP, atau username"
									autocomplete="username"
									class="form-control"
									required
									autofocus
								/>
							</div>
						</div>
						<div class="signin-field">
							<div class="signin-label">
								<label for="login-password">Kata Sandi</label>
							</div>
							<div class="signin-box">
								<input
									data-signin-password
									id="login-password"
									type="password"
									name="password"
									placeholder="Masukkan kata sandi"
									autocomplete="current-password"
									class="form-control"
									required
								/>
								<button
									data-signin-password-toggle="login-password"
									aria-label="Tampilkan kata sandi"
									type="button"
									class="signin-toggle-pw"
								>
									<i class="bi bi-eye"></i>
								</button>
							</div>
						</div>
						<div class="signin-row-go">
							<button type="submit" class="signin-btn">
								<span>Masuk</span><i class="bi bi-arrow-right"></i>
							</button>
						</div>
					</div>

					<div class="signin-sub">
						<label class="signin-check">
							<input id="keep-signed-in" type="checkbox" checked /> Kunci sesi perangkat tunggal (Single-Device Lock)
						</label>
						<button
							data-signin-others
							aria-expanded="true"
							aria-controls="login-others"
							type="button"
							class="signin-linkbtn"
						>
							Akun Demo Cepat <i class="bi bi-chevron-down"></i>
						</button>
					</div>

					<div id="login-others" class="signin-others">
						<button type="button" class="signin-other" data-demo-user="admin" data-demo-pass="admin123">
							<i class="bi bi-shield-lock"></i>Admin Panitia
						</button>
						<button type="button" class="signin-other" data-demo-user="guru1" data-demo-pass="guru123">
							<i class="bi bi-journal-richtext"></i>Guru Mapel
						</button>
						<button type="button" class="signin-other" data-demo-user="siswa1" data-demo-pass="siswa123">
							<i class="bi bi-mortarboard"></i>Siswa 1 (Lab 1)
						</button>
						<button type="button" class="signin-other" data-demo-user="siswa2" data-demo-pass="siswa123">
							<i class="bi bi-mortarboard"></i>Siswa 2 (Lab 1)
						</button>
					</div>
				</form>
			</main>

			<footer class="signin-foot">
				Sistem Ujian Berbasis Komputer (CBT) Sekolah<span class="signin-foot-sep">&middot;</span>Token Jadwal Demo Aktif: <strong>CBT26A</strong>
			</footer>
		</div>

		<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/appearance.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/pages/multipurpose/sign-in.js') ?>" defer></script>
		<script>
			document.addEventListener('DOMContentLoaded', () => {
				document.querySelectorAll('[data-demo-user]').forEach((btn) => {
					btn.addEventListener('click', () => {
						document.getElementById('usernameInput').value = btn.getAttribute('data-demo-user');
						document.getElementById('login-password').value = btn.getAttribute('data-demo-pass');
					});
				});
			});
		</script>
	</body>
</html>
