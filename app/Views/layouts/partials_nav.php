<?php
$role = (string) session()->get('role');
$uri  = uri_string();
$tab  = service('request')->getGet('tab') ?: '';
?>
<?php if ($role === 'admin'): ?>
	<div data-basalt-icon="bi-ui-radios-grid" class="basalt-menu-group">
		<button
			data-basalt-section-toggle
			aria-expanded="true"
			aria-controls="nav-admin-overview"
			type="button"
			class="basalt-menu-group-heading"
		>
			Operasional CBT<i aria-hidden="true" class="basalt-menu-group-caret bi bi-chevron-down"></i>
		</button>
		<ul id="nav-admin-overview" class="basalt-menu-links">
			<li>
				<?php $isDash = ($uri === 'admin' || str_starts_with($uri, 'admin/dashboard')); ?>
				<a
					<?= $isDash ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/dashboard') ?>"
					class="basalt-menu-entry <?= $isDash ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-grid-1x2"></i>
					<span class="basalt-menu-label">Beranda Admin</span>
				</a>
			</li>
			<li>
				<?php $isSch = str_starts_with($uri, 'admin/schedules'); ?>
				<a
					<?= $isSch ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/schedules') ?>"
					class="basalt-menu-entry <?= $isSch ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-calendar2-check"></i>
					<span class="basalt-menu-label">Jadwal &amp; Token Ujian</span>
				</a>
			</li>
			<li>
				<?php $isMon = str_starts_with($uri, 'admin/monitor'); ?>
				<a
					<?= $isMon ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/monitor') ?>"
					class="basalt-menu-entry <?= $isMon ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-broadcast"></i>
					<span class="basalt-menu-label">Monitoring Ruangan</span>
				</a>
			</li>
		</ul>
	</div>

	<div data-basalt-icon="bi-database" class="basalt-menu-group">
		<button
			data-basalt-section-toggle
			aria-expanded="true"
			aria-controls="nav-admin-master"
			type="button"
			class="basalt-menu-group-heading"
		>
			Master Data &amp; Lokasi<i aria-hidden="true" class="basalt-menu-group-caret bi bi-chevron-down"></i>
		</button>
		<ul id="nav-admin-master" class="basalt-menu-links">
			<?php $isMaster = str_starts_with($uri, 'admin/master'); ?>
			<li>
				<a
					<?= ($isMaster && ($tab === '' || $tab === 'rooms')) ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/master?tab=rooms') ?>"
					class="basalt-menu-entry <?= ($isMaster && ($tab === '' || $tab === 'rooms')) ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-geo-alt"></i>
					<span class="basalt-menu-label">Lokasi / Ruang Ujian</span>
				</a>
			</li>
			<li>
				<a
					<?= ($isMaster && $tab === 'classes') ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/master?tab=classes') ?>"
					class="basalt-menu-entry <?= ($isMaster && $tab === 'classes') ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-building"></i>
					<span class="basalt-menu-label">Data Kelas / Rombel</span>
				</a>
			</li>
			<li>
				<a
					<?= ($isMaster && $tab === 'subjects') ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/master?tab=subjects') ?>"
					class="basalt-menu-entry <?= ($isMaster && $tab === 'subjects') ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-book"></i>
					<span class="basalt-menu-label">Mata Pelajaran</span>
				</a>
			</li>
			<li>
				<a
					<?= ($isMaster && $tab === 'teachers') ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/master?tab=teachers') ?>"
					class="basalt-menu-entry <?= ($isMaster && $tab === 'teachers') ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-person-workspace"></i>
					<span class="basalt-menu-label">Data Guru</span>
				</a>
			</li>
			<li>
				<a
					<?= ($isMaster && $tab === 'students') ? 'aria-current="page"' : '' ?>
					href="<?= base_url('admin/master?tab=students') ?>"
					class="basalt-menu-entry <?= ($isMaster && $tab === 'students') ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-people"></i>
					<span class="basalt-menu-label">Siswa &amp; Plotting Ruang</span>
				</a>
			</li>
			<li>
				<a
					href="<?= base_url('admin/master/cards') ?>"
					target="_blank"
					rel="noopener"
					class="basalt-menu-entry"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-person-badge"></i>
					<span class="basalt-menu-label">Cetak Kartu Peserta</span>
					<i aria-hidden="true" class="basalt-menu-newtab bi bi-box-arrow-up-right"></i>
				</a>
			</li>
		</ul>
	</div>

<?php elseif ($role === 'teacher'): ?>
	<div data-basalt-icon="bi-journal-richtext" class="basalt-menu-group">
		<button
			data-basalt-section-toggle
			aria-expanded="true"
			aria-controls="nav-teacher-main"
			type="button"
			class="basalt-menu-group-heading"
		>
			Panel Guru Mapel<i aria-hidden="true" class="basalt-menu-group-caret bi bi-chevron-down"></i>
		</button>
		<ul id="nav-teacher-main" class="basalt-menu-links">
			<li>
				<?php $isTDash = ($uri === 'teacher' || str_starts_with($uri, 'teacher/dashboard')); ?>
				<a
					<?= $isTDash ? 'aria-current="page"' : '' ?>
					href="<?= base_url('teacher/dashboard') ?>"
					class="basalt-menu-entry <?= $isTDash ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-grid-1x2"></i>
					<span class="basalt-menu-label">Beranda Guru</span>
				</a>
			</li>
			<li>
				<?php $isBanks = str_starts_with($uri, 'teacher/banks'); ?>
				<a
					<?= $isBanks ? 'aria-current="page"' : '' ?>
					href="<?= base_url('teacher/banks') ?>"
					class="basalt-menu-entry <?= $isBanks ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-journal-code"></i>
					<span class="basalt-menu-label">Bank Soal (6 Tipe)</span>
				</a>
			</li>
			<li>
				<?php $isGrad = str_starts_with($uri, 'teacher/grading'); ?>
				<a
					<?= $isGrad ? 'aria-current="page"' : '' ?>
					href="<?= base_url('teacher/grading') ?>"
					class="basalt-menu-entry <?= $isGrad ? 'active' : '' ?>"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-check2-square"></i>
					<span class="basalt-menu-label">Koreksi &amp; Rekap Nilai</span>
				</a>
			</li>
		</ul>
	</div>

<?php elseif ($role === 'student'): ?>
	<div data-basalt-icon="bi-mortarboard" class="basalt-menu-group">
		<button
			data-basalt-section-toggle
			aria-expanded="true"
			aria-controls="nav-student-main"
			type="button"
			class="basalt-menu-group-heading"
		>
			Portal Peserta CBT<i aria-hidden="true" class="basalt-menu-group-caret bi bi-chevron-down"></i>
		</button>
		<ul id="nav-student-main" class="basalt-menu-links">
			<li>
				<a
					aria-current="page"
					href="<?= base_url('student/dashboard') ?>"
					class="basalt-menu-entry active"
				>
					<i aria-hidden="true" class="basalt-menu-glyph bi bi-laptop"></i>
					<span class="basalt-menu-label">Jadwal &amp; Ruang Ujian</span>
				</a>
			</li>
		</ul>
	</div>
<?php endif; ?>
