<?php

namespace App\Controllers\Teacher;

use App\Controllers\BaseController;
use App\Models\QuestionBankModel;
use App\Models\QuestionModel;
use App\Models\StimulusModel;
use App\Models\SubjectModel;
use App\Services\ExamCacheService;
use App\Services\XlsxQuestionService;

class QuestionBankController extends BaseController
{
    public function index()
    {
        $teacherId    = (int) session()->get('user_id');
        $bankModel    = new QuestionBankModel();
        $subjectModel = new SubjectModel();

        $banks = $bankModel
            ->select('question_banks.*, subjects.name as subject_name, subjects.code as subject_code')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('question_banks.teacher_id', $teacherId)
            ->orderBy('question_banks.updated_at', 'DESC')
            ->findAll();

        return view('teacher/banks', [
            'title'    => 'Bank Soal Saya',
            'banks'    => $banks,
            'subjects' => $subjectModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function saveBank()
    {
        $teacherId = (int) session()->get('user_id');
        $bankModel = new QuestionBankModel();
        $id        = $this->request->getPost('id');

        $data = [
            'teacher_id'  => $teacherId,
            'subject_id'  => (int) $this->request->getPost('subject_id'),
            'title'       => trim((string) $this->request->getPost('title')),
            'grade_level' => trim((string) $this->request->getPost('grade_level')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if ($id) {
            $bankModel->update($id, $data);
            $bankId = (int) $id;
        } else {
            $data['status'] = 'draft';
            $bankId         = (int) $bankModel->insert($data, true);
        }

        // Check if teacher also attached an .xlsx file while creating/updating the bank
        $xlsxFile = $this->request->getFile('xlsx_file');
        if ($xlsxFile && $xlsxFile->isValid() && ! $xlsxFile->hasMoved()) {
            $ext = strtolower((string) $xlsxFile->getClientExtension());
            if ($ext === 'xlsx') {
                $res = XlsxQuestionService::importFromXlsx($xlsxFile->getTempName(), $bankId, false);
                return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Bank soal disimpan. ' . $res['message']);
            }
        }

        return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Bank soal berhasil disimpan. Silakan kelola butir soal.');
    }

    public function downloadTemplateXlsx()
    {
        $binary = XlsxQuestionService::generateTemplateXlsx();
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="Template_Import_Bank_Soal_CBT_6_Tipe.xlsx"')
            ->setBody($binary);
    }

    public function exportBankXlsx(int $bankId)
    {
        $teacherId = (int) session()->get('user_id');
        $bankModel = new QuestionBankModel();
        $bank      = $bankModel->where('id', $bankId)->where('teacher_id', $teacherId)->first();
        if (! $bank) {
            return redirect()->to('/teacher/banks')->with('error', 'Bank soal tidak ditemukan.');
        }

        $binary   = XlsxQuestionService::exportBankToXlsx($bankId);
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $bank['title']) ?: ('Bank_Soal_' . $bankId);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $safeName . '.xlsx"')
            ->setBody($binary);
    }

    public function importQuestionsXlsx(int $bankId)
    {
        $teacherId = (int) session()->get('user_id');
        $bankModel = new QuestionBankModel();
        $bank      = $bankModel->where('id', $bankId)->where('teacher_id', $teacherId)->first();
        if (! $bank) {
            return redirect()->to('/teacher/banks')->with('error', 'Bank soal tidak ditemukan.');
        }

        $xlsxFile = $this->request->getFile('xlsx_file');
        if (! $xlsxFile || ! $xlsxFile->isValid()) {
            return redirect()->to('/teacher/banks/' . $bankId)->with('error', 'Silakan pilih file Excel (.xlsx) yang valid.');
        }

        $ext = strtolower((string) $xlsxFile->getClientExtension());
        if ($ext !== 'xlsx') {
            return redirect()->to('/teacher/banks/' . $bankId)->with('error', 'Format file harus .xlsx (Microsoft Excel).');
        }

        $replace = $this->request->getPost('import_mode') === 'replace';
        $res     = XlsxQuestionService::importFromXlsx($xlsxFile->getTempName(), $bankId, $replace);

        if (! $res['status']) {
            return redirect()->to('/teacher/banks/' . $bankId)->with('error', $res['message']);
        }

        return redirect()->to('/teacher/banks/' . $bankId)->with('success', $res['message']);
    }

    public function deleteBank(int $bankId)
    {
        $teacherId = (int) session()->get('user_id');
        $bankModel = new QuestionBankModel();
        $bank      = $bankModel->where('id', $bankId)->where('teacher_id', $teacherId)->first();
        if ($bank) {
            (new QuestionModel())->where('bank_id', $bankId)->delete();
            (new StimulusModel())->where('bank_id', $bankId)->delete();
            $bankModel->delete($bankId);
        }
        return redirect()->to('/teacher/banks')->with('success', 'Bank soal berhasil dihapus.');
    }

    public function manage(int $bankId)
    {
        $teacherId     = (int) session()->get('user_id');
        $bankModel     = new QuestionBankModel();
        $questionModel = new QuestionModel();
        $stimulusModel = new StimulusModel();

        $bank = $bankModel
            ->select('question_banks.*, subjects.name as subject_name, subjects.code as subject_code')
            ->join('subjects', 'subjects.id = question_banks.subject_id', 'left')
            ->where('question_banks.id', $bankId)
            ->where('question_banks.teacher_id', $teacherId)
            ->first();

        if (! $bank) {
            return redirect()->to('/teacher/banks')->with('error', 'Bank soal tidak ditemukan.');
        }

        $stimuli   = $stimulusModel->where('bank_id', $bankId)->orderBy('id', 'ASC')->findAll();
        $questions = $questionModel->where('bank_id', $bankId)->orderBy('order_no', 'ASC')->orderBy('id', 'ASC')->findAll();

        return view('teacher/manage_bank', [
            'title'     => 'Kelola Soal: ' . $bank['title'],
            'bank'      => $bank,
            'stimuli'   => $stimuli,
            'questions' => $questions,
        ]);
    }

    public function saveStimulus(int $bankId)
    {
        $stimulusModel = new StimulusModel();
        $id            = $this->request->getPost('id');
        $existingMedia = $id ? ($stimulusModel->find($id)['media_path'] ?? null) : null;

        if ($this->request->getPost('remove_media')) {
            $existingMedia = null;
        }

        $uploadedMedia = $this->handleMediaUpload('media_file');
        $finalMedia    = $uploadedMedia ?? $existingMedia;

        $data = [
            'bank_id'      => $bankId,
            'title'        => trim((string) $this->request->getPost('title')),
            'content_html' => trim((string) $this->request->getPost('content_html')),
            'media_path'   => $finalMedia,
        ];

        if ($id) {
            $stimulusModel->update($id, $data);
        } else {
            $stimulusModel->insert($data);
        }

        ExamCacheService::syncAndBuildCache($bankId);
        return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Wacana / Stimulus berhasil disimpan.');
    }

    public function deleteStimulus(int $bankId, int $stimulusId)
    {
        (new StimulusModel())->where('id', $stimulusId)->where('bank_id', $bankId)->delete();
        (new QuestionModel())->where('bank_id', $bankId)->where('stimulus_id', $stimulusId)->set(['stimulus_id' => null])->update();
        ExamCacheService::syncAndBuildCache($bankId);
        return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Wacana / Stimulus berhasil dihapus.');
    }

    public function saveQuestion(int $bankId)
    {
        $questionModel = new QuestionModel();
        $id            = $this->request->getPost('id');
        $type          = (string) $this->request->getPost('question_type');
        $weight        = max(0.5, (float) ($this->request->getPost('weight') ?: 1));
        $stimulusId    = $this->request->getPost('stimulus_id') ? (int) $this->request->getPost('stimulus_id') : null;
        $orderNo       = (int) ($this->request->getPost('order_no') ?: ($questionModel->where('bank_id', $bankId)->countAllResults() + 1));

        $existingMedia = $id ? ($questionModel->find($id)['media_path'] ?? null) : null;
        if ($this->request->getPost('remove_media')) {
            $existingMedia = null;
        }
        $uploadedMedia = $this->handleMediaUpload('media_file');
        $finalMedia    = $uploadedMedia ?? $existingMedia;

        [$optionsJson, $answerKeyJson] = $this->parseQuestionTypeInput($type);

        $data = [
            'bank_id'         => $bankId,
            'stimulus_id'     => $stimulusId,
            'order_no'        => $orderNo,
            'question_type'   => $type,
            'question_text'   => trim((string) $this->request->getPost('question_text')),
            'media_path'      => $finalMedia,
            'options_json'    => $optionsJson,
            'answer_key_json' => $answerKeyJson,
            'weight'          => $weight,
        ];

        if ($id) {
            $questionModel->update($id, $data);
        } else {
            $questionModel->insert($data);
        }

        ExamCacheService::syncAndBuildCache($bankId);
        return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Butir soal berhasil disimpan & cache JSON diperbarui.');
    }

    public function deleteQuestion(int $bankId, int $questionId)
    {
        (new QuestionModel())->where('id', $questionId)->where('bank_id', $bankId)->delete();
        ExamCacheService::syncAndBuildCache($bankId);
        return redirect()->to('/teacher/banks/' . $bankId)->with('success', 'Butir soal berhasil dihapus.');
    }

    public function publish(int $bankId)
    {
        $status = $this->request->getPost('status') === 'draft' ? 'draft' : 'ready';
        $res    = ExamCacheService::syncAndBuildCache($bankId, $status);

        if ($status === 'ready' && ($res['total_questions'] ?? 0) === 0) {
            ExamCacheService::syncAndBuildCache($bankId, 'draft');
            return redirect()->to('/teacher/banks/' . $bankId)->with('error', 'Tidak dapat menerbitkan bank soal yang masih kosong.');
        }

        $msg = $status === 'ready'
            ? 'Bank Soal telah diterbitkan (Siap Digunakan oleh Admin) dan Static JSON Cache telah di-compile!'
            : 'Status Bank Soal dikembalikan ke Draft.';

        return redirect()->to('/teacher/banks/' . $bankId)->with('success', $msg);
    }

    public function importQuestionsJson(int $bankId)
    {
        $jsonRaw = trim((string) $this->request->getPost('questions_json'));
        $items   = json_decode($jsonRaw, true);

        if (! is_array($items) || empty($items)) {
            return redirect()->to('/teacher/banks/' . $bankId)->with('error', 'Format JSON soal tidak valid.');
        }

        $questionModel = new QuestionModel();
        $count         = $questionModel->where('bank_id', $bankId)->countAllResults();
        $inserted      = 0;

        foreach ($items as $item) {
            if (empty($item['question_text']) || empty($item['question_type'])) {
                continue;
            }
            $count++;
            $questionModel->insert([
                'bank_id'         => $bankId,
                'stimulus_id'     => null,
                'order_no'        => $count,
                'question_type'   => $item['question_type'],
                'question_text'   => $item['question_text'],
                'options_json'    => isset($item['options']) ? json_encode($item['options'], JSON_UNESCAPED_UNICODE) : null,
                'answer_key_json' => isset($item['answer_key']) ? json_encode($item['answer_key'], JSON_UNESCAPED_UNICODE) : null,
                'weight'          => (float) ($item['weight'] ?? 1.0),
            ]);
            $inserted++;
        }

        ExamCacheService::syncAndBuildCache($bankId);
        return redirect()->to('/teacher/banks/' . $bankId)->with('success', "Berhasil mengimpor {$inserted} butir soal.");
    }

    private function handleMediaUpload(string $fieldName): ?string
    {
        $file = $this->request->getFile($fieldName);
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $ext     = strtolower((string) $file->getClientExtension());
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if (! in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'questions';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = 'q_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $newName);

        return 'uploads/questions/' . $newName;
    }

    private function parseQuestionTypeInput(string $type): array
    {
        $keys = ['A', 'B', 'C', 'D', 'E'];

        switch ($type) {
            case 'single_choice':
                $options = [];
                foreach ($keys as $k) {
                    $txt = trim((string) $this->request->getPost('opt_' . $k));
                    if ($txt !== '') {
                        $options[] = ['id' => $k, 'text' => $txt];
                    }
                }
                $correct = (string) ($this->request->getPost('single_correct') ?: 'A');
                return [
                    json_encode($options, JSON_UNESCAPED_UNICODE),
                    json_encode($correct, JSON_UNESCAPED_UNICODE),
                ];

            case 'multiple_choice':
                $options = [];
                foreach ($keys as $k) {
                    $txt = trim((string) $this->request->getPost('opt_' . $k));
                    if ($txt !== '') {
                        $options[] = ['id' => $k, 'text' => $txt];
                    }
                }
                $correctArr = (array) ($this->request->getPost('multi_correct') ?: ['A']);
                return [
                    json_encode($options, JSON_UNESCAPED_UNICODE),
                    json_encode(array_values($correctArr), JSON_UNESCAPED_UNICODE),
                ];

            case 'true_false':
                $statements = [];
                $ansMap     = [];
                for ($i = 1; $i <= 4; $i++) {
                    $stmt = trim((string) $this->request->getPost('tf_stmt_' . $i));
                    if ($stmt !== '') {
                        $id           = (string) $i;
                        $statements[] = ['id' => $id, 'text' => $stmt];
                        $ansMap[$id]  = $this->request->getPost('tf_ans_' . $i) === 'F' ? 'F' : 'T';
                    }
                }
                return [
                    json_encode($statements, JSON_UNESCAPED_UNICODE),
                    json_encode($ansMap, JSON_UNESCAPED_UNICODE),
                ];

            case 'matching':
                $premises  = [];
                $responses = [];
                $pairMap   = [];
                for ($i = 1; $i <= 4; $i++) {
                    $pTxt = trim((string) $this->request->getPost('match_p_' . $i));
                    $rTxt = trim((string) $this->request->getPost('match_r_' . $i));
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
                $rawAnswers = trim((string) $this->request->getPost('short_answers'));
                $parts      = array_values(array_filter(array_map('trim', explode(',', $rawAnswers)), static fn ($v) => $v !== ''));
                return [
                    null,
                    json_encode($parts ?: ['jawaban'], JSON_UNESCAPED_UNICODE),
                ];

            case 'essay':
            default:
                $rubric = trim((string) $this->request->getPost('essay_rubric'));
                return [
                    null,
                    json_encode($rubric, JSON_UNESCAPED_UNICODE),
                ];
        }
    }
}
