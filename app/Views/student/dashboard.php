<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-mortarboard"></i></span>
		<h1 class="basalt-hero-title">Halo, <?= esc($student['full_name']) ?></h1>
		<p class="basalt-hero-desc">
			NISN/Username: <strong><?= esc($student['username']) ?></strong> ·
			Kelas: <strong><?= esc($student['class_name'] ?? '-') ?></strong> ·
			Lokasi Ujian: <strong><?= esc($student['room_name'] ?? 'Belum Diatur') ?></strong>
		</p>
	</div>
	<dl class="basalt-hero-figures">
		<div class="basalt-hero-figure">
			<dt class="basalt-hero-label">Jadwal Tersedia</dt>
			<dd class="basalt-hero-value"><?= count($exams) ?></dd>
		</div>
	</dl>
</header>

<h2 class="h5 fw-bold mb-3">Jadwal Ujian untuk Kelas &amp; Lokasi Ruangan Anda</h2>

<div class="row g-3">
	<?php if (empty($exams)): ?>
		<div class="col-12">
			<div class="card basalt-box p-5 text-center text-body-secondary">
				<i aria-hidden="true" class="bi bi-calendar-x fs-1 mb-2"></i>
				<h3 class="h6">Belum Ada Jadwal Ujian Aktif</h3>
				<p class="small mb-0">Tidak ada jadwal ujian yang ditujukan untuk kelas dan lokasi ruang ujian Anda saat ini.</p>
			</div>
		</div>
	<?php endif; ?>

	<?php foreach ($exams as $ex): ?>
		<?php $sess = $ex['my_session']; ?>
		<div class="col-md-6 col-xl-4">
			<article data-basalt-lift class="card basalt-box h-100">
				<div class="card-body d-flex flex-column justify-content-between">
					<div>
						<div class="d-flex justify-content-between align-items-start mb-2">
							<span class="badge bg-primary-subtle text-primary"><?= esc($ex['subject_name']) ?></span>
							<span class="badge bg-secondary-subtle text-body-emphasis"><i aria-hidden="true" class="bi bi-clock me-1"></i><?= (int) $ex['duration_minutes'] ?> Menit</span>
						</div>
						<h3 class="h6 fw-bold mb-1"><?= esc($ex['exam_name']) ?></h3>
						<div class="small text-body-secondary mb-3"><?= esc($ex['bank_title']) ?> (<?= (int) $ex['total_questions'] ?> Soal)</div>

						<div class="small border p-2 rounded-3 mb-3">
							<div><i aria-hidden="true" class="bi bi-calendar-event me-1 text-primary"></i><strong>Mulai:</strong> <?= esc($ex['start_time']) ?></div>
							<div><i aria-hidden="true" class="bi bi-calendar-check me-1 text-secondary"></i><strong>Batas:</strong> <?= esc($ex['end_time']) ?></div>
						</div>
					</div>

					<div>
						<?php if (! $sess): ?>
							<button type="button" class="btn btn-primary w-100"
									onclick="openTokenModal(<?= (int) $ex['id'] ?>, '<?= esc(addslashes($ex['exam_name'])) ?>')">
								<i aria-hidden="true" class="bi bi-key me-1"></i>Masukkan Token &amp; Mulai
							</button>
						<?php elseif ($sess['status'] === 'ongoing'): ?>
							<a href="<?= base_url('student/exam/play/' . $sess['id']) ?>" class="btn btn-warning fw-semibold w-100">
								<i aria-hidden="true" class="bi bi-play-fill me-1"></i>Lanjutkan Ujian
							</a>
						<?php elseif ($sess['status'] === 'locked'): ?>
							<div role="alert" class="alert alert-danger basalt-alert basalt-alert-compact py-2 px-3 small mb-0">
								<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-lock-fill"></i></span>
								<p class="basalt-alert-text mb-0"><strong>Terkunci!</strong> Anda terdeteksi keluar layar ujian <?= (int) $sess['violation_count'] ?>x. Hubungi Pengawas Ruangan.</p>
							</div>
						<?php elseif ($sess['status'] === 'completed'): ?>
							<a href="<?= base_url('student/exam/result/' . $sess['id']) ?>" class="btn btn-outline-success w-100">
								<i aria-hidden="true" class="bi bi-check-circle me-1"></i>Selesai — Lihat Status / Nilai
							</a>
						<?php endif; ?>
					</div>
				</div>
			</article>
		</div>
	<?php endforeach; ?>
</div>

<!-- Token Modal -->
<div class="modal fade" id="tokenModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form action="<?= base_url('student/exam/start') ?>" method="post">
				<div class="modal-header">
					<h3 class="modal-title h6 fw-bold" id="tokenModalTitle">Konfirmasi Token Ujian</h3>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="schedule_id" id="modalScheduleId">
					<p class="small text-body-secondary mb-3">
						Masukkan <strong>6 karakter Token Ujian</strong> yang diberikan oleh Pengawas Ruangan. Selama ujian berlangsung, dilarang berpindah tab atau keluar dari browser.
					</p>
					<input type="text" name="token" class="form-control form-control-lg text-center font-monospace fw-bold text-uppercase"
						   placeholder="CBT26A" maxlength="10" required autofocus>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Mulai Kerjakan Sekarang</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openTokenModal(scheduleId, examName) {
	document.getElementById('modalScheduleId').value = scheduleId;
	document.getElementById('tokenModalTitle').textContent = 'Mulai: ' + examName;
	const modal = new bootstrap.Modal(document.getElementById('tokenModal'));
	modal.show();
}
</script>
<?= $this->endSection() ?>
