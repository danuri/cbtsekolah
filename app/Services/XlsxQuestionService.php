<?php

namespace App\Services;

use App\Models\QuestionModel;
use App\Models\StimulusModel;
use ZipArchive;

class XlsxQuestionService
{
    /**
     * Import questions (all 6 types + stimuli) from an uploaded .xlsx file into a Question Bank.
     *
     * @param string $xlsxFilePath Path to the uploaded .xlsx file
     * @param int    $bankId       Target question bank ID
     * @param bool   $replaceExisting Whether to delete existing questions/stimuli in the bank before importing
     */
    public static function importFromXlsx(string $xlsxFilePath, int $bankId, bool $replaceExisting = false): array
    {
        $rows = self::readXlsxRows($xlsxFilePath);
        if (empty($rows)) {
            return ['status' => false, 'imported' => 0, 'skipped' => 0, 'message' => 'File Excel (.xlsx) kosong atau tidak dapat dibaca.'];
        }

        $questionModel = new QuestionModel();
        $stimulusModel = new StimulusModel();

        if ($replaceExisting) {
            $questionModel->where('bank_id', $bankId)->delete();
            $stimulusModel->where('bank_id', $bankId)->delete();
        }

        // Map existing stimuli by lowercase title so multiple rows sharing a stimulus title link to the same stimulus record
        $existingStimuli = $stimulusModel->where('bank_id', $bankId)->findAll();
        $stimuliByTitle  = [];
        foreach ($existingStimuli as $st) {
            $stimuliByTitle[mb_strtolower(trim($st['title']), 'UTF-8')] = (int) $st['id'];
        }

        $currentCount = $questionModel->where('bank_id', $bankId)->countAllResults();
        $imported     = 0;
        $skipped      = 0;

        foreach ($rows as $rowIndex => $row) {
            // Skip header row if column B is "Tipe Soal" or "Tipe" or column F is "Pertanyaan"
            $colB = strtoupper(trim((string) ($row[1] ?? '')));
            $colF = trim((string) ($row[5] ?? ''));

            if ($rowIndex === 0 && (str_contains($colB, 'TIPE') || str_contains(strtoupper($colF), 'PERTANYAAN'))) {
                continue;
            }

            // Skip completely empty rows or guide rows
            if ($colB === '' && $colF === '') {
                continue;
            }
            if ($colF === '') {
                $skipped++;
                continue;
            }

            $qType  = self::normalizeQuestionType($colB);
            $weight = max(0.5, (float) str_replace(',', '.', trim((string) ($row[2] ?? '1')) ?: '1'));

            // Stimulus handling (Col D = Judul Wacana, Col E = Isi Wacana)
            $stimTitle   = trim((string) ($row[3] ?? ''));
            $stimContent = trim((string) ($row[4] ?? ''));
            $stimulusId  = null;

            if ($stimTitle !== '') {
                $stimKey = mb_strtolower($stimTitle, 'UTF-8');
                if (isset($stimuliByTitle[$stimKey])) {
                    $stimulusId = $stimuliByTitle[$stimKey];
                    // If existing stimulus had empty content and this row provides content, update it
                    if ($stimContent !== '') {
                        $stimulusModel->update($stimulusId, ['content_html' => nl2br($stimContent)]);
                    }
                } else {
                    $stimulusId = (int) $stimulusModel->insert([
                        'bank_id'      => $bankId,
                        'title'        => $stimTitle,
                        'content_html' => $stimContent !== '' ? nl2br($stimContent) : '<p>' . esc($stimTitle) . '</p>',
                        'media_path'   => null,
                    ], true);
                    $stimuliByTitle[$stimKey] = $stimulusId;
                }
            }

            // Columns G..K (indexes 6..10): Opsi A..E / Pernyataan 1..4 / Premis 1..4
            $colsGK = [
                'A' => trim((string) ($row[6] ?? '')),
                'B' => trim((string) ($row[7] ?? '')),
                'C' => trim((string) ($row[8] ?? '')),
                'D' => trim((string) ($row[9] ?? '')),
                'E' => trim((string) ($row[10] ?? '')),
            ];

            // Columns L..O (indexes 11..14): Pasangan Respon 1..4
            $colsLO = [
                1 => trim((string) ($row[11] ?? '')),
                2 => trim((string) ($row[12] ?? '')),
                3 => trim((string) ($row[13] ?? '')),
                4 => trim((string) ($row[14] ?? '')),
            ];

            // Column P (index 15): Kunci Jawaban / Rubrik
            $rawKey = trim((string) ($row[15] ?? ''));

            [$optionsJson, $answerKeyJson] = self::buildOptionsAndKey($qType, $colsGK, $colsLO, $rawKey);

            $currentCount++;
            $orderNo = (int) ($row[0] ?? 0);
            if ($orderNo <= 0 || ! $replaceExisting) {
                $orderNo = $currentCount;
            }

            $questionModel->insert([
                'bank_id'         => $bankId,
                'stimulus_id'     => $stimulusId,
                'order_no'        => $orderNo,
                'question_type'   => $qType,
                'question_text'   => $colF,
                'media_path'      => null,
                'options_json'    => $optionsJson,
                'answer_key_json' => $answerKeyJson,
                'weight'          => $weight,
            ]);
            $imported++;
        }

        ExamCacheService::syncAndBuildCache($bankId);

        return [
            'status'   => $imported > 0,
            'imported' => $imported,
            'skipped'  => $skipped,
            'message'  => "Berhasil mengimpor {$imported} butir soal dari Excel (.xlsx)" . ($skipped > 0 ? " ({$skipped} baris dilewati)." : '.'),
        ];
    }

    /**
     * Generate a ready-to-use .xlsx template containing example rows for all 6 question types.
     */
    public static function generateTemplateXlsx(): string
    {
        $rows = [
            self::headerRow(),
            [
                '1',
                'PG',
                '2',
                'Wacana 1: Energi Surya Sekolah',
                'SMA Harapan memasang panel surya yang menghasilkan 120 kWh di bulan Januari, 150 kWh di bulan Februari, dan 180 kWh di bulan Maret.',
                'Berdasarkan Wacana 1, berapakah total energi listrik yang dihasilkan selama tiga bulan?',
                '350 kWh',
                '420 kWh',
                '450 kWh',
                '480 kWh',
                '500 kWh',
                '',
                '',
                '',
                '',
                'C',
            ],
            [
                '2',
                'PGK',
                '3',
                'Wacana 1: Energi Surya Sekolah',
                '',
                'Manakah pernyataan yang BENAR sesuai Wacana 1? (Pilih lebih dari satu jawaban)',
                'Kenaikan produksi energi tiap bulan tetap 30 kWh',
                'Rata-rata produksi per bulan adalah 150 kWh',
                'Produksi bulan Januari paling tinggi',
                'Produksi bulan Maret mencapai 180 kWh',
                '',
                '',
                '',
                '',
                '',
                'A,B,D',
            ],
            [
                '3',
                'BS',
                '3',
                '',
                '',
                'Tentukan apakah pernyataan matematika berikut Benar (B) atau Salah (S)!',
                'Bilangan 17 merupakan bilangan prima',
                'Hasil dari 2 pangkat 5 adalah 64',
                'Jumlah sudut segitiga datar adalah 180 derajat',
                '',
                '',
                '',
                '',
                '',
                '',
                'B,S,B',
            ],
            [
                '4',
                'JODOH',
                '3',
                '',
                '',
                'Jodohkan rumus luas bangun datar berikut dengan nama bangun yang tepat!',
                'Luas = panjang x lebar',
                'Luas = 1/2 x alas x tinggi',
                'Luas = pi x r^2',
                '',
                '',
                'Persegi Panjang',
                'Segitiga',
                'Lingkaran',
                '',
                '',
            ],
            [
                '5',
                'ISIAN',
                '3',
                '',
                '',
                'Jika 3x + 5 = 20, berapakah nilai x?',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '5, lima',
            ],
            [
                '6',
                'ESAI',
                '6',
                'Wacana 1: Energi Surya Sekolah',
                '',
                'Jelaskan manfaat penggunaan energi surya di sekolah bagi lingkungan dan hitung penghematannya jika 1 kWh = Rp1.500!',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'Menjelaskan pengurangan emisi karbon + menghitung 450 kWh x Rp1.500 = Rp675.000',
            ],
        ];

        return self::buildXlsxBinary($rows, 'Template Soal CBT');
    }

    /**
     * Export an existing Question Bank's questions & stimuli to an .xlsx binary string.
     */
    public static function exportBankToXlsx(int $bankId): string
    {
        $questionModel = new QuestionModel();
        $stimulusModel = new StimulusModel();

        $stimuli   = $stimulusModel->where('bank_id', $bankId)->findAll();
        $stimMap   = array_column($stimuli, null, 'id');
        $questions = $questionModel->where('bank_id', $bankId)->orderBy('order_no', 'ASC')->orderBy('id', 'ASC')->findAll();

        $typeToShort = [
            'single_choice'   => 'PG',
            'multiple_choice' => 'PGK',
            'true_false'      => 'BS',
            'matching'        => 'JODOH',
            'short_answer'    => 'ISIAN',
            'essay'           => 'ESAI',
        ];

        $rows   = [self::headerRow()];
        $seenSt = [];

        foreach ($questions as $idx => $q) {
            $shortType = $typeToShort[$q['question_type']] ?? 'PG';
            $stim      = (! empty($q['stimulus_id']) && isset($stimMap[$q['stimulus_id']])) ? $stimMap[$q['stimulus_id']] : null;
            $stimTitle = $stim ? $stim['title'] : '';
            $stimBody  = '';
            if ($stim && ! isset($seenSt[$stim['id']])) {
                $stimBody             = trim(strip_tags((string) $stim['content_html']));
                $seenSt[$stim['id']]  = true;
            }

            $opts = ! empty($q['options_json']) ? json_decode($q['options_json'], true) : null;
            $key  = ! empty($q['answer_key_json']) ? json_decode($q['answer_key_json'], true) : null;

            $g = $h = $i = $j = $k = '';
            $l = $m = $n = $o = '';
            $p = '';

            if (in_array($q['question_type'], ['single_choice', 'multiple_choice'], true) && is_array($opts)) {
                $optValues = array_values($opts);
                $g = $optValues[0]['text'] ?? '';
                $h = $optValues[1]['text'] ?? '';
                $i = $optValues[2]['text'] ?? '';
                $j = $optValues[3]['text'] ?? '';
                $k = $optValues[4]['text'] ?? '';
                $p = is_array($key) ? implode(',', $key) : (string) $key;
            } elseif ($q['question_type'] === 'true_false' && is_array($opts)) {
                $optValues = array_values($opts);
                $g = $optValues[0]['text'] ?? '';
                $h = $optValues[1]['text'] ?? '';
                $i = $optValues[2]['text'] ?? '';
                $j = $optValues[3]['text'] ?? '';
                $tfKeys = [];
                foreach ($optValues as $ov) {
                    $ans = $key[$ov['id']] ?? 'T';
                    $tfKeys[] = ($ans === 'F') ? 'S' : 'B';
                }
                $p = implode(',', $tfKeys);
            } elseif ($q['question_type'] === 'matching' && is_array($opts)) {
                $premises  = array_values($opts['premises'] ?? []);
                $responses = array_column($opts['responses'] ?? [], 'text', 'id');
                $g = $premises[0]['text'] ?? '';
                $h = $premises[1]['text'] ?? '';
                $i = $premises[2]['text'] ?? '';
                $j = $premises[3]['text'] ?? '';

                $l = isset($premises[0]) ? ($responses[$key[$premises[0]['id']] ?? 'R1'] ?? '') : '';
                $m = isset($premises[1]) ? ($responses[$key[$premises[1]['id']] ?? 'R2'] ?? '') : '';
                $n = isset($premises[2]) ? ($responses[$key[$premises[2]['id']] ?? 'R3'] ?? '') : '';
                $o = isset($premises[3]) ? ($responses[$key[$premises[3]['id']] ?? 'R4'] ?? '') : '';
            } elseif ($q['question_type'] === 'short_answer') {
                $p = is_array($key) ? implode(', ', $key) : (string) $key;
            } elseif ($q['question_type'] === 'essay') {
                $p = (string) $key;
            }

            $rows[] = [
                (string) ($idx + 1),
                $shortType,
                (string) ((float) $q['weight']),
                $stimTitle,
                $stimBody,
                $q['question_text'],
                $g,
                $h,
                $i,
                $j,
                $k,
                $l,
                $m,
                $n,
                $o,
                $p,
            ];
        }

        return self::buildXlsxBinary($rows, 'Bank Soal ' . $bankId);
    }

    private static function headerRow(): array
    {
        return [
            'No',
            'Tipe Soal (PG/PGK/BS/JODOH/ISIAN/ESAI)',
            'Bobot',
            'Judul Wacana (Opsional)',
            'Isi Wacana (Opsional)',
            'Pertanyaan',
            'Opsi A / Pernyataan 1 / Premis 1',
            'Opsi B / Pernyataan 2 / Premis 2',
            'Opsi C / Pernyataan 3 / Premis 3',
            'Opsi D / Pernyataan 4 / Premis 4',
            'Opsi E (Khusus PG/PGK)',
            'Pasangan Respon 1 (Khusus JODOH)',
            'Pasangan Respon 2 (Khusus JODOH)',
            'Pasangan Respon 3 (Khusus JODOH)',
            'Pasangan Respon 4 (Khusus JODOH)',
            'Kunci Jawaban / Rubrik',
        ];
    }

    private static function normalizeQuestionType(string $raw): string
    {
        $code = strtoupper(trim($raw));
        return match ($code) {
            'PG', 'SINGLE_CHOICE', 'PILIHAN GANDA'           => 'single_choice',
            'PGK', 'MULTIPLE_CHOICE', 'PG KOMPLEKS'          => 'multiple_choice',
            'BS', 'TRUE_FALSE', 'BENAR SALAH', 'BENAR/SALAH' => 'true_false',
            'JODOH', 'MATCHING', 'MENJODOHKAN'               => 'matching',
            'ISIAN', 'SHORT_ANSWER', 'ISIAN SINGKAT'         => 'short_answer',
            'ESAI', 'ESSAY', 'URAIAN'                        => 'essay',
            default                                          => 'single_choice',
        };
    }

    private static function buildOptionsAndKey(string $qType, array $colsGK, array $colsLO, string $rawKey): array
    {
        switch ($qType) {
            case 'single_choice':
                $options = [];
                foreach ($colsGK as $letter => $txt) {
                    if ($txt !== '') {
                        $options[] = ['id' => $letter, 'text' => $txt];
                    }
                }
                $cleanKey = strtoupper(trim($rawKey));
                if (! in_array($cleanKey, ['A', 'B', 'C', 'D', 'E'], true)) {
                    $cleanKey = 'A';
                }
                return [
                    json_encode($options, JSON_UNESCAPED_UNICODE),
                    json_encode($cleanKey, JSON_UNESCAPED_UNICODE),
                ];

            case 'multiple_choice':
                $options = [];
                foreach ($colsGK as $letter => $txt) {
                    if ($txt !== '') {
                        $options[] = ['id' => $letter, 'text' => $txt];
                    }
                }
                $parts    = preg_split('/[\s,;]+/', strtoupper($rawKey)) ?: ['A'];
                $validKey = array_values(array_intersect($parts, ['A', 'B', 'C', 'D', 'E']));
                if (empty($validKey)) {
                    $validKey = ['A'];
                }
                return [
                    json_encode($options, JSON_UNESCAPED_UNICODE),
                    json_encode($validKey, JSON_UNESCAPED_UNICODE),
                ];

            case 'true_false':
                $statements = [];
                $ansMap     = [];
                $keyParts   = array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', strtoupper($rawKey)) ?: [])));
                $stmtList   = array_values([$colsGK['A'], $colsGK['B'], $colsGK['C'], $colsGK['D']]);
                foreach ($stmtList as $idx => $stmtText) {
                    if ($stmtText === '') {
                        continue;
                    }
                    $id           = (string) ($idx + 1);
                    $statements[] = ['id' => $id, 'text' => $stmtText];
                    $kToken       = $keyParts[$idx] ?? 'B';
                    $ansMap[$id]  = in_array($kToken, ['S', 'F', 'SALAH', 'FALSE', '0'], true) ? 'F' : 'T';
                }
                return [
                    json_encode($statements, JSON_UNESCAPED_UNICODE),
                    json_encode($ansMap, JSON_UNESCAPED_UNICODE),
                ];

            case 'matching':
                $premises  = [];
                $responses = [];
                $pairMap   = [];
                $pList     = [1 => $colsGK['A'], 2 => $colsGK['B'], 3 => $colsGK['C'], 4 => $colsGK['D']];
                foreach ($pList as $i => $pTxt) {
                    $rTxt = $colsLO[$i] ?? '';
                    if ($pTxt !== '' && $rTxt !== '') {
                        $pId           = 'P' . $i;
                        $rId           = 'R' . $i;
                        $premises[]    = ['id' => $pId, 'text' => $pTxt];
                        $responses[]   = ['id' => $rId, 'text' => $rTxt];
                        $pairMap[$pId] = $rId;
                    }
                }
                return [
                    json_encode(['premises' => $premises, 'responses' => $responses], JSON_UNESCAPED_UNICODE),
                    json_encode($pairMap, JSON_UNESCAPED_UNICODE),
                ];

            case 'short_answer':
                $parts = array_values(array_filter(array_map('trim', explode(',', $rawKey)), static fn ($v) => $v !== ''));
                return [
                    null,
                    json_encode($parts ?: ['jawaban'], JSON_UNESCAPED_UNICODE),
                ];

            case 'essay':
            default:
                return [
                    null,
                    json_encode($rawKey, JSON_UNESCAPED_UNICODE),
                ];
        }
    }

    /**
     * Native lightweight .xlsx reader using ZipArchive and SimpleXML.
     * Supports sharedStrings, inlineStr, and sparse cell references (A1..Z999).
     */
    public static function readXlsxRows(string $filePath): array
    {
        if (! is_file($filePath)) {
            return [];
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssXml         = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $ssDoc = @simplexml_load_string($ssXml);
            if ($ssDoc) {
                foreach ($ssDoc->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheetDoc = @simplexml_load_string($sheetXml);
        if (! $sheetDoc || ! isset($sheetDoc->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($sheetDoc->sheetData->row as $rowNode) {
            $rowCells = array_fill(0, 16, '');
            $colIdx   = 0;

            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                if ($ref !== '' && preg_match('/^([A-Z]+)\d+$/i', $ref, $m)) {
                    $colIdx = self::colLettersToIndex($m[1]);
                }

                $type = (string) ($cell['t'] ?? '');
                $val  = '';

                if ($type === 's') {
                    $ssIndex = (int) ($cell->v ?? 0);
                    $val     = $sharedStrings[$ssIndex] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $val = (string) $cell->is->t;
                    } elseif (isset($cell->is->r)) {
                        foreach ($cell->is->r as $run) {
                            $val .= (string) $run->t;
                        }
                    }
                } else {
                    $val = isset($cell->v) ? (string) $cell->v : '';
                }

                $rowCells[$colIdx] = $val;
                $colIdx++;
            }

            $rows[] = $rowCells;
        }

        return $rows;
    }

    private static function colLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $len     = strlen($letters);
        $num     = 0;
        for ($i = 0; $i < $len; $i++) {
            $num = $num * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $num - 1);
    }

    private static function indexToColLetters(int $index): string
    {
        $num     = $index + 1;
        $letters = '';
        while ($num > 0) {
            $mod     = ($num - 1) % 26;
            $letters = chr(65 + $mod) . $letters;
            $num     = (int) (($num - $mod) / 26);
        }
        return $letters;
    }

    /**
     * Build a clean OpenXML .xlsx binary in memory.
     */
    public static function buildXlsxBinary(array $rows, string $sheetTitle = 'Soal CBT'): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'cbt_xlsx_');
        $zip     = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

        $cleanSheetName = htmlspecialchars(mb_substr($sheetTitle, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="' . $cleanSheetName . '" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="2">
        <font><sz val="11"/><name val="Calibri"/></font>
        <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    </fonts>
    <fills count="3">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
        <fill><patternFill patternType="solid"><fgColor rgb="FF6D3FE0"/></patternFill></fill>
    </fills>
    <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="2">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
        <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    </cellXfs>
</styleSheet>');

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>';

        foreach ($rows as $rIdx => $row) {
            $rowNum    = $rIdx + 1;
            $styleAttr = ($rIdx === 0) ? ' s="1"' : '';
            $sheetXml .= '<row r="' . $rowNum . '">';
            foreach (array_values($row) as $cIdx => $cellVal) {
                $colRef  = self::indexToColLetters($cIdx) . $rowNum;
                $escaped = htmlspecialchars((string) $cellVal, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetXml .= '<c r="' . $colRef . '" t="inlineStr"' . $styleAttr . '><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);
        return $binary;
    }
}
