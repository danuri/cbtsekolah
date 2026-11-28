<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-check2-square"></i></span>
		<h1 class="basalt-hero-title">Koreksi Esai &amp; Rekap Nilai Ujian</h1>
		<p class="basalt-hero-desc">Soal objektif dinilai otomatis saat siswa selesai. Jika paket soal mengandung Esai, berikan skor esai di sini agar nilai berstatus FINAL.</p>
	</div>
</header>

<section class="card basalt-box">
	<div class="card-body">
		<h2 class="h6 fw-bold mb-3">Daftar Jadwal Ujian dari Bank Soal Anda</h2>
		<div class="table-responsive">
			<table class="table basalt-ledger align-middle mb-0">
				<thead>
					<tr>
						<th>Jadwal Ujian</th>
						<th>Mata Pelajaran &amp; Paket Soal</th>
						<th>Jumlah Peserta</th>
						<th>Status Koreksi Esai</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($schedules)): ?>
						<tr><td colspan="5" class="text-center text-body-secondary py-4">Belum ada jadwal ujian untuk bank soal Anda.</td></tr>
					<?php endif; ?>
					<?php foreach ($schedules as $s): ?>
						<tr>
							<td class="fw-bold"><?= esc($s['exam_name']) ?></td>
							<td>
								<div class="fw-medium"><?= esc($s['subject_name']) ?></div>
								<div class="small text-body-secondary"><?= esc($s['bank_title']) ?></div>
							</td>
							<td><?= (int) $s['total_participants'] ?> Siswa</td>
							<td>
								<?php if (! $s['has_essay']): ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">100% Otomatis (Tanpa Esai)</span>
								<?php elseif ($s['pending_essays'] > 0): ?>
									<span class="badge basalt-badge-as-dot bg-warning-subtle text-warning-emphasis"><?= (int) $s['pending_essays'] ?> Siswa Menunggu Koreksi Esai</span>
								<?php else: ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">Semua Esai Terkoreksi</span>
								<?php endif; ?>
							</td>
							<td>
								<div class="d-flex gap-1">
									<a href="<?= base_url('teacher/grading/schedule/' . $s['id']) ?>" class="btn btn-primary btn-sm">
										<i aria-hidden="true" class="bi bi-journal-check me-1"></i>Buka Rekap &amp; Koreksi
									</a>
									<a href="<?= base_url('teacher/grading/schedule/' . $s['id'] . '/export-csv') ?>" class="btn btn-outline-secondary btn-sm">
										<i aria-hidden="true" class="bi bi-download me-1"></i>Export CSV
									</a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?= $this->endSection() ?>
