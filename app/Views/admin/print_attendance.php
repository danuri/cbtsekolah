<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir & Berita Acara CBT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between mb-3 no-print">
        <h5 class="fw-bold">Daftar Hadir & Berita Acara Pelaksanaan CBT</h5>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak Dokumen</button>
    </div>

    <div class="text-center border-bottom pb-2 mb-3">
        <h5 class="fw-bold mb-0">DAFTAR HADIR & BERITA ACARA UJIAN BERBASIS KOMPUTER (CBT)</h5>
        <div>Jadwal: <strong><?= esc($schedule['exam_name']) ?></strong> | Mata Pelajaran: <strong><?= esc($schedule['subject_name']) ?></strong></div>
        <div>Lokasi / Ruang: <strong><?= esc($room['name'] ?? 'Semua Ruang') ?></strong> | Waktu: <?= esc($schedule['start_time']) ?></div>
    </div>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th width="45">No</th>
                <th>Username / NISN</th>
                <th>Nama Peserta</th>
                <th>Kelas</th>
                <th>Lokasi Ruang</th>
                <th>Waktu Mulai</th>
                <th>Status Sistem</th>
                <th width="130">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $st): ?>
                <?php $sess = $sessMap[(int) $st['id']] ?? null; ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td class="font-monospace"><?= esc($st['username']) ?></td>
                    <td><?= esc($st['full_name']) ?></td>
                    <td><?= esc($st['class_name']) ?></td>
                    <td><?= esc($st['room_name']) ?></td>
                    <td><?= esc($sess['started_at'] ?? '-') ?></td>
                    <td><?= esc($sess['status'] ?? 'Belum Hadir') ?></td>
                    <td></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row mt-4">
        <div class="col-7">
            <div class="border p-2" style="min-height:90px;">
                <strong>Catatan / Berita Acara Ruangan:</strong>
            </div>
        </div>
        <div class="col-5 text-center">
            <div>Pengawas Ruang Ujian,</div>
            <div style="height:60px;"></div>
            <div>( ____________________________ )</div>
        </div>
    </div>
</div>
</body>
</html>
