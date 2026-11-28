<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Peserta Ujian - CBT Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
        .exam-card {
            border: 1.5px solid #202124;
            border-radius: 8px;
            background: #fff;
            padding: 12px 14px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-3">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h5 class="fw-bold mb-0">Cetak Kartu Peserta CBT (<?= count($students) ?> Siswa)</h5>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>
    <div class="row">
        <?php foreach ($students as $st): ?>
            <div class="col-md-6">
                <div class="exam-card">
                    <div class="border-bottom pb-2 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">KARTU PESERTA UJIAN CBT</div>
                            <div class="small text-secondary">Sistem Computer-Based Test Sekolah</div>
                        </div>
                        <span class="badge bg-dark"><?= esc($st['room_name'] ?? 'Ruang Umum') ?></span>
                    </div>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr><td width="110">Nama Peserta</td><td>: <strong><?= esc($st['full_name']) ?></strong></td></tr>
                        <tr><td>Kelas</td><td>: <?= esc($st['class_name'] ?? '-') ?></td></tr>
                        <tr><td>Lokasi Ujian</td><td>: <strong><?= esc($st['room_name'] ?? '-') ?></strong> (<?= esc($st['location_note'] ?? '') ?>)</td></tr>
                        <tr><td>Username</td><td>: <code class="fs-6 fw-bold text-dark"><?= esc($st['username']) ?></code></td></tr>
                        <tr><td>Password</td><td>: <code class="fs-6 fw-bold text-dark"><?= esc($st['raw_password_card'] ?: 'siswa123') ?></code></td></tr>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
