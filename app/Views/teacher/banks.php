<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-journal-code"></i></span>
		<h1 class="basalt-hero-title">Bank Soal Saya</h1>
		<p class="basalt-hero-desc">Buat paket Bank Soal baru untuk mata pelajaran yang Anda ampu. Setelah diterbitkan, Admin dapat menjadwalkannya.</p>
	</div>
</header>

<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3"><i aria-hidden="true" class="bi bi-plus-circle me-1 text-primary"></i>Buat Paket Bank Soal Baru</h2>
				<form action="<?= base_url('teacher/banks/save') ?>" method="post">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Judul Paket Bank Soal</label>
						<input type="text" name="title" class="form-control" placeholder="Contoh: UAS Matematika Wajib Semester 1" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Mata Pelajaran</label>
						<select name="subject_id" class="form-select" required>
							<?php foreach ($subjects as $sub): ?>
								<option value="<?= $sub['id'] ?>">[<?= esc($sub['code']) ?>] <?= esc($sub['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Tingkat Kelas</label>
						<select name="grade_level" class="form-select" required>
							<option value="10">Kelas 10 (X)</option>
							<option value="11">Kelas 11 (XI)</option>
							<option value="12">Kelas 12 (XII)</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Keterangan / Kisi-kisi Singkat</label>
						<textarea name="description" rows="3" class="form-control" placeholder="Catatan untuk paket soal ini..."></textarea>
					</div>
					<button type="submit" class="btn btn-primary w-100">Buat &amp; Lanjut Input Soal</button>
				</form>
			</div>
		</section>
	</div>

	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Paket Bank Soal</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr>
								<th>Judul Paket</th>
								<th>Mapel &amp; Kelas</th>
								<th>Jumlah Soal</th>
								<th>Status</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($banks)): ?>
								<tr><td colspan="5" class="text-center text-body-secondary py-4">Belum ada paket bank soal.</td></tr>
							<?php endif; ?>
							<?php foreach ($banks as $b): ?>
								<tr>
									<td>
										<div class="fw-bold"><?= esc($b['title']) ?></div>
										<div class="small text-body-secondary"><?= esc($b['description']) ?></div>
									</td>
									<td>
										<div><span class="badge bg-primary-subtle text-primary"><?= esc($b['subject_code']) ?></span> <?= esc($b['subject_name']) ?></div>
										<div class="small text-body-secondary">Tingkat Kelas <?= esc($b['grade_level']) ?></div>
									</td>
									<td>
										<div class="fw-semibold"><?= (int) $b['total_questions'] ?> Butir</div>
										<div class="small text-body-secondary">Total Bobot: <?= number_format((float) $b['total_weight'], 1) ?></div>
									</td>
									<td>
										<?php if ($b['status'] === 'ready'): ?>
											<span class="badge basalt-badge-as-dot bg-success-subtle text-success">Siap Digunakan</span>
										<?php else: ?>
											<span class="badge bg-secondary-subtle text-secondary">Draft</span>
										<?php endif; ?>
									</td>
									<td>
										<div class="d-flex gap-1">
											<a href="<?= base_url('teacher/banks/' . $b['id']) ?>" class="btn btn-primary btn-sm">
												<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Input / Edit Soal
											</a>
											<form action="<?= base_url('teacher/banks/delete/' . $b['id']) ?>" method="post" onsubmit="return confirm('Hapus paket bank soal beserta seluruh butir soalnya?')">
												<button class="btn btn-outline-danger btn-sm">Hapus</button>
											</form>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
	</div>
</div>

<?= $this->endSection() ?>
