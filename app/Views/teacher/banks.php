<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-journal-code"></i></span>
		<h1 class="basalt-hero-title">Bank Soal Saya</h1>
		<p class="basalt-hero-desc">Buat paket Bank Soal baru atau langsung import seluruh butir soal (6 Tipe) dari file Microsoft Excel (<code>.xlsx</code>).</p>
	</div>
	<div class="basalt-hero-actions">
		<a href="<?= base_url('teacher/banks/template-xlsx') ?>" class="btn btn-outline-primary btn-sm">
			<i aria-hidden="true" class="bi bi-file-earmark-excel me-1"></i>Download Template Excel (.xlsx)
		</a>
	</div>
</header>

<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box" id="bankFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="bankFormTitle"><i aria-hidden="true" class="bi bi-plus-circle me-1 text-primary"></i>Buat Paket Bank Soal Baru</h2>
					<button type="button" id="bankCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetBankForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('teacher/banks/save') ?>" method="post" enctype="multipart/form-data" id="bankForm">
					<input type="hidden" name="id" id="bankId">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Judul Paket Bank Soal</label>
						<input type="text" name="title" id="bankTitle" class="form-control" placeholder="Contoh: UAS Matematika Wajib Semester 1" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Mata Pelajaran</label>
						<select name="subject_id" id="bankSubjectId" class="form-select" required>
							<?php foreach ($subjects as $sub): ?>
								<option value="<?= $sub['id'] ?>">[<?= esc($sub['code']) ?>] <?= esc($sub['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Tingkat Kelas</label>
						<select name="grade_level" id="bankGrade" class="form-select" required>
							<option value="10">Kelas 10 (X)</option>
							<option value="11">Kelas 11 (XI)</option>
							<option value="12">Kelas 12 (XII)</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Keterangan / Kisi-kisi Singkat</label>
						<textarea name="description" id="bankDesc" rows="2" class="form-control" placeholder="Catatan untuk paket soal ini..."></textarea>
					</div>
					<div class="mb-3 p-3 rounded-3 border bg-body-tertiary">
						<div class="d-flex justify-content-between align-items-center mb-1">
							<label class="form-label small fw-semibold mb-0">
								<i aria-hidden="true" class="bi bi-file-earmark-excel text-success me-1"></i>Langsung Import Soal (.xlsx) <span class="text-body-secondary fw-normal">(Opsional)</span>
							</label>
						</div>
						<input type="file" name="xlsx_file" id="bankXlsxFile" class="form-control form-control-sm mb-2" accept=".xlsx">
						<div class="small text-body-secondary">
							Jika diisi file <code>.xlsx</code>, butir soal otomatis dimasukkan ke paket bank soal ini.
							<a href="<?= base_url('teacher/banks/template-xlsx') ?>" class="fw-semibold text-decoration-none">Unduh Template Contoh</a>.
						</div>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="bankSubmitBtn">
						<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Buat &amp; Simpan Bank Soal
					</button>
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
										<div class="d-flex flex-wrap gap-1">
											<a href="<?= base_url('teacher/banks/' . $b['id']) ?>" class="btn btn-primary btn-sm">
												<i aria-hidden="true" class="bi bi-list-check me-1"></i>Kelola Soal
											</a>
											<a href="<?= base_url('teacher/banks/' . $b['id'] . '/export-xlsx') ?>" class="btn btn-outline-success btn-sm" title="Export ke Excel (.xlsx)">
												<i aria-hidden="true" class="bi bi-file-earmark-excel"></i>
											</a>
											<button type="button" class="btn btn-outline-primary btn-sm"
												onclick='editBank(<?= json_encode([
													"id"          => $b["id"],
													"title"       => $b["title"],
													"subject_id"  => $b["subject_id"],
													"grade_level" => $b["grade_level"],
													"description" => $b["description"],
												], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
												<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit Info
											</button>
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

<?= $this->section('scripts') ?>
<script>
function editBank(b) {
	document.getElementById('bankId').value = b.id;
	document.getElementById('bankTitle').value = b.title || '';
	document.getElementById('bankSubjectId').value = b.subject_id;
	document.getElementById('bankGrade').value = b.grade_level || '10';
	document.getElementById('bankDesc').value = b.description || '';
	document.getElementById('bankXlsxFile').value = '';
	document.getElementById('bankFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Info Bank Soal';
	document.getElementById('bankSubmitBtn').innerHTML = '<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Perbarui Info Bank Soal';
	document.getElementById('bankCancelBtn').classList.remove('d-none');
	document.getElementById('bankTitle').focus();
}

function resetBankForm() {
	document.getElementById('bankForm').reset();
	document.getElementById('bankId').value = '';
	document.getElementById('bankFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-plus-circle me-1 text-primary"></i>Buat Paket Bank Soal Baru';
	document.getElementById('bankSubmitBtn').innerHTML = '<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Buat & Simpan Bank Soal';
	document.getElementById('bankCancelBtn').classList.add('d-none');
}
</script>
<?= $this->endSection() ?>
