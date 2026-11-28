<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-journal-richtext"></i></span>
		<h1 class="basalt-hero-title">Beranda Guru Mata Pelajaran</h1>
		<p class="basalt-hero-desc">Kelola paket Bank Soal 6 tipe, wacana stimulus, serta koreksi esai dan analisis nilai siswa.</p>
	</div>
	<div class="basalt-hero-actions">
		<a href="<?= base_url('teacher/banks') ?>" class="btn btn-primary btn-sm">
			<i aria-hidden="true" class="bi bi-plus-lg me-1"></i>Kelola Bank Soal
		</a>
	</div>
</header>

<div class="row g-3 mb-4">
	<div class="col-md-4">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Jumlah paket bank soal yang Anda buat.">Total Paket Bank Soal</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-1"><i class="bi bi-journal-code"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($total_banks) ?></p>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Jumlah seluruh butir soal pada bank soal Anda.">Total Butir Soal</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-3"><i class="bi bi-list-check"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($total_questions) ?></p>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div data-basalt-lift class="card basalt-box db-kpi h-100">
			<div class="db-kpi-body">
				<div class="db-kpi-head">
					<p class="db-kpi-label" data-basalt-hint="Siswa yang telah selesai ujian dan menunggu penilaian esai manual.">Antrean Koreksi Esai</p>
					<span aria-hidden="true" class="db-kpi-icon db-tone-5"><i class="bi bi-pencil-square"></i></span>
				</div>
				<p data-basalt-countup class="db-kpi-value"><?= number_format($pending_essays) ?></p>
			</div>
		</div>
	</div>
</div>

<section class="card basalt-box">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="h6 fw-bold mb-0">Paket Bank Soal Saya</h2>
			<a href="<?= base_url('teacher/banks') ?>" class="btn btn-outline-secondary btn-sm">Kelola Semua</a>
		</div>
		<div class="table-responsive">
			<table class="table basalt-ledger align-middle mb-0">
				<thead>
					<tr>
						<th>Judul Bank Soal</th>
						<th>Mata Pelajaran</th>
						<th>Tingkat</th>
						<th>Jumlah Soal &amp; Bobot</th>
						<th>Tipe Esai</th>
						<th>Status Cache</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($banks)): ?>
						<tr><td colspan="7" class="text-center text-body-secondary py-4">Belum ada paket bank soal.</td></tr>
					<?php endif; ?>
					<?php foreach ($banks as $b): ?>
						<tr>
							<td class="fw-semibold"><?= esc($b['title']) ?></td>
							<td><span class="badge bg-primary-subtle text-primary me-1"><?= esc($b['subject_code']) ?></span> <?= esc($b['subject_name']) ?></td>
							<td>Kelas <?= esc($b['grade_level']) ?></td>
							<td><?= (int) $b['total_questions'] ?> Soal (<?= number_format((float) $b['total_weight'], 1) ?> Poin)</td>
							<td>
								<?php if ($b['has_essay']): ?>
									<span class="badge bg-warning-subtle text-warning-emphasis">Ada Esai</span>
								<?php else: ?>
									<span class="badge bg-secondary-subtle text-body-secondary">100% Objektif</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ($b['status'] === 'ready'): ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">Siap Digunakan (Cached)</span>
								<?php else: ?>
									<span class="badge bg-secondary-subtle text-secondary">Draft</span>
								<?php endif; ?>
							</td>
							<td>
								<a href="<?= base_url('teacher/banks/' . $b['id']) ?>" class="btn btn-outline-secondary btn-sm">
									<i aria-hidden="true" class="bi bi-sliders me-1"></i>Kelola Butir Soal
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
