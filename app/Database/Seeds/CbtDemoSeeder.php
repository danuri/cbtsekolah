<?php

namespace App\Database\Seeds;

use App\Services\ExamCacheService;
use CodeIgniter\Database\Seeder;

class CbtDemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Classes
        $this->db->table('classes')->insertBatch([
            ['id' => 1, 'name' => 'X-MIPA-1', 'grade_level' => '10', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'X-IPS-1', 'grade_level' => '10', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. Seed Subjects
        $this->db->table('subjects')->insertBatch([
            ['id' => 1, 'code' => 'MTK', 'name' => 'Matematika & Literasi Numerasi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'code' => 'BIN', 'name' => 'Bahasa Indonesia', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Seed Exam Rooms (Locations)
        $this->db->table('exam_rooms')->insertBatch([
            ['id' => 1, 'name' => 'Lab Komputer 1', 'location_note' => 'Gedung A Lantai 2', 'capacity' => 36, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Lab Komputer 2', 'location_note' => 'Gedung A Lantai 3', 'capacity' => 36, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Seed Users (1 Admin, 1 Teacher, 3 Students)
        $this->db->table('users')->insertBatch([
            [
                'id'                => 1,
                'username'          => 'admin',
                'password_hash'     => password_hash('admin123', PASSWORD_DEFAULT),
                'raw_password_card' => null,
                'full_name'         => 'Administrator Panitia CBT',
                'role'              => 'admin',
                'class_id'          => null,
                'room_id'           => null,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 2,
                'username'          => 'guru1',
                'password_hash'     => password_hash('guru123', PASSWORD_DEFAULT),
                'raw_password_card' => null,
                'full_name'         => 'Dra. Ratna Sari, M.Pd.',
                'role'              => 'teacher',
                'class_id'          => null,
                'room_id'           => null,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 3,
                'username'          => 'siswa1',
                'password_hash'     => password_hash('siswa123', PASSWORD_DEFAULT),
                'raw_password_card' => 'siswa123',
                'full_name'         => 'Andi Pratama Putra',
                'role'              => 'student',
                'class_id'          => 1,
                'room_id'           => 1,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 4,
                'username'          => 'siswa2',
                'password_hash'     => password_hash('siswa123', PASSWORD_DEFAULT),
                'raw_password_card' => 'siswa123',
                'full_name'         => 'Bunga Citra Lestari',
                'role'              => 'student',
                'class_id'          => 1,
                'room_id'           => 1,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 5,
                'username'          => 'siswa3',
                'password_hash'     => password_hash('siswa123', PASSWORD_DEFAULT),
                'raw_password_card' => 'siswa123',
                'full_name'         => 'Chandra Wijaya',
                'role'              => 'student',
                'class_id'          => 2,
                'room_id'           => 2,
                'is_active'         => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ]);

        // 5. Seed Question Bank with All 6 Question Types
        $this->db->table('question_banks')->insert([
            'id'              => 1,
            'teacher_id'      => 2,
            'subject_id'      => 1,
            'title'           => 'Ujian Sekolah & AKM Numerasi (6 Tipe Soal Lengkap)',
            'grade_level'     => '10',
            'description'     => 'Paket soal demonstrasi mencakup Pilihan Ganda, PG Kompleks, Benar/Salah, Menjodohkan, Isian Singkat, dan Esai.',
            'status'          => 'ready',
            'total_questions' => 6,
            'total_weight'    => 20.00,
            'has_essay'       => 1,
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        // 6. Seed Stimulus Wacana
        $this->db->table('stimuli')->insert([
            'id'           => 1,
            'bank_id'      => 1,
            'title'        => 'Wacana 1: Data Produksi Energi Terbarukan Sekolah Hijau',
            'content_html' => '<p>SMA Negeri Harapan memasang panel surya di atap laboratorium komputer. Pada bulan Januari panel menghasilkan <strong>120 kWh</strong>, bulan Februari <strong>150 kWh</strong>, dan bulan Maret <strong>180 kWh</strong>. Setiap 1 kWh menghemat biaya listrik sebesar Rp1.500,00.</p>',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        // 7. Seed 6 Questions (1 of each type)
        $this->db->table('questions')->insertBatch([
            [
                'id'              => 1,
                'bank_id'         => 1,
                'stimulus_id'     => 1,
                'order_no'        => 1,
                'question_type'   => 'single_choice',
                'question_text'   => 'Berdasarkan Wacana 1, berapakah total energi listrik yang dihasilkan panel surya selama tiga bulan (Januari - Maret)?',
                'options_json'    => json_encode([
                    ['id' => 'A', 'text' => '350 kWh'],
                    ['id' => 'B', 'text' => '420 kWh'],
                    ['id' => 'C', 'text' => '450 kWh'],
                    ['id' => 'D', 'text' => '480 kWh'],
                ], JSON_UNESCAPED_UNICODE),
                'answer_key_json' => json_encode('C'),
                'weight'          => 2.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 2,
                'bank_id'         => 1,
                'stimulus_id'     => 1,
                'order_no'        => 2,
                'question_type'   => 'multiple_choice',
                'question_text'   => 'Manakah di antara pernyataan berikut yang <strong>BENAR</strong> sesuai data pada Wacana 1? <em>(Pilih lebih dari satu jawaban benar)</em>',
                'options_json'    => json_encode([
                    ['id' => 'A', 'text' => 'Kenaikan produksi energi setiap bulan selalu tetap yaitu 30 kWh.'],
                    ['id' => 'B', 'text' => 'Rata-rata produksi energi per bulan adalah 150 kWh.'],
                    ['id' => 'C', 'text' => 'Penghematan biaya pada bulan Januari adalah Rp300.000,00.'],
                    ['id' => 'D', 'text' => 'Penghematan biaya pada bulan Februari adalah Rp225.000,00.'],
                ], JSON_UNESCAPED_UNICODE),
                'answer_key_json' => json_encode(['A', 'B', 'D']),
                'weight'          => 3.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 3,
                'bank_id'         => 1,
                'stimulus_id'     => null,
                'order_no'        => 3,
                'question_type'   => 'true_false',
                'question_text'   => 'Tentukan apakah pernyataan-pernyataan matematika berikut bernilai <strong>Benar</strong> atau <strong>Salah</strong>!',
                'options_json'    => json_encode([
                    ['id' => '1', 'text' => 'Bilangan 17 merupakan bilangan prima.'],
                    ['id' => '2', 'text' => 'Hasil dari 2^5 adalah 64.'],
                    ['id' => '3', 'text' => 'Jumlah sudut dalam segitiga datar adalah 180 derajat.'],
                ], JSON_UNESCAPED_UNICODE),
                'answer_key_json' => json_encode(['1' => 'T', '2' => 'F', '3' => 'T']),
                'weight'          => 3.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 4,
                'bank_id'         => 1,
                'stimulus_id'     => null,
                'order_no'        => 4,
                'question_type'   => 'matching',
                'question_text'   => 'Jodohkan rumus bangun datar di sebelah kiri dengan nama bangun datar yang tepat di sebelah kanan!',
                'options_json'    => json_encode([
                    'premises'  => [
                        ['id' => 'P1', 'text' => 'Luas = panjang x lebar'],
                        ['id' => 'P2', 'text' => 'Luas = 1/2 x alas x tinggi'],
                        ['id' => 'P3', 'text' => 'Luas = pi x r^2'],
                    ],
                    'responses' => [
                        ['id' => 'R1', 'text' => 'Persegi Panjang'],
                        ['id' => 'R2', 'text' => 'Segitiga'],
                        ['id' => 'R3', 'text' => 'Lingkaran'],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'answer_key_json' => json_encode(['P1' => 'R1', 'P2' => 'R2', 'P3' => 'R3']),
                'weight'          => 3.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 5,
                'bank_id'         => 1,
                'stimulus_id'     => null,
                'order_no'        => 5,
                'question_type'   => 'short_answer',
                'question_text'   => 'Jika \(3x + 5 = 20\), berapakah nilai \(x\)? <em>(Ketik angkanya saja)</em>',
                'options_json'    => null,
                'answer_key_json' => json_encode(['5', 'lima']),
                'weight'          => 3.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => 6,
                'bank_id'         => 1,
                'stimulus_id'     => 1,
                'order_no'        => 6,
                'question_type'   => 'essay',
                'question_text'   => 'Jelaskan mengapa penggunaan energi surya di sekolah dapat membantu mengurangi emisi karbon dan hitung total penghematan biaya listrik selama 3 bulan pada Wacana 1!',
                'options_json'    => null,
                'answer_key_json' => json_encode('Siswa menjelaskan pengurangan bahan bakar fosil + menghitung 450 kWh x Rp1.500 = Rp675.000.'),
                'weight'          => 6.00,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ]);

        // Build Static JSON Cache for Bank 1
        ExamCacheService::syncAndBuildCache(1, 'ready');

        // 8. Seed Active Exam Schedule with Token CBT26A
        $this->db->table('exam_schedules')->insert([
            'id'                  => 1,
            'bank_id'             => 1,
            'exam_name'           => 'Simulasi CBT & AKM Nasional - Sesi Utama',
            'start_time'          => date('Y-m-d H:i:s', strtotime('-2 hours')),
            'end_time'            => date('Y-m-d H:i:s', strtotime('+14 days')),
            'duration_minutes'    => 60,
            'target_classes_json' => json_encode([1, 2]),
            'target_rooms_json'   => json_encode([1, 2]),
            'token'               => 'CBT26A',
            'randomize_questions' => 0,
            'randomize_options'   => 0,
            'show_score'          => 1,
            'max_violations'      => 3,
            'is_active'           => 1,
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);
    }
}
