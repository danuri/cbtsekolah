<!doctype html>
<html lang="id" data-basalt-palette="dusk" data-bs-theme="light">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
		<title><?= esc($schedule['exam_name']) ?> · CBT Exam Player</title>
		<meta name="theme-color" content="#6d3fe0" />

		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/bootstrap.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/basalt/css/basalt.css') ?>" />
		<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/basalt/icons/basalt-mark.svg') ?>" />
		<style>
			body.basalt-doc {
				user-select: none;
				-webkit-user-select: none;
				padding-bottom: 92px;
			}
			.cbt-topbar {
				background: var(--basalt-plane);
				border-bottom: 1px solid var(--basalt-edge);
				height: 64px;
				position: sticky;
				top: 0;
				z-index: 1030;
			}
			.cbt-timer {
				background: var(--basalt-hue-soft);
				color: var(--basalt-hue);
				font-weight: 700;
				font-variant-numeric: tabular-nums;
				border-radius: 999px;
				padding: 0.4rem 1rem;
				font-size: 1.02rem;
			}
			.cbt-timer.is-warning {
				background: color-mix(in srgb, var(--basalt-danger) 16%, var(--basalt-plane));
				color: var(--basalt-danger);
			}
			.cbt-stimulus {
				background: color-mix(in srgb, var(--basalt-hue) 6%, var(--basalt-plane));
				border: 1px solid var(--basalt-edge);
				border-left: 4px solid var(--basalt-hue);
				border-radius: 10px;
				padding: 1rem 1.25rem;
				margin-bottom: 1.25rem;
				max-height: 280px;
				overflow-y: auto;
			}
			.cbt-option {
				display: flex;
				align-items: flex-start;
				gap: 0.85rem;
				border: 1.5px solid var(--basalt-edge);
				border-radius: 10px;
				padding: 0.85rem 1rem;
				margin-bottom: 0.65rem;
				cursor: pointer;
				background: var(--basalt-plane);
				color: var(--basalt-copy);
				transition: border-color 0.14s ease, background-color 0.14s ease;
			}
			.cbt-option:hover {
				background: var(--basalt-wash);
				border-color: var(--basalt-edge-strong);
			}
			.cbt-option.is-selected {
				background: var(--basalt-hue-soft);
				border-color: var(--basalt-hue);
				font-weight: 500;
			}
			.cbt-grid {
				display: grid;
				grid-template-columns: repeat(5, 1fr);
				gap: 0.5rem;
			}
			.cbt-num-btn {
				height: 42px;
				border-radius: 8px;
				border: 1.5px solid var(--basalt-edge);
				background: var(--basalt-plane);
				color: var(--basalt-copy);
				font-weight: 600;
				font-size: 0.9rem;
				display: flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				transition: all 0.12s ease;
			}
			.cbt-num-btn.is-answered {
				background: color-mix(in srgb, var(--basalt-success) 18%, var(--basalt-plane));
				border-color: var(--basalt-success);
				color: var(--basalt-success);
			}
			.cbt-num-btn.is-doubt {
				background: color-mix(in srgb, var(--basalt-warning) 22%, var(--basalt-plane));
				border-color: var(--basalt-warning);
				color: var(--basalt-copy);
			}
			.cbt-num-btn.is-current {
				box-shadow: 0 0 0 3px color-mix(in srgb, var(--basalt-hue) 35%, transparent);
				border-color: var(--basalt-hue);
			}
			.cbt-bottombar {
				position: fixed;
				bottom: 0;
				left: 0;
				right: 0;
				background: var(--basalt-plane);
				border-top: 1px solid var(--basalt-edge);
				padding: 0.75rem 1rem;
				z-index: 1030;
			}
		</style>
	</head>
	<body class="basalt-doc" oncontextmenu="return false;">

		<!-- Sticky Basalt Topbar for Exam Player -->
		<header class="cbt-topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
			<div class="d-flex align-items-center gap-2">
				<span class="basalt-avatar basalt-avatar-sm bg-primary-subtle text-primary">
					<i aria-hidden="true" class="bi bi-laptop"></i>
				</span>
				<div>
					<div class="fw-bold small text-truncate"><?= esc($schedule['subject_name']) ?></div>
					<div class="small text-body-secondary" id="syncStatusBadge">Memuat paket soal...</div>
				</div>
			</div>

			<div class="d-flex align-items-center gap-2">
				<div class="btn-group btn-group-sm d-none d-sm-inline-flex" role="group" aria-label="Ukuran Teks">
					<button type="button" class="btn btn-outline-secondary" onclick="changeFontSize(-1)">A-</button>
					<button type="button" class="btn btn-outline-secondary" onclick="changeFontSize(0)">A</button>
					<button type="button" class="btn btn-outline-secondary" onclick="changeFontSize(1)">A+</button>
				</div>

				<button
					data-basalt-fullscreen
					aria-label="Layar penuh"
					type="button"
					class="btn btn-icon basalt-fullscreen d-none d-md-inline-flex"
				>
					<i aria-hidden="true" class="bi bi-arrows-fullscreen basalt-fullscreen-enter"></i>
					<i aria-hidden="true" class="bi bi-fullscreen-exit basalt-fullscreen-exit"></i>
				</button>

				<button
					data-basalt-chrome="mode"
					aria-label="Mode terang atau gelap"
					type="button"
					class="btn btn-icon basalt-modeswitch"
				>
					<i class="bi bi-brightness-high basalt-modeswitch-day"></i>
					<i class="bi bi-moon basalt-modeswitch-night"></i>
				</button>

				<div class="cbt-timer d-flex align-items-center gap-2" id="timerDisplay">
					<i aria-hidden="true" class="bi bi-stopwatch"></i>
					<span id="countdownText">--:--:--</span>
				</div>

				<button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavSheet" aria-label="Daftar Nomor Soal">
					<i aria-hidden="true" class="bi bi-grid-3x3-gap"></i>
				</button>
			</div>
		</header>

		<main class="container-fluid py-4 px-3 px-lg-4">
			<h1 class="visually-hidden"><?= esc($schedule['exam_name']) ?></h1>
			<div class="row g-4">
				<!-- Question Area (Left 75% on Desktop, 100% on Smartphone) -->
				<div class="col-lg-8 col-xl-9">
					<section class="card basalt-box" id="questionContainer">
						<div class="card-body p-3 p-lg-4">
							<div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
								<div class="d-flex align-items-center gap-2">
									<span class="badge bg-primary fs-6 px-3 py-2" id="qNumberBadge">Soal No. 1</span>
									<span class="badge bg-secondary-subtle text-body-emphasis" id="qTypeBadge">Pilihan Ganda</span>
								</div>
								<span class="small text-body-secondary fw-semibold" id="qWeightBadge">Bobot: 1 Poin</span>
							</div>

							<!-- Stimulus Wacana Area -->
							<div id="stimulusContainer" class="cbt-stimulus d-none">
								<div class="fw-bold text-primary small mb-1" id="stimulusTitle"></div>
								<div id="stimulusContent" class="small"></div>
								<div id="stimulusMediaWrap" class="mt-2 d-none">
									<img id="stimulusMediaImg" src="" alt="Gambar Wacana" class="img-fluid rounded border" />
								</div>
							</div>

							<!-- Question Text -->
							<div id="questionText" class="mb-3">
								Memuat soal...
							</div>
							<div id="questionMediaWrap" class="mb-4 d-none">
								<img id="questionMediaImg" src="" alt="Gambar Soal" class="img-fluid rounded-3 border" />
							</div>

							<!-- Dynamic Answer Input Container -->
							<div id="answerInputContainer"></div>
						</div>
					</section>
				</div>

				<!-- Desktop Navigation Grid (Right 25%) -->
				<div class="col-lg-4 col-xl-3 d-none d-lg-block">
					<aside class="card basalt-box">
						<div class="card-body">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h2 class="h6 fw-bold mb-0">Navigasi Nomor Soal</h2>
								<span class="small text-body-secondary" id="progressCounter">0/0</span>
							</div>
							<div class="cbt-grid mb-3" id="desktopNumGrid"></div>

							<div class="d-flex flex-wrap gap-2 small text-body-secondary border-top pt-3 mb-3">
								<span><span class="badge bg-success-subtle text-success">●</span> Dijawab</span>
								<span><span class="badge bg-warning-subtle text-warning-emphasis">●</span> Ragu-ragu</span>
								<span><span class="badge bg-secondary-subtle text-secondary">●</span> Kosong</span>
							</div>

							<button type="button" class="btn btn-outline-secondary btn-sm w-100 mb-2" onclick="syncNow(true)">
								<i aria-hidden="true" class="bi bi-cloud-arrow-up me-1"></i>Sinkronkan Sekarang
							</button>
							<button type="button" class="btn btn-success fw-semibold w-100" onclick="confirmSubmitExam()">
								<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Selesai &amp; Kumpulkan
							</button>
						</div>
					</aside>
				</div>
			</div>
		</main>

		<!-- Fixed Bottom Action Bar (Laptop & Smartphone) -->
		<div class="cbt-bottombar">
			<div class="container-fluid d-flex align-items-center justify-content-between">
				<button type="button" class="btn btn-outline-secondary fw-semibold" id="btnPrev" onclick="navigateQuestion(-1)">
					<i aria-hidden="true" class="bi bi-chevron-left me-1"></i><span class="d-none d-sm-inline">Sebelumnya</span>
				</button>

				<div class="d-flex align-items-center gap-2">
					<div class="form-check form-switch bg-warning-subtle border border-warning rounded-pill px-3 py-1 mb-0 d-flex align-items-center gap-2">
						<input class="form-check-input ms-0 mt-0" type="checkbox" id="doubtSwitch" onchange="toggleDoubt(this.checked)">
						<label class="form-check-label fw-semibold small text-warning-emphasis" for="doubtSwitch">Ragu-ragu</label>
					</div>

					<button class="btn btn-outline-secondary d-lg-none fw-semibold small" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavSheet">
						<i aria-hidden="true" class="bi bi-grid-3x3-gap me-1"></i>Daftar Soal
					</button>
				</div>

				<div>
					<button type="button" class="btn btn-primary fw-semibold" id="btnNext" onclick="navigateQuestion(1)">
						<span>Selanjutnya</span><i aria-hidden="true" class="bi bi-chevron-right ms-1"></i>
					</button>
					<button type="button" class="btn btn-success fw-semibold d-none" id="btnFinishBottom" onclick="confirmSubmitExam()">
						<i aria-hidden="true" class="bi bi-check2-circle me-1"></i><span>Selesai Ujian</span>
					</button>
				</div>
			</div>
		</div>

		<!-- Mobile Bottom Sheet Offcanvas for Question Grid -->
		<div class="offcanvas offcanvas-bottom basalt-drawer" tabindex="-1" id="mobileNavSheet">
			<div class="offcanvas-header border-bottom">
				<h2 class="offcanvas-title h6 fw-bold">Daftar Nomor Soal</h2>
				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
			</div>
			<div class="offcanvas-body">
				<div class="cbt-grid mb-4" id="mobileNumGrid"></div>
				<button type="button" class="btn btn-success fw-semibold w-100 py-2" onclick="confirmSubmitExam()">
					<i aria-hidden="true" class="bi bi-check2-circle me-1"></i>Selesai &amp; Kumpulkan Jawaban
				</button>
			</div>
		</div>

		<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/appearance.js') ?>" defer></script>
		<script src="<?= base_url('assets/basalt/js/basalt.js') ?>" defer></script>
		<script>
		const SESSION_ID     = <?= (int) $session['id'] ?>;
		const STORAGE_KEY    = 'cbt_answers_session_' + SESSION_ID;
		const QUESTIONS_URL  = '<?= base_url('student/exam/questions/' . $session['id']) ?>';
		const SYNC_URL       = '<?= base_url('student/exam/sync/' . $session['id']) ?>';
		const VIOLATION_URL  = '<?= base_url('student/exam/violation/' . $session['id']) ?>';
		const SUBMIT_URL     = '<?= base_url('student/exam/submit/' . $session['id']) ?>';
		const DASHBOARD_URL  = '<?= base_url('student/dashboard') ?>';
		const BASE_URL       = '<?= rtrim(base_url(), '/') ?>/';

		let remainingSeconds = <?= (int) $remaining_sec ?>;
		let questions        = [];
		let answers          = {};
		let currentIndex     = 0;
		let isDirty          = false;
		let isSubmitting     = false;
		let fontSizeScale    = 1.05;

		const TYPE_LABELS = {
			'single_choice': 'Pilihan Ganda',
			'multiple_choice': 'Pilihan Ganda Kompleks (>1 Jawaban)',
			'true_false': 'Benar / Salah Majemuk',
			'matching': 'Menjodohkan Pasangan',
			'short_answer': 'Isian Singkat',
			'essay': 'Uraian / Esai'
		};

		async function initExam() {
			try {
				const localRaw = localStorage.getItem(STORAGE_KEY);
				if (localRaw) {
					try { answers = JSON.parse(localRaw) || {}; } catch (e) {}
				}

				const res  = await fetch(QUESTIONS_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
				const data = await res.json();

				if (data.status !== 'ok') {
					alert(data.message || 'Gagal memuat soal.');
					window.location.href = DASHBOARD_URL;
					return;
				}

				questions = data.questions || [];
				if (data.saved_answers && typeof data.saved_answers === 'object') {
					answers = Object.assign({}, data.saved_answers, answers);
					saveToLocal();
				}

				renderNavGrid();
				renderQuestion(0);
				updateSyncBadge('Tersimpan di perangkat', 'small text-body-secondary');
			} catch (err) {
				updateSyncBadge('Mode Offline (LocalStorage Aktif)', 'small text-warning');
			}
		}

		function saveToLocal() {
			localStorage.setItem(STORAGE_KEY, JSON.stringify(answers));
			isDirty = true;
			updateSyncBadge('Tersimpan di perangkat (Menunggu sync...)', 'small text-primary');
		}

		function getAnswerEntry(qId) {
			if (!answers[qId] || typeof answers[qId] !== 'object' || Array.isArray(answers[qId])) {
				answers[qId] = { val: answers[qId] ?? null, doubt: false };
			}
			return answers[qId];
		}

		function isQuestionAnswered(qId) {
			const entry = answers[qId];
			if (!entry) return false;
			const v = entry.val;
			if (v === null || v === undefined || v === '') return false;
			if (Array.isArray(v)) return v.length > 0;
			if (typeof v === 'object') return Object.keys(v).length > 0;
			return true;
		}

		function renderQuestion(idx) {
			if (!questions.length) return;
			currentIndex = Math.max(0, Math.min(questions.length - 1, idx));
			const q      = questions[currentIndex];
			const qId    = String(q.id);
			const entry  = getAnswerEntry(qId);

			document.getElementById('qNumberBadge').textContent = 'Soal No. ' + (currentIndex + 1) + ' / ' + questions.length;
			document.getElementById('qTypeBadge').textContent   = TYPE_LABELS[q.question_type] || q.question_type;
			document.getElementById('qWeightBadge').textContent = 'Bobot: ' + q.weight + ' Poin';
			document.getElementById('doubtSwitch').checked      = !!entry.doubt;

			const stimBox = document.getElementById('stimulusContainer');
			const stimImgWrap = document.getElementById('stimulusMediaWrap');
			const stimImg = document.getElementById('stimulusMediaImg');
			if (q.stimulus && (q.stimulus.content_html || q.stimulus.media_path)) {
				stimBox.classList.remove('d-none');
				document.getElementById('stimulusTitle').textContent = q.stimulus.title || 'Wacana';
				document.getElementById('stimulusContent').innerHTML = q.stimulus.content_html || '';
				if (q.stimulus.media_path) {
					stimImg.src = BASE_URL + q.stimulus.media_path;
					stimImgWrap.classList.remove('d-none');
				} else {
					stimImgWrap.classList.add('d-none');
				}
			} else {
				stimBox.classList.add('d-none');
			}

			const qTextEl = document.getElementById('questionText');
			qTextEl.style.fontSize = fontSizeScale + 'rem';
			qTextEl.innerHTML      = q.question_text;

			const qImgWrap = document.getElementById('questionMediaWrap');
			const qImg = document.getElementById('questionMediaImg');
			if (q.media_path) {
				qImg.src = BASE_URL + q.media_path;
				qImgWrap.classList.remove('d-none');
			} else {
				qImgWrap.classList.add('d-none');
			}

			const container = document.getElementById('answerInputContainer');
			container.innerHTML = '';

			if (q.question_type === 'single_choice') {
				(q.options || []).forEach(opt => {
					const selected = String(entry.val) === String(opt.id);
					const div      = document.createElement('div');
					div.className  = 'cbt-option ' + (selected ? 'is-selected' : '');
					div.onclick    = () => {
						entry.val = String(opt.id);
						saveToLocal();
						renderQuestion(currentIndex);
					};
					div.innerHTML = `
						<input class="form-check-input mt-1" type="radio" ${selected ? 'checked' : ''}>
						<div><strong>${opt.id}.</strong> ${opt.text}</div>
					`;
					container.appendChild(div);
				});
			} else if (q.question_type === 'multiple_choice') {
				const curArr = Array.isArray(entry.val) ? entry.val.map(String) : [];
				(q.options || []).forEach(opt => {
					const checked = curArr.includes(String(opt.id));
					const div     = document.createElement('div');
					div.className = 'cbt-option ' + (checked ? 'is-selected' : '');
					div.onclick   = () => {
						const pos = curArr.indexOf(String(opt.id));
						if (pos >= 0) curArr.splice(pos, 1);
						else curArr.push(String(opt.id));
						entry.val = curArr;
						saveToLocal();
						renderQuestion(currentIndex);
					};
					div.innerHTML = `
						<input class="form-check-input mt-1" type="checkbox" ${checked ? 'checked' : ''}>
						<div><strong>${opt.id}.</strong> ${opt.text}</div>
					`;
					container.appendChild(div);
				});
			} else if (q.question_type === 'true_false') {
				const curMap = (entry.val && typeof entry.val === 'object' && !Array.isArray(entry.val)) ? entry.val : {};
				let html = `<div class="table-responsive"><table class="table basalt-ledger align-middle">
					<thead><tr><th>Pernyataan</th><th class="text-center">Benar</th><th class="text-center">Salah</th></tr></thead><tbody>`;
				(q.options || []).forEach(stmt => {
					const v = curMap[stmt.id] || '';
					html += `<tr>
						<td>${stmt.text}</td>
						<td class="text-center"><input class="form-check-input" type="radio" name="tf_${stmt.id}" ${v === 'T' ? 'checked' : ''} onchange="setSubAnswer('${qId}', '${stmt.id}', 'T')"></td>
						<td class="text-center"><input class="form-check-input" type="radio" name="tf_${stmt.id}" ${v === 'F' ? 'checked' : ''} onchange="setSubAnswer('${qId}', '${stmt.id}', 'F')"></td>
					</tr>`;
				});
				html += `</tbody></table></div>`;
				container.innerHTML = html;
			} else if (q.question_type === 'matching') {
				const curMap    = (entry.val && typeof entry.val === 'object' && !Array.isArray(entry.val)) ? entry.val : {};
				const premises  = (q.options && q.options.premises) ? q.options.premises : [];
				const responses = (q.options && q.options.responses) ? q.options.responses : [];

				premises.forEach(p => {
					const selectedR = curMap[p.id] || '';
					let optsHtml    = `<option value="">-- Pilih Pasangan Jawaban --</option>`;
					responses.forEach(r => {
						optsHtml += `<option value="${r.id}" ${selectedR === r.id ? 'selected' : ''}>${r.text}</option>`;
					});
					const row = document.createElement('div');
					row.className = 'p-3 border rounded-3 mb-2 row align-items-center g-2';
					row.innerHTML = `
						<div class="col-md-6 fw-semibold">${p.text}</div>
						<div class="col-md-6">
							<select class="form-select" onchange="setSubAnswer('${qId}', '${p.id}', this.value)">${optsHtml}</select>
						</div>
					`;
					container.appendChild(row);
				});
			} else if (q.question_type === 'short_answer') {
				const input = document.createElement('input');
				input.type        = 'text';
				input.className   = 'form-control form-control-lg';
				input.placeholder = 'Ketik jawaban singkat Anda di sini...';
				input.value       = entry.val || '';
				input.oninput     = (e) => {
					entry.val = e.target.value;
					saveToLocal();
					renderNavGrid();
				};
				container.appendChild(input);
			} else if (q.question_type === 'essay') {
				const ta = document.createElement('textarea');
				ta.rows        = 6;
				ta.className   = 'form-control';
				ta.placeholder = 'Ketik jawaban uraian/esai Anda secara lengkap di sini...';
				ta.value       = entry.val || '';
				ta.oninput     = (e) => {
					entry.val = e.target.value;
					saveToLocal();
					renderNavGrid();
				};
				container.appendChild(ta);
			}

			document.getElementById('btnPrev').disabled = (currentIndex === 0);
			const btnNext   = document.getElementById('btnNext');
			const btnFinish = document.getElementById('btnFinishBottom');
			if (currentIndex === questions.length - 1) {
				btnNext.classList.add('d-none');
				btnFinish.classList.remove('d-none');
			} else {
				btnNext.classList.remove('d-none');
				btnFinish.classList.add('d-none');
			}

			renderNavGrid();
		}

		function setSubAnswer(qId, subKey, subVal) {
			const entry = getAnswerEntry(qId);
			if (!entry.val || typeof entry.val !== 'object' || Array.isArray(entry.val)) {
				entry.val = {};
			}
			if (subVal === '') delete entry.val[subKey];
			else entry.val[subKey] = subVal;
			saveToLocal();
			renderNavGrid();
		}

		function toggleDoubt(checked) {
			if (!questions.length) return;
			const qId   = String(questions[currentIndex].id);
			const entry = getAnswerEntry(qId);
			entry.doubt = checked;
			saveToLocal();
			renderNavGrid();
		}

		function navigateQuestion(delta) {
			renderQuestion(currentIndex + delta);
		}

		function renderNavGrid() {
			const desktopGrid = document.getElementById('desktopNumGrid');
			const mobileGrid  = document.getElementById('mobileNumGrid');
			desktopGrid.innerHTML = '';
			mobileGrid.innerHTML  = '';

			let answeredCnt = 0;
			questions.forEach((q, idx) => {
				const qId      = String(q.id);
				const answered = isQuestionAnswered(qId);
				const doubt    = answers[qId] && answers[qId].doubt;
				if (answered) answeredCnt++;

				const cls = 'cbt-num-btn '
					+ (answered ? 'is-answered ' : '')
					+ (doubt ? 'is-doubt ' : '')
					+ (idx === currentIndex ? 'is-current' : '');

				[desktopGrid, mobileGrid].forEach(grid => {
					const btn = document.createElement('button');
					btn.type        = 'button';
					btn.className   = cls;
					btn.textContent = idx + 1;
					btn.onclick     = () => {
						renderQuestion(idx);
						const offcanvasEl = document.getElementById('mobileNavSheet');
						const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
						if (bsOffcanvas) bsOffcanvas.hide();
					};
					grid.appendChild(btn);
				});
			});

			document.getElementById('progressCounter').textContent = answeredCnt + '/' + questions.length + ' Terjawab';
		}

		function changeFontSize(dir) {
			if (dir === 0) fontSizeScale = 1.05;
			else fontSizeScale = Math.max(0.85, Math.min(1.45, fontSizeScale + dir * 0.1));
			document.getElementById('questionText').style.fontSize = fontSizeScale + 'rem';
		}

		async function syncNow(force = false) {
			if ((!isDirty && !force) || isSubmitting) return;
			try {
				updateSyncBadge('Menyinkronkan ke server...', 'small text-primary');
				const res  = await fetch(SYNC_URL, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
					body: JSON.stringify({ answers })
				});
				const data = await res.json();
				if (data.status === 'ok') {
					isDirty = false;
					updateSyncBadge('Tersinkron (' + data.synced_at + ')', 'small text-success');
				} else if (data.status === 'locked_or_finished') {
					window.location.href = DASHBOARD_URL;
				}
			} catch (e) {
				updateSyncBadge('Offline — Tersimpan aman di perangkat', 'small text-warning');
			}
		}

		setInterval(() => syncNow(false), 30000);

		function updateSyncBadge(text, cls) {
			const el = document.getElementById('syncStatusBadge');
			el.className   = cls;
			el.textContent = text;
		}

		function formatTime(sec) {
			const h = String(Math.floor(sec / 3600)).padStart(2, '0');
			const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
			const s = String(sec % 60).padStart(2, '0');
			return `${h}:${m}:${s}`;
		}

		setInterval(() => {
			if (remainingSeconds > 0) {
				remainingSeconds--;
				document.getElementById('countdownText').textContent = formatTime(remainingSeconds);
				if (remainingSeconds <= 300) {
					document.getElementById('timerDisplay').classList.add('is-warning');
				}
				if (remainingSeconds === 0) {
					submitFinalExam(true);
				}
			}
		}, 1000);

		document.addEventListener('visibilitychange', async () => {
			if (document.hidden && !isSubmitting) {
				try {
					const res  = await fetch(VIOLATION_URL, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
					const data = await res.json();
					if (data.status === 'locked') {
						alert('Ujian Anda dikunci otomatis karena Anda keluar dari tab/aplikasi ujian melebihi batas maksimal! Hubungi Pengawas Ruangan.');
						window.location.href = DASHBOARD_URL;
					} else if (data.violation_count) {
						alert(`PERINGATAN KEAMANAN (${data.violation_count}/${data.max_violations}): Dilarang keluar dari halaman ujian atau berpindah tab!`);
					}
				} catch (e) {}
			}
		});

		function confirmSubmitExam() {
			let unanswered = 0;
			let doubted    = 0;
			questions.forEach(q => {
				const qId = String(q.id);
				if (!isQuestionAnswered(qId)) unanswered++;
				if (answers[qId] && answers[qId].doubt) doubted++;
			});

			let msg = 'Apakah Anda yakin ingin mengakhiri ujian dan mengumpulkan seluruh jawaban?';
			if (unanswered > 0 || doubted > 0) {
				msg = `Perhatian: Masih ada ${unanswered} soal belum dijawab dan ${doubted} soal bertanda Ragu-ragu.\n\nTetap kumpulkan jawaban sekarang?`;
			}
			if (confirm(msg)) {
				submitFinalExam(false);
			}
		}

		async function submitFinalExam(isAutoTimeout) {
			if (isSubmitting) return;
			isSubmitting = true;
			updateSyncBadge('Mengumpulkan jawaban akhir...', 'small text-primary');

			try {
				const res  = await fetch(SUBMIT_URL, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
					body: JSON.stringify({ answers })
				});
				const data = await res.json();
				if (data.status === 'ok') {
					localStorage.removeItem(STORAGE_KEY);
					window.location.href = data.redirect_url;
				} else {
					isSubmitting = false;
					alert('Gagal mengirim jawaban. Periksa koneksi internet Anda dan coba lagi.');
				}
			} catch (e) {
				isSubmitting = false;
				alert('Koneksi terputus saat mengirim jawaban. Jawaban Anda tetap tersimpan di perangkat, silakan klik Selesai kembali saat sinyal stabil.');
			}
		}

		window.addEventListener('DOMContentLoaded', initExam);
		</script>
	</body>
</html>
