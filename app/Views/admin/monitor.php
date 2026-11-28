<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-broadcast"></i></span>
		<h1 class="basalt-hero-title">Monitoring Ruangan &amp; Pengawasan Peserta</h1>
		<p class="basalt-hero-desc">Pantau progres jawaban siswa per lokasi ruangan, reset login perangkat, atau buka kunci pelanggaran pindah tab.</p>
	</div>
	<?php if ($selected_schedule): ?>
		<div class="basalt-hero-actions d-flex flex-wrap align-items-center gap-2">
			<span class="badge bg-primary-subtle text-primary fs-6 font-monospace px-3 py-2">
				Token: <?= esc($selected_schedule['token']) ?>
			</span>
			<a href="<?= base_url('admin/monitor/print-attendance/' . $selected_schedule['id'] . '?room_id=' . $selected_room_id) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
				<i aria-hidden="true" class="bi bi-printer me-1"></i>Cetak Daftar Hadir &amp; Berita Acara
			</a>
		</div>
	<?php endif; ?>
</header>

<section class="card basalt-box mb-4">
	<div class="card-body">
		<form method="get" action="<?= base_url('admin/monitor') ?>" class="row g-3 align-items-end">
			<div class="col-md-6">
				<label class="form-label small fw-semibold">Pilih Jadwal Ujian</label>
				<select name="schedule_id" class="form-select" onchange="this.form.submit()">
					<?php foreach ($schedules as $s): ?>
						<option value="<?= $s['id'] ?>" <?= (int) $s['id'] === $selected_schedule_id ? 'selected' : '' ?>>
							<?= esc($s['exam_name']) ?> — <?= esc($s['subject_name']) ?> (Token: <?= esc($s['token']) ?>)
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label small fw-semibold">Filter Lokasi / Ruang Ujian</label>
				<select name="room_id" class="form-select" onchange="this.form.submit()">
					<option value="0">-- Semua Lokasi / Ruang Ujian --</option>
					<?php foreach ($rooms as $r): ?>
						<option value="<?= $r['id'] ?>" <?= (int) $r['id'] === $selected_room_id ? 'selected' : '' ?>>
							<?= esc($r['name']) ?> (<?= esc($r['location_note']) ?>)
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-primary w-100">
					<i aria-hidden="true" class="bi bi-arrow-clockwise me-1"></i>Segarkan
				</button>
			</div>
		</form>
	</div>
</section>

<section class="card basalt-box">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="h6 fw-bold mb-0">Daftar Peserta di Ruangan (<?= count($participants) ?> Siswa)</h2>
			<span class="small text-body-secondary">Sinkronisasi jawaban dilakukan secara batch hemat resource</span>
		</div>
		<div class="table-responsive">
			<table class="table basalt-ledger align-middle mb-0">
				<thead>
					<tr>
						<th>NISN / Username</th>
						<th>Nama Siswa &amp; Kelas</th>
						<th>Lokasi Ruang</th>
						<th>Status Ujian</th>
						<th>Progres Jawaban</th>
						<th>Pelanggaran Tab</th>
						<th>Nilai Akhir</th>
						<th>Kontrol Pengawas</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($participants)): ?>
						<tr><td colspan="8" class="text-center text-body-secondary py-4">Tidak ada peserta pada filter jadwal/ruangan ini.</td></tr>
					<?php endif; ?>
					<?php foreach ($participants as $p): ?>
						<?php
						$st   = $p['student'];
						$sess = $p['session'];
						$totQ = (int) ($selected_schedule['total_questions'] ?? 0);
						?>
						<tr>
							<td class="font-monospace fw-semibold"><?= esc($st['username']) ?></td>
							<td>
								<div class="d-flex align-items-center gap-2">
									<span data-basalt-avatar data-name="<?= esc($st['full_name']) ?>" aria-hidden="true" class="basalt-avatar basalt-avatar-sm"></span>
									<div>
										<div class="fw-semibold"><?= esc($st['full_name']) ?></div>
										<div class="small text-body-secondary">Kelas: <?= esc($st['class_name']) ?></div>
									</div>
								</div>
							</td>
							<td><span class="badge bg-primary-subtle text-primary"><?= esc($st['room_name'] ?? '-') ?></span></td>
							<td>
								<?php if (! $sess): ?>
									<span class="badge bg-secondary-subtle text-secondary">Belum Mulai</span>
								<?php elseif ($sess['status'] === 'ongoing'): ?>
									<span class="badge basalt-badge-as-dot bg-warning-subtle text-warning-emphasis">Sedang Mengerjakan</span>
								<?php elseif ($sess['status'] === 'locked'): ?>
									<span class="badge basalt-badge-as-dot bg-danger-subtle text-danger">Terkunci (Pelanggaran)</span>
								<?php elseif ($sess['status'] === 'completed'): ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">Selesai</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ($sess): ?>
									<div class="fw-semibold small"><?= $p['answered_count'] ?> / <?= $totQ ?> Soal</div>
									<div class="small text-body-secondary">Sync: <?= esc($sess['last_sync_at'] ?: $sess['started_at']) ?></div>
								<?php else: ?>
									<span class="text-body-secondary small">-</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ($sess && (int) $sess['violation_count'] > 0): ?>
									<span class="badge bg-danger-subtle text-danger"><?= (int) $sess['violation_count'] ?>x Keluar Tab</span>
								<?php else: ?>
									<span class="text-body-secondary small">0</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ($sess && $sess['status'] === 'completed'): ?>
									<span class="fw-bold text-primary"><?= number_format((float) $sess['final_score'], 2) ?></span>
									<?php if ($sess['grading_status'] === 'pending_essay'): ?>
										<span class="badge bg-warning-subtle text-warning-emphasis d-block mt-1">Menunggu Esai</span>
									<?php endif; ?>
								<?php else: ?>
									<span class="text-body-secondary small">-</span>
								<?php endif; ?>
							</td>
							<td>
								<div class="d-flex flex-wrap gap-1">
									<?php if (! empty($st['active_session_id'])): ?>
										<form action="<?= base_url('admin/monitor/reset-login/' . $st['id']) ?>" method="post">
											<button class="btn btn-outline-primary btn-sm">
												<i aria-hidden="true" class="bi bi-arrow-repeat me-1"></i>Reset Login
											</button>
										</form>
									<?php endif; ?>
									<?php if ($sess && $sess['status'] === 'locked'): ?>
										<form action="<?= base_url('admin/monitor/unlock-session/' . $sess['id']) ?>" method="post">
											<button class="btn btn-warning btn-sm fw-semibold">
												<i aria-hidden="true" class="bi bi-unlock me-1"></i>Buka Kunci
											</button>
										</form>
									<?php endif; ?>
									<?php if ($sess && in_array($sess['status'], ['ongoing', 'locked'], true)): ?>
										<form action="<?= base_url('admin/monitor/force-finish/' . $sess['id']) ?>" method="post" onsubmit="return confirm('Selesaikan paksa ujian siswa ini?')">
											<button class="btn btn-outline-danger btn-sm">Selesaikan</button>
										</form>
									<?php endif; ?>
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
