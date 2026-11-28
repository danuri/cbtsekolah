<!doctype html>
<html lang="id" data-basalt-palette="dusk" data-bs-theme="light">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title><?= esc($title ?? 'Dashboard') ?> · CBT Sekolah</title>
		<meta name="description" content="Sistem Computer-Based Test (CBT) Sekolah Teroptimasi" />
		<meta name="theme-color" content="#6d3fe0" />

		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/bootstrap.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/basalt.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/pages/multipurpose/index.css') ?>" />

		<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/basalt/icons/basalt-mark.svg') ?>" />
	</head>
	<body class="basalt-doc">
		<?php
		$role     = (string) session()->get('role');
		$fullName = (string) session()->get('full_name');
		$username = (string) session()->get('username');
		$words    = preg_split('/\s+/', trim($fullName)) ?: ['U'];
		$initials = mb_strtoupper(mb_substr($words[0] ?? 'U', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
		$roleName = $role === 'admin' ? 'Administrator CBT' : ($role === 'teacher' ? 'Guru Mata Pelajaran' : 'Peserta Ujian (Siswa)');
		?>
		<a
			href="#basalt-stage"
			class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-primary text-white"
			>Lewati ke konten utama</a
		>

		<!-- Sidebar Menu Basalt -->
		<aside id="basalt-mainmenu" aria-label="Sidebar" class="basalt-mainmenu">
			<div class="basalt-mainmenu-top">
				<a aria-label="Ke Beranda CBT Sekolah" href="<?= base_url($role . '/dashboard') ?>" class="basalt-logo">
					<svg
						aria-hidden="true"
						xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 32 32"
						class="basalt-logo-art"
					>
						<defs>
							<linearGradient id="basalt-logo-fill" x1="0" y1="0" x2="1" y2="1">
								<stop offset="0%" class="basalt-logo-fade-a" />
								<stop offset="100%" class="basalt-logo-fade-b" />
							</linearGradient>
						</defs>
						<path
							fill="url(#basalt-logo-fill)"
							d="M2.75 27.5V17L5.5 15.5L8.25 17V27.5Z M9.75 27.5V10L12.5 8.5L15.25 10V27.5Z M16.75 27.5V13.5L19.5 12L22.25 13.5V27.5Z M23.75 27.5V6L26.5 4.5L29.25 6V27.5Z"
							class="basalt-logo-glyph"
						/>
					</svg>
					<span class="basalt-logo-word">CBT Sekolah</span>
					<span class="basalt-logo-plan"><?= esc(strtoupper($role)) ?></span>
				</a>

				<button
					data-basalt-menu-narrow
					aria-label="Kecilkan menu"
					aria-controls="basalt-mainmenu"
					aria-expanded="true"
					type="button"
					class="basalt-mainmenu-shrink"
				>
					<i aria-hidden="true" class="basalt-mainmenu-shrink-wide bi bi-layout-sidebar-inset"></i>
					<i aria-hidden="true" class="basalt-mainmenu-shrink-narrow bi bi-layout-sidebar-inset-reverse"></i>
				</button>
				<button
					data-basalt-chrome="menu-close"
					aria-label="Tutup menu"
					type="button"
					class="btn btn-sm btn-icon basalt-mainmenu-shut d-lg-none"
				>
					<i class="bi bi-x-lg"></i>
				</button>
			</div>

			<div role="search" aria-label="Cari menu" class="basalt-mainmenu-find">
				<label for="basalt-menu-search" class="visually-hidden">Cari halaman</label>
				<i aria-hidden="true" class="bi bi-search"></i>
				<input
					data-basalt-menu-search
					id="basalt-menu-search"
					type="search"
					placeholder="Cari menu halaman…"
					autocomplete="off"
					class="basalt-mainmenu-find-field"
					spellcheck="false"
				/>
				<button
					data-basalt-menu-clear
					aria-label="Bersihkan pencarian"
					type="button"
					class="basalt-mainmenu-find-reset"
					hidden
				>
					<i aria-hidden="true" class="bi bi-x-lg"></i>
				</button>
			</div>

			<nav aria-label="Menu Navigasi" class="basalt-mainmenu-scroll">
				<p data-basalt-menu-empty class="basalt-mainmenu-nomatch" hidden></p>
				<?= $this->include('layouts/partials_nav') ?>
			</nav>

			<div class="basalt-mainmenu-account">
				<span aria-hidden="true" class="basalt-mainmenu-face"><span><?= esc($initials) ?></span></span>
				<span class="basalt-mainmenu-account-text">
					<span class="basalt-mainmenu-person"><?= esc($fullName) ?></span>
					<span class="basalt-mainmenu-jobline"><?= esc($roleName) ?></span>
				</span>
				<a aria-label="Keluar" href="<?= base_url('logout') ?>" class="basalt-mainmenu-account-gear text-danger">
					<i aria-hidden="true" class="bi bi-box-arrow-right"></i>
				</a>
			</div>
		</aside>

		<div data-basalt-chrome="menu-close" aria-hidden="true" class="basalt-dim"></div>

		<!-- Main Frame Basalt -->
		<div class="basalt-frame">
			<header class="basalt-topbar">
				<div class="basalt-topbar-start">
					<button
						data-basalt-chrome="menu-open"
						aria-label="Buka menu navigasi"
						aria-controls="basalt-mainmenu"
						aria-expanded="false"
						type="button"
						class="btn btn-icon basalt-topbar-menubtn d-lg-none"
					>
						<i class="bi bi-list"></i>
					</button>
					<form data-basalt-chrome="search-form" role="search" class="basalt-find basalt-topbar-find" onsubmit="return false;">
						<label for="basalt-find" class="visually-hidden">Pencarian Cepat</label>
						<i aria-hidden="true" class="bi bi-search basalt-find-lens"></i>
						<input
							id="basalt-find"
							type="search"
							placeholder="Ketik untuk memfilter tabel di halaman ini…"
							autocomplete="off"
							class="form-control"
							oninput="filterPageTables(this.value)"
						/>
						<kbd class="basalt-find-hint">⌘K</kbd>
					</form>
				</div>

				<div class="basalt-topbar-end">
					<div class="basalt-topbar-tools">
						<button
							data-basalt-chrome="search"
							aria-label="Tampilkan kotak pencarian"
							type="button"
							class="btn btn-icon d-md-none"
						>
							<i class="bi bi-search"></i>
						</button>
						<button
							data-basalt-fullscreen
							data-bs-toggle="tooltip"
							data-bs-trigger="hover"
							data-bs-title="Layar Penuh"
							aria-pressed="false"
							aria-label="Layar Penuh"
							type="button"
							class="btn btn-icon basalt-fullscreen d-none d-md-inline-flex"
						>
							<i aria-hidden="true" class="bi bi-arrows-fullscreen basalt-fullscreen-enter"></i>
							<i aria-hidden="true" class="bi bi-fullscreen-exit basalt-fullscreen-exit"></i>
						</button>
						<button
							data-basalt-chrome="mode"
							aria-label="Ganti mode terang atau gelap"
							type="button"
							class="btn btn-icon basalt-modeswitch"
						>
							<i class="bi bi-brightness-high basalt-modeswitch-day"></i>
							<i class="bi bi-moon basalt-modeswitch-night"></i>
						</button>
					</div>

					<div class="dropdown basalt-topbar-account">
						<button
							data-bs-toggle="dropdown"
							aria-expanded="false"
							aria-label="Menu akun Anda"
							type="button"
							class="btn basalt-me"
						>
							<span class="basalt-avatar basalt-avatar-sm bg-primary-subtle text-primary fw-semibold"
								><?= esc($initials) ?></span
							>
							<span class="basalt-me-info d-none d-lg-flex">
								<span class="basalt-me-name"><?= esc($fullName) ?></span>
								<span class="basalt-me-job"><?= esc($roleName) ?> (<?= esc($username) ?>)</span>
							</span>
							<i class="bi bi-chevron-down d-none d-lg-inline"></i>
						</button>
						<ul class="dropdown-menu dropdown-menu-end basalt-tray basalt-tray-account">
							<li class="basalt-tray-top basalt-tray-me">
								<span class="basalt-avatar bg-primary-subtle text-primary fw-semibold"><?= esc($initials) ?></span>
								<div>
									<p class="mb-0 fw-semibold"><?= esc($fullName) ?></p>
									<small class="text-body-secondary"><?= esc($username) ?> · <?= esc($roleName) ?></small>
								</div>
							</li>
							<li><hr class="dropdown-divider" /></li>
							<li>
								<a href="<?= base_url($role . '/dashboard') ?>" class="dropdown-item">
									<i class="bi bi-grid-1x2"></i>Beranda Utama
								</a>
							</li>
							<li><hr class="dropdown-divider" /></li>
							<li>
								<a href="<?= base_url('logout') ?>" class="dropdown-item text-danger">
									<i class="bi bi-door-closed"></i>Keluar dari Sistem
								</a>
							</li>
						</ul>
					</div>
				</div>
			</header>

			<main id="basalt-stage" tabindex="-1" class="basalt-stage">
				<div data-basalt-motion class="container-fluid px-3 px-lg-4 py-4">
					<?php if (session()->getFlashdata('success')): ?>
						<div role="status" class="alert alert-success basalt-alert basalt-alert-compact mb-4">
							<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-check-circle-fill"></i></span>
							<p class="basalt-alert-text mb-0"><?= esc(session()->getFlashdata('success')) ?></p>
						</div>
					<?php endif; ?>

					<?php if (session()->getFlashdata('error')): ?>
						<div role="alert" class="alert alert-danger basalt-alert basalt-alert-compact mb-4">
							<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
							<p class="basalt-alert-text mb-0"><?= esc(session()->getFlashdata('error')) ?></p>
						</div>
					<?php endif; ?>

					<?= $this->renderSection('content') ?>
				</div>
			</main>

			<footer class="basalt-pagefoot">
				<p class="basalt-pagefoot-note">© <span data-basalt-chrome="year"></span> CBT Sekolah · High-Concurrency Exam System</p>
				<ul class="basalt-pagefoot-links">
					<li><a href="<?= base_url($role . '/dashboard') ?>">Dashboard</a></li>
					<li><a href="<?= base_url('logout') ?>">Keluar</a></li>
				</ul>
			</footer>
		</div>

		<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/appearance.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/menu.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/basalt.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/theme-picker.js') ?>" defer></script>
		<script>
			function filterPageTables(q) {
				const term = (q || '').trim().toLowerCase();
				document.querySelectorAll('table tbody tr').forEach((tr) => {
					if (!term) {
						tr.style.display = '';
						return;
					}
					const txt = (tr.textContent || '').toLowerCase();
					tr.style.display = txt.includes(term) ? '' : 'none';
				});
			}
		</script>
		<?= $this->renderSection('scripts') ?>
	</body>
</html>
