<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-journal-check"></i></span>
		<h1 class="basalt-hero-title"><?= esc($bank['title']) ?></h1>
		<p class="basalt-hero-desc">
			Mapel: <strong><?= esc($bank['subject_name']) ?></strong> · Kelas <?= esc($bank['grade_level']) ?> ·
			Total: <strong><?= (int) $bank['total_questions'] ?> Soal</strong> (Bobot: <strong><?= number_format((float) $bank['total_weight'], 2) ?> Poin</strong>)
		</p>
	</div>
	<div class="basalt-hero-actions d-flex flex-wrap gap-2">
		<a href="<?= base_url('teacher/banks') ?>" class="btn btn-outline-secondary btn-sm">
			<i aria-hidden="true" class="bi bi-arrow-left me-1"></i>Kembali
		</a>
		<button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#importXlsxModal">
			<i aria-hidden="true" class="bi bi-file-earmark-arrow-up me-1"></i>Import Excel (.xlsx)
		</button>
		<a href="<?= base_url('teacher/banks/' . $bank['id'] . '/export-xlsx') ?>" class="btn btn-outline-success btn-sm">
			<i aria-hidden="true" class="bi bi-file-earmark-excel me-1"></i>Export (.xlsx)
		</a>
		<button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#stimulusModal">
			<i aria-hidden="true" class="bi bi-file-earmark-richtext me-1"></i>Wacana / Stimulus (<?= count($stimuli) ?>)
		</button>
		<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/publish') ?>" method="post">
			<?php if ($bank['status'] === 'draft'): ?>
				<input type="hidden" name="status" value="ready">
				<button type="submit" class="btn btn-success btn-sm fw-semibold">
					<i aria-hidden="true" class="bi bi-rocket-takeoff me-1"></i>Terbitkan (Compile JSON Cache)
				</button>
			<?php else: ?>
				<input type="hidden" name="status" value="draft">
				<button type="submit" class="btn btn-outline-warning btn-sm">
					<i aria-hidden="true" class="bi bi-pencil me-1"></i>Kembalikan ke Draft
				</button>
			<?php endif; ?>
		</form>
	</div>
</header>

<div class="row g-4">
	<!-- Left Column: Interactive 6-Type Question Editor (Create & Edit) -->
	<div class="col-lg-5">
		<section class="card basalt-box" id="questionEditorCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="qFormTitle">
						<i aria-hidden="true" class="bi bi-plus-circle text-primary me-1"></i>Tambah Butir Soal Baru (6 Tipe)
					</h2>
					<button type="button" id="qCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetQuestionForm()">Batal Edit</button>
				</div>

				<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/question/save') ?>" method="post" enctype="multipart/form-data" id="questionForm">
					<input type="hidden" name="id" id="qId">
					<div class="row g-2 mb-3">
						<div class="col-8">
							<label class="form-label small fw-semibold">Tipe Soal</label>
							<select name="question_type" id="qTypeSelect" class="form-select" onchange="switchQuestionType(this.value)" required>
								<option value="single_choice">1. Pilihan Ganda Biasa (1 Jawaban)</option>
								<option value="multiple_choice">2. Pilihan Ganda Kompleks (&gt;1 Jawaban)</option>
								<option value="true_false">3. Benar / Salah Majemuk (Tabel Pernyataan)</option>
								<option value="matching">4. Menjodohkan (Premis &amp; Respon)</option>
								<option value="short_answer">5. Isian Singkat (Auto-Grade)</option>
								<option value="essay">6. Uraian / Esai (Koreksi Guru)</option>
							</select>
						</div>
						<div class="col-4">
							<label class="form-label small fw-semibold">Bobot Poin</label>
							<input type="number" step="0.5" name="weight" id="qWeight" class="form-control" value="2.0" min="0.5" required>
						</div>
					</div>

					<div class="row g-2 mb-3">
						<div class="col-4">
							<label class="form-label small fw-semibold">No. Urut</label>
							<input type="number" name="order_no" id="qOrderNo" class="form-control" value="<?= count($questions) + 1 ?>" required>
						</div>
						<div class="col-8">
							<label class="form-label small fw-semibold">Hubungkan Wacana (Opsional)</label>
							<select name="stimulus_id" id="qStimulusId" class="form-select">
								<option value="">-- Tanpa Wacana / Mandiri --</option>
								<?php foreach ($stimuli as $st): ?>
									<option value="<?= $st['id'] ?>"><?= esc($st['title']) ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<div class="mb-3">
						<label class="form-label small fw-semibold">Pertanyaan / Narasi Soal</label>
						<textarea name="question_text" id="qText" rows="3" class="form-control" placeholder="Tulis pertanyaan di sini (mendukung HTML & rumus)..." required></textarea>
					</div>

					<div class="mb-3">
						<label class="form-label small fw-semibold">
							<i aria-hidden="true" class="bi bi-image me-1 text-primary"></i>Gambar Pendukung Soal <span class="text-body-secondary fw-normal">(Opsional - JPG/PNG/WebP)</span>
						</label>
						<input type="file" name="media_file" id="qMediaFile" class="form-control form-control-sm" accept="image/*">
						<div id="qCurrentMediaWrap" class="mt-2 p-2 border rounded-2 d-none">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<a href="#" target="_blank" id="qCurrentMediaLink" class="small text-decoration-none">
									<i aria-hidden="true" class="bi bi-eye me-1"></i>Lihat Gambar Saat Ini
								</a>
								<div class="form-check mb-0">
									<input class="form-check-input" type="checkbox" name="remove_media" value="1" id="qRemoveMedia">
									<label class="form-check-label small text-danger" for="qRemoveMedia">Hapus Gambar</label>
								</div>
							</div>
						</div>
					</div>

					<!-- Dynamic Panel 1 & 2: Single Choice & Multiple Choice -->
					<div id="panel_choices" class="q-type-panel mb-3">
						<label class="form-label small fw-semibold">Pilihan Jawaban &amp; Kunci</label>
						<?php foreach (['A', 'B', 'C', 'D', 'E'] as $idx => $letter): ?>
							<div class="input-group input-group-sm mb-2">
								<span class="input-group-text fw-bold"><?= $letter ?></span>
								<input type="text" name="opt_<?= $letter ?>" id="opt_<?= $letter ?>" class="form-control" placeholder="Teks pilihan <?= $letter ?> <?= $letter === 'E' ? '(opsional)' : '' ?>">
								<div class="input-group-text">
									<input class="form-check-input mt-0 single-key-radio" type="radio" name="single_correct" id="single_<?= $letter ?>" value="<?= $letter ?>" <?= $idx === 0 ? 'checked' : '' ?> title="Kunci Jawaban">
									<input class="form-check-input mt-0 multi-key-check d-none" type="checkbox" name="multi_correct[]" id="multi_<?= $letter ?>" value="<?= $letter ?>" <?= $idx < 2 ? 'checked' : '' ?> title="Kunci Jawaban Kompleks">
									<span class="ms-1 small">Kunci</span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<!-- Dynamic Panel 3: True / False -->
					<div id="panel_true_false" class="q-type-panel mb-3 d-none">
						<label class="form-label small fw-semibold">Daftar Pernyataan Benar / Salah</label>
						<?php for ($i = 1; $i <= 4; $i++): ?>
							<div class="input-group input-group-sm mb-2">
								<span class="input-group-text"><?= $i ?></span>
								<input type="text" name="tf_stmt_<?= $i ?>" id="tf_stmt_<?= $i ?>" class="form-control" placeholder="Pernyataan ke-<?= $i ?>">
								<select name="tf_ans_<?= $i ?>" id="tf_ans_<?= $i ?>" class="form-select">
									<option value="T">Benar</option>
									<option value="F">Salah</option>
								</select>
							</div>
						<?php endfor; ?>
					</div>

					<!-- Dynamic Panel 4: Matching -->
					<div id="panel_matching" class="q-type-panel mb-3 d-none">
						<label class="form-label small fw-semibold">Pasangan Premis (Kiri) &amp; Respon Kunci (Kanan)</label>
						<?php for ($i = 1; $i <= 4; $i++): ?>
							<div class="input-group input-group-sm mb-2">
								<input type="text" name="match_p_<?= $i ?>" id="match_p_<?= $i ?>" class="form-control" placeholder="Premis <?= $i ?>">
								<span class="input-group-text">&rarr;</span>
								<input type="text" name="match_r_<?= $i ?>" id="match_r_<?= $i ?>" class="form-control" placeholder="Pasangan Benar <?= $i ?>">
							</div>
						<?php endfor; ?>
					</div>

					<!-- Dynamic Panel 5: Short Answer -->
					<div id="panel_short_answer" class="q-type-panel mb-3 d-none">
						<label class="form-label small fw-semibold">Kunci Jawaban Singkat (Pisahkan variasi jawaban benar dengan koma)</label>
						<input type="text" name="short_answers" id="short_answers" class="form-control" placeholder="Contoh: Soekarno, Ir. Soekarno, Bung Karno">
					</div>

					<!-- Dynamic Panel 6: Essay -->
					<div id="panel_essay" class="q-type-panel mb-3 d-none">
						<label class="form-label small fw-semibold">Pedoman Penskoran / Rubrik Esai</label>
						<textarea name="essay_rubric" id="essay_rubric" rows="2" class="form-control" placeholder="Contoh: Menyebutkan 3 faktor utama beserta penjelasan lengkap"></textarea>
					</div>

					<button type="submit" class="btn btn-primary w-100" id="qSubmitBtn">
						<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Simpan Butir Soal
					</button>
				</form>
			</div>
		</section>
	</div>

	<!-- Right Column: List of Questions in Bank -->
	<div class="col-lg-7">
		<?php
		$typeLabels = [
			'single_choice'   => ['label' => 'Pilihan Ganda', 'badge' => 'bg-primary-subtle text-primary'],
			'multiple_choice' => ['label' => 'PG Kompleks', 'badge' => 'bg-info-subtle text-info-emphasis'],
			'true_false'      => ['label' => 'Benar / Salah', 'badge' => 'bg-success-subtle text-success'],
			'matching'        => ['label' => 'Menjodohkan', 'badge' => 'bg-success-subtle text-success'],
			'short_answer'    => ['label' => 'Isian Singkat', 'badge' => 'bg-warning-subtle text-warning-emphasis'],
			'essay'           => ['label' => 'Uraian / Esai', 'badge' => 'bg-danger-subtle text-danger'],
		];
		$stimMap = array_column($stimuli, null, 'id');
		?>

		<?php if (empty($questions)): ?>
			<div class="card basalt-box p-5 text-center text-body-secondary">
				<i aria-hidden="true" class="bi bi-journal-plus fs-1 mb-2"></i>
				<h3 class="h6">Belum Ada Butir Soal</h3>
				<p class="small mb-3">Gunakan formulir di sebelah kiri atau klik tombol <strong>Import Excel (.xlsx)</strong> untuk mengimpor soal secara massal.</p>
				<div>
					<button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#importXlsxModal">
						<i aria-hidden="true" class="bi bi-file-earmark-arrow-up me-1"></i>Import Soal dari Excel (.xlsx)
					</button>
				</div>
			</div>
		<?php endif; ?>

		<?php foreach ($questions as $idx => $q): ?>
			<?php
			$tInfo = $typeLabels[$q['question_type']] ?? ['label' => $q['question_type'], 'badge' => 'bg-primary-subtle text-primary'];
			$opts  = ! empty($q['options_json']) ? json_decode($q['options_json'], true) : null;
			$key   = ! empty($q['answer_key_json']) ? json_decode($q['answer_key_json'], true) : null;
			$stim  = (! empty($q['stimulus_id']) && isset($stimMap[$q['stimulus_id']])) ? $stimMap[$q['stimulus_id']] : null;
			?>
			<article class="card basalt-box mb-3">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
						<div class="d-flex flex-wrap align-items-center gap-2">
							<span class="badge bg-primary">No. <?= $idx + 1 ?></span>
							<span class="badge <?= $tInfo['badge'] ?>"><?= $tInfo['label'] ?></span>
							<span class="badge bg-secondary-subtle text-body-emphasis">Bobot: <?= number_format((float) $q['weight'], 1) ?> Poin</span>
							<?php if (! empty($q['media_path'])): ?>
								<span class="badge bg-info-subtle text-info-emphasis"><i aria-hidden="true" class="bi bi-image me-1"></i>Bergambar</span>
							<?php endif; ?>
						</div>
						<div class="d-flex gap-1">
							<button type="button" class="btn btn-sm btn-outline-primary"
								onclick='editQuestion(<?= json_encode([
									"id"            => $q["id"],
									"stimulus_id"   => $q["stimulus_id"],
									"order_no"      => $q["order_no"],
									"question_type" => $q["question_type"],
									"question_text" => $q["question_text"],
									"media_path"    => $q["media_path"],
									"options"       => $opts,
									"answer_key"    => $key,
									"weight"        => $q["weight"],
								], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
								<i aria-hidden="true" class="bi bi-pencil-square"></i> Edit
							</button>
							<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/question/delete/' . $q['id']) ?>" method="post" onsubmit="return confirm('Hapus butir soal ini?')">
								<button class="btn btn-sm btn-outline-danger">
									<i aria-hidden="true" class="bi bi-trash"></i> Hapus
								</button>
							</form>
						</div>
					</div>

					<?php if ($stim): ?>
						<div class="p-3 mb-3 rounded-3 border-start border-4 border-primary bg-body-tertiary small">
							<div class="fw-bold text-primary mb-1"><i aria-hidden="true" class="bi bi-book-half me-1"></i><?= esc($stim['title']) ?></div>
							<div><?= $stim['content_html'] ?></div>
							<?php if (! empty($stim['media_path'])): ?>
								<div class="mt-2">
									<img src="<?= base_url($stim['media_path']) ?>" alt="Gambar Wacana" class="img-fluid rounded border" style="max-height: 180px;">
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="mb-2 fw-medium"><?= $q['question_text'] ?></div>

					<?php if (! empty($q['media_path'])): ?>
						<div class="mb-3">
							<img src="<?= base_url($q['media_path']) ?>" alt="Gambar Soal No <?= $idx + 1 ?>" class="img-fluid rounded-3 border" style="max-height: 220px;">
						</div>
					<?php endif; ?>

					<?php if (in_array($q['question_type'], ['single_choice', 'multiple_choice'], true) && is_array($opts)): ?>
						<div class="small">
							<?php foreach ($opts as $o): ?>
								<?php
								$isKey = ($q['question_type'] === 'single_choice' && (string) $key === (string) $o['id'])
									|| ($q['question_type'] === 'multiple_choice' && is_array($key) && in_array((string) $o['id'], $key, true));
								?>
								<div class="py-2 px-3 rounded-2 mb-1 border <?= $isKey ? 'bg-success-subtle text-success border-success-subtle fw-semibold' : '' ?>">
									<strong><?= esc($o['id']) ?>.</strong> <?= esc($o['text']) ?>
									<?php if ($isKey): ?>
										<span class="badge bg-success ms-2"><i aria-hidden="true" class="bi bi-check-lg"></i> Kunci</span>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php elseif ($q['question_type'] === 'true_false' && is_array($opts)): ?>
						<table class="table table-sm basalt-ledger small mb-0">
							<thead><tr><th>Pernyataan</th><th>Kunci</th></tr></thead>
							<tbody>
								<?php foreach ($opts as $o): ?>
									<tr>
										<td><?= esc($o['text']) ?></td>
										<td class="fw-bold text-success"><?= ($key[$o['id']] ?? 'T') === 'T' ? 'Benar' : 'Salah' ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php elseif ($q['question_type'] === 'matching' && is_array($opts)): ?>
						<div class="small p-2 rounded-2 border">
							<?php
							$rMap = array_column($opts['responses'] ?? [], 'text', 'id');
							foreach (($opts['premises'] ?? []) as $p):
								$targetR = $key[$p['id']] ?? '';
							?>
								<div class="py-1">
									<strong><?= esc($p['text']) ?></strong> &rarr; <span class="badge bg-success-subtle text-success"><?= esc($rMap[$targetR] ?? $targetR) ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php elseif ($q['question_type'] === 'short_answer'): ?>
						<div class="small bg-success-subtle text-success p-2 rounded-2">
							<strong>Kunci Isian Singkat:</strong> <?= esc(is_array($key) ? implode(' / ', $key) : (string) $key) ?>
						</div>
					<?php elseif ($q['question_type'] === 'essay'): ?>
						<div class="small bg-warning-subtle text-warning-emphasis p-2 rounded-2">
							<strong>Pedoman/Rubrik Esai:</strong> <?= esc((string) $key) ?>
						</div>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</div>

<!-- Modal Import Excel (.xlsx) -->
<div class="modal fade" id="importXlsxModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/import-xlsx') ?>" method="post" enctype="multipart/form-data">
				<div class="modal-header">
					<h2 class="modal-title h6 fw-bold">
						<i aria-hidden="true" class="bi bi-file-earmark-excel text-success me-1"></i>Import Butir Soal dari Excel (.xlsx)
					</h2>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
				</div>
				<div class="modal-body">
					<div class="p-3 rounded-3 border bg-body-tertiary mb-3">
						<div class="small fw-semibold mb-1">1. Gunakan Template Resmi 6 Tipe Soal</div>
						<p class="small text-body-secondary mb-2">
							Template sudah dilengkapi contoh untuk tipe soal <code>PG</code>, <code>PGK</code>, <code>BS</code>, <code>JODOH</code>, <code>ISIAN</code>, dan <code>ESAI</code> beserta kolom Wacana.
						</p>
						<a href="<?= base_url('teacher/banks/template-xlsx') ?>" class="btn btn-outline-primary btn-sm">
							<i aria-hidden="true" class="bi bi-download me-1"></i>Download Template Excel (.xlsx)
						</a>
					</div>

					<div class="mb-3">
						<label class="form-label small fw-semibold">2. Pilih File Excel (.xlsx)</label>
						<input type="file" name="xlsx_file" class="form-control" accept=".xlsx" required>
					</div>

					<div class="mb-2">
						<label class="form-label small fw-semibold">3. Mode Import</label>
						<div class="form-check mb-1">
							<input class="form-check-input" type="radio" name="import_mode" id="modeAppend" value="append" checked>
							<label class="form-check-label small" for="modeAppend">
								<strong>Tambahkan (Append)</strong> — Tambahkan ke daftar soal yang sudah ada di bank soal ini
							</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" type="radio" name="import_mode" id="modeReplace" value="replace">
							<label class="form-check-label small text-danger" for="modeReplace">
								<strong>Ganti Semua (Replace)</strong> — Hapus seluruh soal lama di bank soal ini dan ganti dengan isi file Excel
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">
						<i aria-hidden="true" class="bi bi-cloud-arrow-up me-1"></i>Mulai Import Soal
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Wacana / Stimulus -->
<div class="modal fade" id="stimulusModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h2 class="modal-title h6 fw-bold" id="stimFormTitle">Kelola Wacana / Stimulus Bacaan Berseri</h2>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
			</div>
			<div class="modal-body">
				<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/stimulus/save') ?>" method="post" enctype="multipart/form-data" class="mb-4" id="stimulusForm">
					<input type="hidden" name="id" id="stimId">
					<div class="mb-2">
						<label class="form-label small fw-semibold">Judul Wacana / Stimulus</label>
						<input type="text" name="title" id="stimTitle" class="form-control" placeholder="Contoh: Wacana 1: Teks Eksposisi Perubahan Iklim" required>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Isi Teks Wacana / Tabel / Informasi</label>
						<textarea name="content_html" id="stimContent" rows="4" class="form-control" placeholder="Tulis bacaan wacana yang akan tampil di atas beberapa soal..." required></textarea>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Gambar Wacana (Opsional)</label>
						<input type="file" name="media_file" id="stimMediaFile" class="form-control form-control-sm" accept="image/*">
						<div id="stimCurrentMediaWrap" class="mt-2 p-2 border rounded-2 d-none">
							<div class="d-flex align-items-center justify-content-between">
								<a href="#" target="_blank" id="stimCurrentMediaLink" class="small text-decoration-none">Lihat Gambar Wacana Saat Ini</a>
								<div class="form-check mb-0">
									<input class="form-check-input" type="checkbox" name="remove_media" value="1" id="stimRemoveMedia">
									<label class="form-check-label small text-danger" for="stimRemoveMedia">Hapus Gambar</label>
								</div>
							</div>
						</div>
					</div>
					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary btn-sm" id="stimSubmitBtn">Simpan Wacana</button>
						<button type="button" class="btn btn-outline-secondary btn-sm d-none" id="stimCancelBtn" onclick="resetStimulusForm()">Batal Edit</button>
					</div>
				</form>

				<h3 class="h6 fw-bold small text-body-secondary">Daftar Wacana Tersimpan:</h3>
				<?php foreach ($stimuli as $st): ?>
					<div class="border rounded-3 p-2 mb-2 d-flex justify-content-between align-items-start gap-2">
						<div>
							<div class="fw-bold small"><?= esc($st['title']) ?></div>
							<div class="small text-body-secondary"><?= $st['content_html'] ?></div>
							<?php if (! empty($st['media_path'])): ?>
								<div class="mt-1">
									<img src="<?= base_url($st['media_path']) ?>" alt="Gambar Wacana" class="img-fluid rounded border" style="max-height: 110px;">
								</div>
							<?php endif; ?>
						</div>
						<div class="d-flex gap-1 flex-shrink-0">
							<button type="button" class="btn btn-sm btn-outline-primary"
								onclick='editStimulus(<?= json_encode($st, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
								Edit
							</button>
							<form action="<?= base_url('teacher/banks/' . $bank['id'] . '/stimulus/delete/' . $st['id']) ?>" method="post">
								<button class="btn btn-sm btn-outline-danger">Hapus</button>
							</form>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const DEFAULT_NEXT_ORDER = <?= count($questions) + 1 ?>;
const BASE_URL = '<?= rtrim(base_url(), '/') ?>/';

function switchQuestionType(type) {
	document.querySelectorAll('.q-type-panel').forEach(el => el.classList.add('d-none'));
	const singleRadios = document.querySelectorAll('.single-key-radio');
	const multiChecks  = document.querySelectorAll('.multi-key-check');

	if (type === 'single_choice' || type === 'multiple_choice') {
		document.getElementById('panel_choices').classList.remove('d-none');
		if (type === 'single_choice') {
			singleRadios.forEach(r => r.classList.remove('d-none'));
			multiChecks.forEach(c => c.classList.add('d-none'));
		} else {
			singleRadios.forEach(r => r.classList.add('d-none'));
			multiChecks.forEach(c => c.classList.remove('d-none'));
		}
	} else if (type === 'true_false') {
		document.getElementById('panel_true_false').classList.remove('d-none');
	} else if (type === 'matching') {
		document.getElementById('panel_matching').classList.remove('d-none');
	} else if (type === 'short_answer') {
		document.getElementById('panel_short_answer').classList.remove('d-none');
	} else if (type === 'essay') {
		document.getElementById('panel_essay').classList.remove('d-none');
	}
}

function editQuestion(q) {
	resetQuestionForm(false);
	document.getElementById('qId').value = q.id;
	document.getElementById('qTypeSelect').value = q.question_type;
	switchQuestionType(q.question_type);

	document.getElementById('qWeight').value = q.weight || 1.0;
	document.getElementById('qOrderNo').value = q.order_no || 1;
	document.getElementById('qStimulusId').value = q.stimulus_id || '';
	document.getElementById('qText').value = q.question_text || '';

	const mediaWrap = document.getElementById('qCurrentMediaWrap');
	const mediaLink = document.getElementById('qCurrentMediaLink');
	document.getElementById('qRemoveMedia').checked = false;
	if (q.media_path) {
		mediaWrap.classList.remove('d-none');
		mediaLink.href = BASE_URL + q.media_path;
	} else {
		mediaWrap.classList.add('d-none');
	}

	const opts = q.options;
	const key  = q.answer_key;

	if (q.question_type === 'single_choice' || q.question_type === 'multiple_choice') {
		['A', 'B', 'C', 'D', 'E'].forEach(letter => {
			document.getElementById('opt_' + letter).value = '';
			document.getElementById('single_' + letter).checked = false;
			document.getElementById('multi_' + letter).checked = false;
		});
		if (Array.isArray(opts)) {
			opts.forEach(o => {
				const el = document.getElementById('opt_' + o.id);
				if (el) el.value = o.text || '';
			});
		}
		if (q.question_type === 'single_choice' && key) {
			const r = document.getElementById('single_' + key);
			if (r) r.checked = true;
		} else if (q.question_type === 'multiple_choice' && Array.isArray(key)) {
			key.forEach(k => {
				const c = document.getElementById('multi_' + k);
				if (c) c.checked = true;
			});
		}
	} else if (q.question_type === 'true_false') {
		for (let i = 1; i <= 4; i++) {
			document.getElementById('tf_stmt_' + i).value = '';
			document.getElementById('tf_ans_' + i).value = 'T';
		}
		if (Array.isArray(opts)) {
			opts.forEach((o, idx) => {
				const num = idx + 1;
				if (num <= 4) {
					document.getElementById('tf_stmt_' + num).value = o.text || '';
					if (key && key[o.id]) {
						document.getElementById('tf_ans_' + num).value = key[o.id];
					}
				}
			});
		}
	} else if (q.question_type === 'matching') {
		for (let i = 1; i <= 4; i++) {
			document.getElementById('match_p_' + i).value = '';
			document.getElementById('match_r_' + i).value = '';
		}
		if (opts && Array.isArray(opts.premises)) {
			const rMap = {};
			(opts.responses || []).forEach(r => { rMap[r.id] = r.text; });
			opts.premises.forEach((p, idx) => {
				const num = idx + 1;
				if (num <= 4) {
					document.getElementById('match_p_' + num).value = p.text || '';
					const targetRid = (key && key[p.id]) ? key[p.id] : ('R' + num);
					document.getElementById('match_r_' + num).value = rMap[targetRid] || '';
				}
			});
		}
	} else if (q.question_type === 'short_answer') {
		document.getElementById('short_answers').value = Array.isArray(key) ? key.join(', ') : (key || '');
	} else if (q.question_type === 'essay') {
		document.getElementById('essay_rubric').value = key || '';
	}

	document.getElementById('qFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square text-primary me-1"></i>Edit Butir Soal No. ' + (q.order_no || '');
	document.getElementById('qSubmitBtn').innerHTML = '<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Perbarui Butir Soal';
	document.getElementById('qCancelBtn').classList.remove('d-none');
	document.getElementById('questionEditorCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetQuestionForm(scroll = false) {
	document.getElementById('questionForm').reset();
	document.getElementById('qId').value = '';
	document.getElementById('qOrderNo').value = DEFAULT_NEXT_ORDER;
	document.getElementById('qCurrentMediaWrap').classList.add('d-none');
	switchQuestionType('single_choice');
	document.getElementById('qFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-plus-circle text-primary me-1"></i>Tambah Butir Soal Baru (6 Tipe)';
	document.getElementById('qSubmitBtn').innerHTML = '<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Simpan Butir Soal';
	document.getElementById('qCancelBtn').classList.add('d-none');
}

function editStimulus(st) {
	document.getElementById('stimId').value = st.id;
	document.getElementById('stimTitle').value = st.title || '';
	document.getElementById('stimContent').value = st.content_html || '';
	const wrap = document.getElementById('stimCurrentMediaWrap');
	const link = document.getElementById('stimCurrentMediaLink');
	document.getElementById('stimRemoveMedia').checked = false;
	if (st.media_path) {
		wrap.classList.remove('d-none');
		link.href = BASE_URL + st.media_path;
	} else {
		wrap.classList.add('d-none');
	}
	document.getElementById('stimSubmitBtn').textContent = 'Perbarui Wacana';
	document.getElementById('stimCancelBtn').classList.remove('d-none');
	document.getElementById('stimTitle').focus();
}

function resetStimulusForm() {
	document.getElementById('stimulusForm').reset();
	document.getElementById('stimId').value = '';
	document.getElementById('stimCurrentMediaWrap').classList.add('d-none');
	document.getElementById('stimSubmitBtn').textContent = 'Simpan Wacana';
	document.getElementById('stimCancelBtn').classList.add('d-none');
}
</script>
<?= $this->endSection() ?>
