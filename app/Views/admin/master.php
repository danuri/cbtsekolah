<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<header class="basalt-hero basalt-hero-tint basalt-hero-compact mb-4">
	<div class="basalt-hero-body">
		<span class="basalt-hero-icon" aria-hidden="true"><i class="bi bi-database"></i></span>
		<h1 class="basalt-hero-title">Master Data &amp; Lokasi Ujian</h1>
		<p class="basalt-hero-desc">Kelola Ruang/Lokasi Ujian, Kelas, Mata Pelajaran, Guru, serta Penempatan Siswa &amp; Kartu Peserta.</p>
	</div>
	<div class="basalt-hero-actions">
		<a href="<?= base_url('admin/master/cards') ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
			<i aria-hidden="true" class="bi bi-person-badge me-1"></i>Cetak Semua Kartu Peserta
		</a>
	</div>
</header>

<ul class="nav nav-pills gap-2 mb-4">
	<li class="nav-item">
		<a class="nav-link <?= $tab === 'rooms' ? 'active' : '' ?>" href="<?= base_url('admin/master?tab=rooms') ?>">
			<i aria-hidden="true" class="bi bi-geo-alt me-1"></i>1. Lokasi / Ruang Ujian (<?= count($rooms) ?>)
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link <?= $tab === 'classes' ? 'active' : '' ?>" href="<?= base_url('admin/master?tab=classes') ?>">
			<i aria-hidden="true" class="bi bi-building me-1"></i>2. Kelas / Rombel (<?= count($classes) ?>)
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link <?= $tab === 'subjects' ? 'active' : '' ?>" href="<?= base_url('admin/master?tab=subjects') ?>">
			<i aria-hidden="true" class="bi bi-book me-1"></i>3. Mata Pelajaran (<?= count($subjects) ?>)
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link <?= $tab === 'teachers' ? 'active' : '' ?>" href="<?= base_url('admin/master?tab=teachers') ?>">
			<i aria-hidden="true" class="bi bi-person-workspace me-1"></i>4. Data Guru (<?= count($teachers) ?>)
		</a>
	</li>
	<li class="nav-item">
		<a class="nav-link <?= $tab === 'students' ? 'active' : '' ?>" href="<?= base_url('admin/master?tab=students') ?>">
			<i aria-hidden="true" class="bi bi-people me-1"></i>5. Siswa &amp; Plotting Ruang (<?= count($students) ?>)
		</a>
	</li>
</ul>

<?php if ($tab === 'rooms'): ?>
<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box" id="roomFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="roomFormTitle"><i aria-hidden="true" class="bi bi-geo-alt me-1 text-primary"></i>Tambah Lokasi Ruang Ujian</h2>
					<button type="button" id="roomCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetRoomForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('admin/master/room/save') ?>" method="post" id="roomForm">
					<input type="hidden" name="id" id="roomId">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Nama Ruang / Lokasi</label>
						<input type="text" name="name" id="roomName" class="form-control" placeholder="Contoh: Lab Komputer 1 / Ruang 01" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Keterangan Lokasi / Gedung</label>
						<input type="text" name="location_note" id="roomNote" class="form-control" placeholder="Contoh: Gedung Utama Lt. 2">
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Kapasitas Peserta</label>
						<input type="number" name="capacity" id="roomCap" class="form-control" value="36" required>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="roomSubmitBtn">Simpan Lokasi Ujian</button>
				</form>
			</div>
		</section>
	</div>
	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Lokasi / Ruang Ujian</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr><th>Nama Ruang</th><th>Keterangan Gedung</th><th>Kapasitas</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php foreach ($rooms as $r): ?>
							<tr>
								<td class="fw-semibold"><?= esc($r['name']) ?></td>
								<td class="text-body-secondary small"><?= esc($r['location_note']) ?></td>
								<td><span class="badge bg-primary-subtle text-primary"><?= (int) $r['capacity'] ?> Kursi</span></td>
								<td>
									<div class="d-flex flex-wrap gap-1">
										<button type="button" class="btn btn-outline-primary btn-sm"
											onclick='editRoom(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
											<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit
										</button>
										<a href="<?= base_url('admin/master/cards?room_id=' . $r['id']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
											<i aria-hidden="true" class="bi bi-printer me-1"></i>Cetak Kartu
										</a>
										<form action="<?= base_url('admin/master/room/delete/' . $r['id']) ?>" method="post" onsubmit="return confirm('Hapus ruangan ini?')">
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
<?php endif; ?>

<?php if ($tab === 'classes'): ?>
<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box" id="classFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="classFormTitle"><i aria-hidden="true" class="bi bi-building me-1 text-primary"></i>Tambah Kelas / Rombel</h2>
					<button type="button" id="classCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetClassForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('admin/master/class/save') ?>" method="post" id="classForm">
					<input type="hidden" name="id" id="classId">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Nama Kelas</label>
						<input type="text" name="name" id="className" class="form-control" placeholder="Contoh: X-MIPA-1" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Tingkat Kelas</label>
						<select name="grade_level" id="classGrade" class="form-select" required>
							<option value="10">Kelas 10 (X)</option>
							<option value="11">Kelas 11 (XI)</option>
							<option value="12">Kelas 12 (XII)</option>
						</select>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="classSubmitBtn">Simpan Kelas</button>
				</form>
			</div>
		</section>
	</div>
	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Kelas</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr><th>Nama Kelas</th><th>Tingkat</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php foreach ($classes as $c): ?>
							<tr>
								<td class="fw-semibold"><?= esc($c['name']) ?></td>
								<td>Tingkat <?= esc($c['grade_level']) ?></td>
								<td>
									<div class="d-flex flex-wrap gap-1">
										<button type="button" class="btn btn-outline-primary btn-sm"
											onclick='editClass(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
											<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit
										</button>
										<a href="<?= base_url('admin/master/cards?class_id=' . $c['id']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
											<i aria-hidden="true" class="bi bi-printer me-1"></i>Cetak Kartu
										</a>
										<form action="<?= base_url('admin/master/class/delete/' . $c['id']) ?>" method="post" onsubmit="return confirm('Hapus kelas ini?')">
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
<?php endif; ?>

<?php if ($tab === 'subjects'): ?>
<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box" id="subjectFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="subjectFormTitle"><i aria-hidden="true" class="bi bi-book me-1 text-primary"></i>Tambah Mata Pelajaran</h2>
					<button type="button" id="subjectCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetSubjectForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('admin/master/subject/save') ?>" method="post" id="subjectForm">
					<input type="hidden" name="id" id="subjectId">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Kode Mapel</label>
						<input type="text" name="code" id="subjectCode" class="form-control" placeholder="Contoh: MTK, BING, BIO" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Nama Mata Pelajaran</label>
						<input type="text" name="name" id="subjectName" class="form-control" placeholder="Contoh: Matematika Wajib" required>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="subjectSubmitBtn">Simpan Mata Pelajaran</button>
				</form>
			</div>
		</section>
	</div>
	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Mata Pelajaran</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr><th>Kode</th><th>Mata Pelajaran</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php foreach ($subjects as $sub): ?>
							<tr>
								<td><span class="badge bg-primary-subtle text-primary font-monospace"><?= esc($sub['code']) ?></span></td>
								<td class="fw-semibold"><?= esc($sub['name']) ?></td>
								<td>
									<div class="d-flex gap-1">
										<button type="button" class="btn btn-outline-primary btn-sm"
											onclick='editSubject(<?= json_encode($sub, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
											<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit
										</button>
										<form action="<?= base_url('admin/master/subject/delete/' . $sub['id']) ?>" method="post" onsubmit="return confirm('Hapus mapel ini?')">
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
<?php endif; ?>

<?php if ($tab === 'teachers'): ?>
<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box" id="teacherFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="teacherFormTitle"><i aria-hidden="true" class="bi bi-person-workspace me-1 text-primary"></i>Tambah Akun Guru</h2>
					<button type="button" id="teacherCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetTeacherForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('admin/master/user/save') ?>" method="post" id="teacherForm">
					<input type="hidden" name="id" id="teacherId">
					<input type="hidden" name="role" value="teacher">
					<div class="mb-3">
						<label class="form-label small fw-semibold">Username / NIP</label>
						<input type="text" name="username" id="teacherUsername" class="form-control" placeholder="Contoh: guru2" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
						<input type="text" name="full_name" id="teacherFullName" class="form-control" placeholder="Contoh: Budi Santoso, S.Pd." required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold" id="teacherPassLabel">Kata Sandi</label>
						<input type="text" name="password" id="teacherPassword" class="form-control" value="guru123">
						<div class="form-text small d-none" id="teacherPassHint">Kosongkan jika tidak ingin mengubah kata sandi guru.</div>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="teacherSubmitBtn">Simpan Guru</button>
				</form>
			</div>
		</section>
	</div>
	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-3">Daftar Guru Pembuat Soal</h2>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr><th>Username / NIP</th><th>Nama Guru</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php foreach ($teachers as $t): ?>
							<tr>
								<td class="font-monospace"><?= esc($t['username']) ?></td>
								<td>
									<div class="d-flex align-items-center gap-2">
										<span data-basalt-avatar data-name="<?= esc($t['full_name']) ?>" aria-hidden="true" class="basalt-avatar basalt-avatar-sm"></span>
										<span class="fw-semibold"><?= esc($t['full_name']) ?></span>
									</div>
								</td>
								<td>
									<div class="d-flex gap-1">
										<button type="button" class="btn btn-outline-primary btn-sm"
											onclick='editTeacher(<?= json_encode([
												"id"        => $t["id"],
												"username"  => $t["username"],
												"full_name" => $t["full_name"],
											], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
											<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit
										</button>
										<form action="<?= base_url('admin/master/user/delete/' . $t['id']) ?>" method="post" onsubmit="return confirm('Hapus akun guru ini?')">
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
<?php endif; ?>

<?php if ($tab === 'students'): ?>
<div class="row g-4">
	<div class="col-lg-4">
		<section class="card basalt-box mb-3" id="studentFormCard">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0" id="studentFormTitle"><i aria-hidden="true" class="bi bi-person-plus me-1 text-primary"></i>Tambah Siswa &amp; Plotting Ruang</h2>
					<button type="button" id="studentCancelBtn" class="btn btn-outline-secondary btn-sm d-none" onclick="resetStudentForm()">Batal Edit</button>
				</div>
				<form action="<?= base_url('admin/master/user/save') ?>" method="post" id="studentForm">
					<input type="hidden" name="id" id="studentId">
					<input type="hidden" name="role" value="student">
					<div class="mb-2">
						<label class="form-label small fw-semibold">Username / NISN</label>
						<input type="text" name="username" id="studentUsername" class="form-control" placeholder="Contoh: 10024" required>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Nama Lengkap Siswa</label>
						<input type="text" name="full_name" id="studentFullName" class="form-control" placeholder="Nama Siswa" required>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Kelas</label>
						<select name="class_id" id="studentClassId" class="form-select" required>
							<?php foreach ($classes as $c): ?>
								<option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Lokasi / Ruang Ujian</label>
						<select name="room_id" id="studentRoomId" class="form-select" required>
							<?php foreach ($rooms as $r): ?>
								<option value="<?= $r['id'] ?>"><?= esc($r['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Password Kartu Ujian</label>
						<input type="text" name="password" id="studentPassword" class="form-control" value="siswa123">
						<div class="form-text small d-none" id="studentPassHint">Kosongkan jika tidak ingin mengubah password kartu.</div>
					</div>
					<button type="submit" class="btn btn-primary w-100" id="studentSubmitBtn">Simpan Siswa</button>
				</form>
			</div>
		</section>

		<section class="card basalt-box">
			<div class="card-body">
				<h2 class="h6 fw-bold mb-2"><i aria-hidden="true" class="bi bi-filetype-csv me-1 text-primary"></i>Import Cepat Siswa (CSV)</h2>
				<p class="small text-body-secondary mb-2">Format per baris: <code>username,Nama Lengkap,password</code></p>
				<form action="<?= base_url('admin/master/user/import-csv') ?>" method="post">
					<div class="mb-2">
						<select name="class_id" class="form-select form-select-sm" required>
							<?php foreach ($classes as $c): ?>
								<option value="<?= $c['id'] ?>">Kelas: <?= esc($c['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-2">
						<select name="room_id" class="form-select form-select-sm" required>
							<?php foreach ($rooms as $r): ?>
								<option value="<?= $r['id'] ?>">Lokasi: <?= esc($r['name']) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<textarea name="csv_text" rows="4" class="form-control form-control-sm font-monospace mb-2" placeholder="siswa10,Ahmad Fauzi,siswa123&#10;siswa11,Siti Aminah,siswa123" required></textarea>
					<button type="submit" class="btn btn-outline-secondary btn-sm w-100">Import Daftar Siswa</button>
				</form>
			</div>
		</section>
	</div>

	<div class="col-lg-8">
		<section class="card basalt-box">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h2 class="h6 fw-bold mb-0">Daftar Peserta Ujian (<?= count($students) ?> Siswa)</h2>
					<a href="<?= base_url('admin/master/cards') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
						<i aria-hidden="true" class="bi bi-person-badge me-1"></i>Cetak Kartu
					</a>
				</div>
				<div class="table-responsive">
					<table class="table basalt-ledger align-middle mb-0">
						<thead>
							<tr><th>NISN / Username</th><th>Nama Siswa</th><th>Kelas</th><th>Lokasi Ruang</th><th>Password Kartu</th><th>Aksi</th></tr>
						</thead>
						<tbody>
							<?php foreach ($students as $st): ?>
							<tr>
								<td class="font-monospace fw-semibold"><?= esc($st['username']) ?></td>
								<td>
									<div class="d-flex align-items-center gap-2">
										<span data-basalt-avatar data-name="<?= esc($st['full_name']) ?>" aria-hidden="true" class="basalt-avatar basalt-avatar-sm"></span>
										<span><?= esc($st['full_name']) ?></span>
									</div>
								</td>
								<td><span class="badge bg-secondary-subtle text-body-emphasis"><?= esc($st['class_name'] ?? '-') ?></span></td>
								<td><span class="badge bg-primary-subtle text-primary"><?= esc($st['room_name'] ?? 'Belum diatur') ?></span></td>
								<td class="font-monospace small text-body-secondary"><?= esc($st['raw_password_card'] ?: '******') ?></td>
								<td>
									<div class="d-flex gap-1">
										<button type="button" class="btn btn-outline-primary btn-sm"
											onclick='editStudent(<?= json_encode([
												"id"                => $st["id"],
												"username"          => $st["username"],
												"full_name"         => $st["full_name"],
												"class_id"          => $st["class_id"],
												"room_id"           => $st["room_id"],
												"raw_password_card" => $st["raw_password_card"],
											], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
											<i aria-hidden="true" class="bi bi-pencil-square me-1"></i>Edit
										</button>
										<form action="<?= base_url('admin/master/user/delete/' . $st['id']) ?>" method="post" onsubmit="return confirm('Hapus siswa ini?')">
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
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function editRoom(r) {
	document.getElementById('roomId').value = r.id;
	document.getElementById('roomName').value = r.name || '';
	document.getElementById('roomNote').value = r.location_note || '';
	document.getElementById('roomCap').value = r.capacity || 36;
	document.getElementById('roomFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Lokasi Ruang Ujian';
	document.getElementById('roomSubmitBtn').textContent = 'Perbarui Lokasi Ujian';
	document.getElementById('roomCancelBtn').classList.remove('d-none');
	document.getElementById('roomName').focus();
}
function resetRoomForm() {
	document.getElementById('roomForm').reset();
	document.getElementById('roomId').value = '';
	document.getElementById('roomFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-geo-alt me-1 text-primary"></i>Tambah Lokasi Ruang Ujian';
	document.getElementById('roomSubmitBtn').textContent = 'Simpan Lokasi Ujian';
	document.getElementById('roomCancelBtn').classList.add('d-none');
}

function editClass(c) {
	document.getElementById('classId').value = c.id;
	document.getElementById('className').value = c.name || '';
	document.getElementById('classGrade').value = c.grade_level || '10';
	document.getElementById('classFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Kelas / Rombel';
	document.getElementById('classSubmitBtn').textContent = 'Perbarui Kelas';
	document.getElementById('classCancelBtn').classList.remove('d-none');
	document.getElementById('className').focus();
}
function resetClassForm() {
	document.getElementById('classForm').reset();
	document.getElementById('classId').value = '';
	document.getElementById('classFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-building me-1 text-primary"></i>Tambah Kelas / Rombel';
	document.getElementById('classSubmitBtn').textContent = 'Simpan Kelas';
	document.getElementById('classCancelBtn').classList.add('d-none');
}

function editSubject(s) {
	document.getElementById('subjectId').value = s.id;
	document.getElementById('subjectCode').value = s.code || '';
	document.getElementById('subjectName').value = s.name || '';
	document.getElementById('subjectFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Mata Pelajaran';
	document.getElementById('subjectSubmitBtn').textContent = 'Perbarui Mata Pelajaran';
	document.getElementById('subjectCancelBtn').classList.remove('d-none');
	document.getElementById('subjectCode').focus();
}
function resetSubjectForm() {
	document.getElementById('subjectForm').reset();
	document.getElementById('subjectId').value = '';
	document.getElementById('subjectFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-book me-1 text-primary"></i>Tambah Mata Pelajaran';
	document.getElementById('subjectSubmitBtn').textContent = 'Simpan Mata Pelajaran';
	document.getElementById('subjectCancelBtn').classList.add('d-none');
}

function editTeacher(t) {
	document.getElementById('teacherId').value = t.id;
	document.getElementById('teacherUsername').value = t.username || '';
	document.getElementById('teacherFullName').value = t.full_name || '';
	document.getElementById('teacherPassword').value = '';
	document.getElementById('teacherPassHint').classList.remove('d-none');
	document.getElementById('teacherFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Akun Guru';
	document.getElementById('teacherSubmitBtn').textContent = 'Perbarui Data Guru';
	document.getElementById('teacherCancelBtn').classList.remove('d-none');
	document.getElementById('teacherFullName').focus();
}
function resetTeacherForm() {
	document.getElementById('teacherForm').reset();
	document.getElementById('teacherId').value = '';
	document.getElementById('teacherPassword').value = 'guru123';
	document.getElementById('teacherPassHint').classList.add('d-none');
	document.getElementById('teacherFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-person-workspace me-1 text-primary"></i>Tambah Akun Guru';
	document.getElementById('teacherSubmitBtn').textContent = 'Simpan Guru';
	document.getElementById('teacherCancelBtn').classList.add('d-none');
}

function editStudent(st) {
	document.getElementById('studentId').value = st.id;
	document.getElementById('studentUsername').value = st.username || '';
	document.getElementById('studentFullName').value = st.full_name || '';
	if (st.class_id) document.getElementById('studentClassId').value = st.class_id;
	if (st.room_id) document.getElementById('studentRoomId').value = st.room_id;
	document.getElementById('studentPassword').value = st.raw_password_card || '';
	document.getElementById('studentPassHint').classList.remove('d-none');
	document.getElementById('studentFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-pencil-square me-1 text-primary"></i>Edit Siswa & Plotting Ruang';
	document.getElementById('studentSubmitBtn').textContent = 'Perbarui Data Siswa';
	document.getElementById('studentCancelBtn').classList.remove('d-none');
	document.getElementById('studentFullName').focus();
}
function resetStudentForm() {
	document.getElementById('studentForm').reset();
	document.getElementById('studentId').value = '';
	document.getElementById('studentPassword').value = 'siswa123';
	document.getElementById('studentPassHint').classList.add('d-none');
	document.getElementById('studentFormTitle').innerHTML = '<i aria-hidden="true" class="bi bi-person-plus me-1 text-primary"></i>Tambah Siswa & Plotting Ruang';
	document.getElementById('studentSubmitBtn').textContent = 'Simpan Siswa';
	document.getElementById('studentCancelBtn').classList.add('d-none');
}
</script>
<?= $this->endSection() ?>
