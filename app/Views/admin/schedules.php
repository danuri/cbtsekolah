<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
		<h1 class="basalt-hero-title">Jadwal Ujian, Lokasi &amp; Token</h1>
		<p class="basalt-hero-desc">Admin membuat jadwal pelaksanaan, memilih paket Bank Soal yang sudah disiapkan Guru, dan menentukan Lokasi/Ruang Ujian.</p>
	</div>
</header>

<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3"><i aria-hidden="true" class="bi bi-plus-circle me-1 text-primary"></i>Buat Jadwal Ujian Baru</h2>
				<?php if (empty($ready_banks)): ?>
					<div role="alert" class="alert alert-warning basalt-alert basalt-alert-compact small mb-3">
						<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-exclamation-triangle"></i></span>
						<p class="basalt-alert-text mb-0">Belum ada Bank Soal berstatus <strong>Siap Digunakan</strong> dari Guru.</p>
					</div>
				<?php endif; ?>
				<form action="<?= base_url('admin/schedules/save') ?>" method="post">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Nama Jadwal / Sesi Ujian</label>
						<input type="text" name="exam_name" class="form-control" placeholder="Contoh: PAS Ganjil - Sesi 1 (Pagi)" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Pilih Bank Soal Guru (Status: Siap)</label>
						<select name="bank_id" class="form-select" required>
							<?php foreach ($ready_banks as $b): ?>
								<option value="<?= $b['id'] ?>">
									[<?= esc($b['subject_name']) ?>] <?= esc($b['title']) ?> (<?= (int) $b['total_questions'] ?> Soal - <?= esc($b['teacher_name']) ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label small fw-semibold">Waktu Mulai</label>
							<input type="datetime-local" name="start_time" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('-1 hour')) ?>" required>
						</div>
						<div class="col-6">
							<label class="form-label small fw-semibold">Batas Akhir</label>
							<input type="datetime-local" name="end_time" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+7 days')) ?>" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label small fw-semibold">Durasi (Menit)</label>
							<input type="number" name="duration_minutes" class="form-control" value="90" min="5" required>
						</div>
						<div class="col-6">
							<label class="form-label small fw-semibold">Maks. Pindah Tab</label>
							<input type="number" name="max_violations" class="form-control" value="3" min="1" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Target Kelas Peserta</label>
						<div class="border rounded-3 p-2">
							<?php foreach ($classes as $c): ?>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="target_classes[]" value="<?= $c['id'] ?>" id="cls_<?= $c['id'] ?>" checked>
									<label class="form-check-label small" for="cls_<?= $c['id'] ?>"><?= esc($c['name']) ?></label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Lokasi / Ruang Ujian yang Diizinkan</label>
						<div class="border rounded-3 p-2">
							<?php foreach ($rooms as $r): ?>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="target_rooms[]" value="<?= $r['id'] ?>" id="rm_<?= $r['id'] ?>" checked>
									<label class="form-check-label small" for="rm_<?= $r['id'] ?>"><?= esc($r['name']) ?> (<?= esc($r['location_note']) ?>)</label>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="mb-3">
						<div class="form-check form-switch mb-1">
							<input class="form-check-input" type="checkbox" name="randomize_questions" value="1" id="randQ" checked>
							<label class="form-check-label small" for="randQ">Acak Urutan Nomor Soal per Siswa</label>
						</div>
						<div class="form-check form-switch mb-1">
							<input class="form-check-input" type="checkbox" name="randomize_options" value="1" id="randO" checked>
							<label class="form-check-label small" for="randO">Acak Pilihan Jawaban PG</label>
						</div>
						<div class="form-check form-switch">
							<input class="form-check-input" type="checkbox" name="show_score" value="1" id="showS" checked>
							<label class="form-check-label small" for="showS">Tampilkan Nilai ke Siswa Setelah Selesai</label>
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100">
						<i aria-hidden="true" class="bi bi-key me-1"></i>Terbitkan Jadwal &amp; Generate Token
					</button>
				</form>
			</div>
		</section>
	</div>

	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Jadwal Ujian &amp; Token Aktif</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr>
								<th>Jadwal &amp; Bank Soal</th>
								<th>Lokasi &amp; Kelas</th>
								<th>Waktu &amp; Durasi</th>
								<th>Token Ujian</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$classMap = array_column($classes, 'name', 'id');
							$roomMap  = array_column($rooms, 'name', 'id');
							?>
							<?php foreach ($schedules as $s): ?>
								<?php
								$tClasses = json_decode($s['target_classes_json'] ?? '[]', true) ?: [];
								$tRooms   = json_decode($s['target_rooms_json'] ?? '[]', true) ?: [];
								?>
								<tr>
									<td>
										<div class="fw-bold"><?= esc($s['exam_name']) ?></div>
										<div class="small text-primary fw-medium"><?= esc($s['subject_name']) ?> — <?= esc($s['bank_title']) ?></div>
										<div class="small text-body-secondary">Oleh: <?= esc($s['teacher_name']) ?> (<?= (int) $s['total_questions'] ?> Soal)</div>
									</td>
									<td class="small">
										<div class="mb-1">
											<strong>Lokasi:</strong>
											<?php foreach ($tRooms as $rid): ?>
												<span class="badge bg-primary-subtle text-primary"><?= esc($roomMap[$rid] ?? $rid) ?></span>
											<?php endforeach; ?>
										</div>
										<div>
											<strong>Kelas:</strong>
											<?php foreach ($tClasses as $cid): ?>
												<span class="badge bg-secondary-subtle text-body-emphasis"><?= esc($classMap[$cid] ?? $cid) ?></span>
											<?php endforeach; ?>
										</div>
									</td>
									<td class="small">
										<div><?= esc($s['start_time']) ?></div>
										<div class="text-body-secondary">s/d <?= esc($s['end_time']) ?></div>
										<span class="badge bg-secondary-subtle text-body-emphasis mt-1"><?= (int) $s['duration_minutes'] ?> Menit</span>
									</td>
									<td>
										<div class="d-flex align-items-center gap-1">
											<span class="badge bg-primary-subtle text-primary fs-6 font-monospace px-3 py-2"><?= esc($s['token']) ?></span>
											<form action="<?= base_url('admin/schedules/regenerate-token/' . $s['id']) ?>" method="post">
												<button aria-label="Acak Ulang Token" class="btn btn-sm btn-icon btn-outline-secondary">
													<i aria-hidden="true" class="bi bi-arrow-clockwise"></i>
												</button>
											</form>
										</div>
									</td>
									<td>
										<div class="d-flex flex-column gap-1">
											<a href="<?= base_url('admin/monitor?schedule_id=' . $s['id']) ?>" class="btn btn-outline-secondary btn-sm">
												<i aria-hidden="true" class="bi bi-broadcast me-1"></i>Monitoring
											</a>
											<form action="<?= base_url('admin/schedules/delete/' . $s['id']) ?>" method="post" onsubmit="return confirm('Hapus jadwal ini?')">
												<button class="btn btn-outline-danger btn-sm w-100">Hapus</button>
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
