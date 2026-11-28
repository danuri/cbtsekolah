<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-grid-1x2"></i></span>
		<h1 class="basalt-hero-title">Beranda Operasional Admin</h1>
		<p class="basalt-hero-desc">Kelola lokasi ruang ujian, penjadwalan, token sesi, dan pantau peserta secara langsung.</p>
	</div>
	<div class="basalt-hero-actions d-flex gap-2">
		<a href="<?= base_url('admin/schedules') ?>" class="btn btn-primary btn-sm">
			<i aria-hidden="true" class="bi bi-plus-lg me-1"></i>Buat Jadwal Ujian
		</a>
		<a href="<?= base_url('admin/monitor') ?>" class="btn btn-outline-secondary btn-sm">
			<i aria-hidden="true" class="bi bi-broadcast me-1"></i>Monitoring Ruang
		</a>
	</div>
</header>

<div class="row g-3 mb-4">
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Jumlah seluruh akun peserta ujian terdaftar.">Total Siswa</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-1"><i class="bi bi-people"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($total_students) ?></p>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Jumlah guru pembuat paket bank soal.">Total Guru</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-2"><i class="bi bi-person-workspace"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($total_teachers) ?></p>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Ruang lab atau kelas lokasi ujian yang terdaftar.">Lokasi Ruang</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-3"><i class="bi bi-geo-alt"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($total_rooms) ?></p>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Bank soal guru yang sudah diterbitkan & di-cache.">Bank Soal Siap</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-4"><i class="bi bi-journal-check"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($ready_banks) ?></p>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Jadwal ujian yang sedang aktif saat ini.">Jadwal Aktif</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-5"><i class="bi bi-calendar2-check"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($active_schedules) ?></p>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-4 col-xl-2">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Peserta yang sedang mengerjakan soal saat ini.">Sedang Ujian</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-6"><i class="bi bi-laptop"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($ongoing_sessions) ?></p>
			</div>
		</div>
	</div>
</div>

<section class="card basalt-box">
	<div class="card-body">
		<header class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
			<div>
				<h2 class="h5 mb-1">Jadwal Ujian Terbaru</h2>
				<p class="text-body-secondary small mb-0">Daftar jadwal ujian yang telah diatur oleh Admin beserta token sesi aktif.</p>
			</div>
			<a href="<?= base_url('admin/schedules') ?>" class="btn btn-outline-secondary btn-sm">Kelola Semua Jadwal</a>
		</header>
		<div class="table-responsive">
			<table class="table basalt-ledger align-middle mb-0">
				<thead>
					<tr>
						<th scope="col">Nama Ujian</th>
						<th scope="col">Mata Pelajaran &amp; Bank Soal</th>
						<th scope="col">Waktu Pelaksanaan</th>
						<th scope="col">Durasi</th>
						<th scope="col">Token Sesi</th>
						<th scope="col">Status</th>
						<th scope="col">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($schedules)): ?>
						<tr><td colspan="7" class="text-center text-body-secondary py-4">Belum ada jadwal ujian.</td></tr>
					<?php endif; ?>
					<?php foreach ($schedules as $s): ?>
						<tr>
							<td class="fw-semibold"><?= esc($s['exam_name']) ?></td>
							<td>
								<div class="fw-medium"><?= esc($s['subject_name']) ?></div>
								<div class="small text-body-secondary"><?= esc($s['bank_title']) ?></div>
							</td>
							<td class="small">
								<div>Mulai: <?= esc($s['start_time']) ?></div>
								<div class="text-body-secondary">Selesai: <?= esc($s['end_time']) ?></div>
							</td>
							<td><?= (int) $s['duration_minutes'] ?> Menit</td>
							<td>
								<span class="badge bg-primary-subtle text-primary font-monospace fs-6 px-3 py-2"><?= esc($s['token']) ?></span>
							</td>
							<td>
								<?php if ($s['is_active']): ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">Aktif</span>
								<?php else: ?>
									<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td>
								<a href="<?= base_url('admin/monitor?schedule_id=' . $s['id']) ?>" class="btn btn-outline-secondary btn-sm">
									<i aria-hidden="true" class="bi bi-broadcast me-1"></i>Pantau Ruang
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?= $this->endSection() ?>
