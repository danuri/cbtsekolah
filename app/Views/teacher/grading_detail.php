<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-award"></i></span>
		<h1 class="basalt-hero-title"><?= esc($schedule['exam_name']) ?></h1>
		<p class="basalt-hero-desc">
			Mapel: <strong><?= esc($schedule['subject_name']) ?></strong> · Bank Soal: <strong><?= esc($schedule['bank_title']) ?></strong> ·
			Total Bobot Maksimal: <strong><?= number_format((float) $schedule['total_weight'], 2) ?> Poin</strong>
		</p>
	</div>
	<div class="basalt-hero-actions d-flex gap-2">
		<a href="<?= base_url('teacher/grading') ?>" class="btn btn-outline-secondary btn-sm">
			<i aria-hidden="true" class="bi bi-arrow-left me-1"></i>Kembali
		</a>
		<a href="<?= base_url('teacher/grading/schedule/' . $schedule['id'] . '/export-csv') ?>" class="btn btn-primary btn-sm">
			<i aria-hidden="true" class="bi bi-download me-1"></i>Download Nilai (CSV/Excel)
		</a>
	</div>
</header>

<section class="card basalt-box">
	<div class="card-body">
		<h2 class="h6 fw-bold mb-3">Daftar Nilai &amp; Jawaban Esai Peserta (<?= count($sessions) ?> Siswa)</h2>
		<div class="table-responsive">
			<table class="table basalt-ledger align-middle mb-0">
				<thead>
					<tr>
						<th>NISN</th>
						<th>Nama Siswa &amp; Kelas</th>
						<th>Ruang</th>
						<th>Poin Objektif</th>
						<th>Poin Esai</th>
						<th>Nilai Akhir (0-100)</th>
						<th>Status Nilai</th>
						<th>Koreksi Jawaban Esai</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($sessions)): ?>
						<tr><td colspan="8" class="text-center text-body-secondary py-4">Belum ada siswa yang mengikuti jadwal ujian ini.</td></tr>
					<?php endif; ?>
					<?php foreach ($sessions as $s): ?>
						<?php
						$answers     = ! empty($s['answers_json']) ? json_decode($s['answers_json'], true) : [];
						$essayScores = ! empty($s['essay_scores_json']) ? json_decode($s['essay_scores_json'], true) : [];
						?>
						<tr>
							<td class="font-monospace fw-semibold"><?= esc($s['username']) ?></td>
							<td>
								<div class="d-flex align-items-center gap-2">
									<span data-basalt-avatar data-name="<?= esc($s['full_name']) ?>" aria-hidden="true" class="basalt-avatar basalt-avatar-sm"></span>
									<div>
										<div class="fw-semibold"><?= esc($s['full_name']) ?></div>
										<div class="small text-body-secondary"><?= esc($s['class_name']) ?></div>
									</div>
								</div>
							</td>
							<td><span class="badge bg-primary-subtle text-primary"><?= esc($s['room_name']) ?></span></td>
							<td><?= number_format((float) $s['objective_score'], 2) ?></td>
							<td><?= number_format((float) $s['essay_score'], 2) ?></td>
							<td><span class="fs-5 fw-bold text-primary"><?= number_format((float) $s['final_score'], 2) ?></span></td>
							<td>
								<?php if ($s['grading_status'] === 'final'): ?>
									<span class="badge basalt-badge-as-dot bg-success-subtle text-success">FINAL</span>
								<?php else: ?>
									<span class="badge basalt-badge-as-dot bg-warning-subtle text-warning-emphasis">Menunggu Esai</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if (empty($essay_questions)): ?>
									<span class="small text-body-secondary">Tidak ada soal esai</span>
								<?php else: ?>
									<form action="<?= base_url('teacher/grading/session/' . $s['id'] . '/grade-essay') ?>" method="post" class="p-2 rounded-3 border">
										<?php foreach ($essay_questions as $eq): ?>
											<?php
											$qId        = (string) $eq['id'];
											$stAnsEntry = $answers[$qId] ?? null;
											$stText     = is_array($stAnsEntry) && isset($stAnsEntry['val']) ? $stAnsEntry['val'] : (string) $stAnsEntry;
											$curScore   = $essayScores[$qId] ?? '';
											$maxW       = (float) $eq['weight'];
											?>
											<div class="mb-2 pb-2 border-bottom">
												<div class="small fw-semibold">Soal No. <?= (int) $eq['order_no'] ?> (Maks: <?= $maxW ?> Poin)</div>
												<div class="small p-2 rounded border my-1">
													<?= $stText !== '' ? nl2br(esc($stText)) : '<em class="text-body-secondary">Tidak dijawab</em>' ?>
												</div>
												<div class="input-group input-group-sm">
													<span class="input-group-text">Skor Poin (0 - <?= $maxW ?>)</span>
													<input type="number" step="0.25" min="0" max="<?= $maxW ?>" name="essay_scores[<?= $qId ?>]" class="form-control" value="<?= esc($curScore) ?>" required>
												</div>
											</div>
										<?php endforeach; ?>
										<button type="submit" class="btn btn-primary btn-sm w-100">Simpan Skor Esai &amp; Hitung Nilai Final</button>
									</form>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?= $this->endSection() ?>
