<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
	<div class="col-md-8 col-lg-6">
		<section class="card basalt-box p-4 p-lg-5 text-center">
			<div class="mb-3">
				<span class="basalt-avatar basalt-avatar-lg bg-success-subtle text-success">
					<i aria-hidden="true" class="bi bi-check2-all fs-2"></i>
				</span>
			</div>

			<h1 class="h4 fw-bold mb-1">Ujian Telah Selesai!</h1>
			<p class="text-body-secondary small mb-4">
				Jawaban Anda pada <strong><?= esc($schedule['exam_name']) ?> (<?= esc($schedule['subject_name']) ?>)</strong> telah tersimpan dengan aman di server.
			</p>

			<?php if (! empty($schedule['show_score'])): ?>
				<div class="p-4 rounded-4 border mb-4">
					<div class="small text-body-secondary text-uppercase fw-semibold mb-1">Nilai Ujian Anda (Skala 0 - 100)</div>
					<div data-basalt-countup class="display-4 fw-bold text-primary mb-2"><?= number_format((float) $session['final_score'], 2) ?></div>

					<div class="d-flex justify-content-center gap-3 small text-body-secondary">
						<span>Poin Objektif: <strong><?= number_format((float) $session['objective_score'], 2) ?></strong></span>
						<span>·</span>
						<span>Poin Esai: <strong><?= number_format((float) $session['essay_score'], 2) ?></strong></span>
					</div>

					<?php if ($session['grading_status'] === 'pending_essay'): ?>
						<div class="mt-3">
							<span class="badge basalt-badge-as-dot bg-warning-subtle text-warning-emphasis px-3 py-2">
								Nilai Sementara — Menunggu Guru Mengoreksi Soal Esai
							</span>
						</div>
					<?php else: ?>
						<div class="mt-3">
							<span class="badge basalt-badge-as-dot bg-success-subtle text-success px-3 py-2">
								Status Nilai: FINAL
							</span>
						</div>
					<?php endif; ?>
				</div>
			<?php else: ?>
				<div role="note" class="alert alert-primary basalt-alert basalt-alert-compact small mb-4">
					<span aria-hidden="true" class="basalt-alert-icon"><i class="bi bi-info-circle"></i></span>
					<p class="basalt-alert-text mb-0">Sesuai kebijakan panitia ujian, nilai akhir tidak ditampilkan secara langsung di layar peserta.</p>
				</div>
			<?php endif; ?>

			<a href="<?= base_url('student/dashboard') ?>" class="btn btn-primary w-100">
				<i aria-hidden="true" class="bi bi-arrow-left me-1"></i>Kembali ke Beranda Siswa
			</a>
		</section>
	</div>
</div>

<?= $this->endSection() ?>
