<?php

namespace BspEngine\Pages;

use BspEngine\BspPage;

class MmQuizPage extends BspPage
{
    public string $title = 'SAP MM Quiz — Learning Platform';

    private const QUESTIONS = [
        [
            'id' => 1,
            'question' => 'Apa kepanjangan dari PR dalam SAP MM?',
            'options' => ['Purchase Request', 'Purchase Requisition', 'Payment Request', 'Production Report'],
            'correct' => 1,
            'explanation' => 'PR = Purchase Requisition (permintaan pembelian). Dokumen internal yang menyatakan kebutuhan material/jasa.',
        ],
        [
            'id' => 2,
            'question' => 'Tabel SAP manakah yang menyimpan data header Purchase Order?',
            'options' => ['EKKO', 'EKPO', 'EBAN', 'MARA'],
            'correct' => 0,
            'explanation' => 'EKKO adalah tabel header untuk semua dokumen pembelian (PO, Contract, RFQ, Scheduling Agreement). EKPO untuk item-level data.',
        ],
        [
            'id' => 3,
            'question' => 'Transaction Code untuk membuat Purchase Order adalah?',
            'options' => ['ME51N', 'ME21N', 'MIGO', 'MIRO'],
            'correct' => 1,
            'explanation' => 'ME21N = Create Purchase Order. ME51N = Create PR, MIGO = Goods Movement, MIRO = Invoice Receipt.',
        ],
        [
            'id' => 4,
            'question' => 'Movement type 101 digunakan untuk?',
            'options' => ['Goods Issue to Production', 'Goods Receipt ke PO', 'Transfer Posting', 'Reversal GR'],
            'correct' => 1,
            'explanation' => 'Movement type 101 = Goods Receipt terhadap Purchase Order. Menerima barang dari vendor ke stock.',
        ],
        [
            'id' => 5,
            'question' => 'Apa fungsi dari Info Record (EINA/EINE)?',
            'options' => ['Menyimpan data material', 'Menyimpan data vendor-material: harga, terms', 'Menyimpan data PO', 'Menyimpan data stock'],
            'correct' => 1,
            'explanation' => 'Info Record menghubungkan material dengan vendor, menyimpan harga, delivery time, dan data purchasing organization.',
        ],
        [
            'id' => 6,
            'question' => 'Tabel MARD menyimpan data apa?',
            'options' => ['Material description', 'Stock per storage location', 'Plant data', 'Valuation data'],
            'correct' => 1,
            'explanation' => 'MARD menyimpan stock material per storage location (LABST = unrestricted, INSME = inspection, UMLME = transfer).',
        ],
        [
            'id' => 7,
            'question' => 'Apa itu Release Strategy?',
            'options' => [
                'Cara merilis material ke produksi',
                'Mekanisme approval multi-level untuk dokumen pembelian',
                'Strategi pengiriman barang ke customer',
                'Metode penentuan harga material',
            ],
            'correct' => 1,
            'explanation' => 'Release Strategy adalah mekanisme approval di purchasing yang memastikan dokumen (PR/PO) mendapat persetujuan dari otoritas sesuai.',
        ],
        [
            'id' => 8,
            'question' => 'TCode MIGO digunakan untuk?',
            'options' => ['Invoice Verification', 'Create PO', 'Goods Movement (GR/GI/Transfer)', 'Stock Overview'],
            'correct' => 2,
            'explanation' => 'MIGO adalah transaction untuk semua jenis goods movement: goods receipt, goods issue, transfer posting, dan reversal.',
        ],
        [
            'id' => 9,
            'question' => 'Apa yang dimaksud dengan Three-Way Matching?',
            'options' => [
                'Mencocokkan 3 vendor untuk RFQ',
                'Mencocokkan PO, Goods Receipt, dan Invoice',
                'Mencocokkan 3 material dalam satu PO',
                'Mencocokkan 3 plant untuk transfer stock',
            ],
            'correct' => 1,
            'explanation' => 'Three-Way Matching adalah proses verifikasi invoice dengan mencocokkan: PO (quantity & harga) vs GR (quantity diterima) vs Invoice (tagihan vendor).',
        ],
        [
            'id' => 10,
            'question' => 'Fungsi BAPI mana yang digunakan untuk membuat Goods Movement?',
            'options' => ['BAPI_PO_CREATE1', 'BAPI_GOODSMVT_CREATE', 'BAPI_PR_CREATE', 'BAPI_MATERIAL_SAVEDATA'],
            'correct' => 1,
            'explanation' => 'BAPI_GOODSMVT_CREATE adalah BAPI standard untuk mencatat goods movement, dengan parameter GOODSMVT_CODE untuk movement type.',
        ],
        [
            'id' => 11,
            'question' => 'Tabel MKPF dan MSEG berhubungan dengan proses apa?',
            'options' => ['Purchase Order', 'Invoice Verification', 'Goods Movement / Inventory', 'Material Master'],
            'correct' => 2,
            'explanation' => 'MKPF = Material Document Header, MSEG = Material Document Item. Keduanya mencatat setiap pergerakan barang (goods movement).',
        ],
        [
            'id' => 12,
            'question' => 'Apa fungsi dari BAPI_PR_RELEASE?',
            'options' => ['Membuat PR baru', 'Menghapus PR', 'Melakukan release (persetujuan) PR', 'Mencetak PR'],
            'correct' => 2,
            'explanation' => 'BAPI_PR_RELEASE digunakan untuk melakukan release/approval PR. Parameter RELEASECODE menentukan level approval.',
        ],
    ];

    private int $currentQuestion = 0;
    private array $userAnswers = [];
    private bool $showResult = false;
    private int $score = 0;

    public function onInitialization(): void
    {
        $this->userAnswers = (array) $this->session->get('quiz_answers', []);
        $this->currentQuestion = (int) $this->session->get('quiz_current', 0);
    }

    public function onInputProcessing(): void
    {
        $ok = $this->ok();

        if ($ok === 'start_quiz') {
            $this->session->set('quiz_answers', []);
            $this->session->set('quiz_current', 0);
            $this->currentQuestion = 0;
            $this->userAnswers = [];
            $this->showResult = false;
            $this->messages->addInfo('Quiz dimulai! Jawab 12 pertanyaan SAP MM.', 'ZQUIZ', '001');
            return;
        }

        if ($ok === 'answer') {
            $answer = (int) $this->input('answer', -1);
            $qIndex = (int) $this->input('q_index', 0);

            if ($answer >= 0 && $answer < 4 && isset(self::QUESTIONS[$qIndex])) {
                $this->userAnswers[$qIndex] = $answer;
                $this->session->set('quiz_answers', $this->userAnswers);

                if ($qIndex + 1 < count(self::QUESTIONS)) {
                    $this->currentQuestion = $qIndex + 1;
                    $this->session->set('quiz_current', $this->currentQuestion);
                } else {
                    $this->showResult = true;
                    $this->score = 0;
                    foreach (self::QUESTIONS as $i => $q) {
                        if (isset($this->userAnswers[$i]) && $this->userAnswers[$i] === $q['correct']) {
                            $this->score++;
                        }
                    }
                    $this->session->set('quiz_score', $this->score);
                    $this->session->set('quiz_show_result', true);
                    $this->messages->addSuccess("Quiz selesai! Skor Anda: {$this->score}/" . count(self::QUESTIONS), 'ZQUIZ', '002');
                }
            }
            return;
        }

        if ($ok === 'next' || $ok === 'enter') {
            $qIndex = (int) $this->input('q_index', 0);
            if ($qIndex + 1 < count(self::QUESTIONS)) {
                $this->currentQuestion = $qIndex + 1;
                $this->session->set('quiz_current', $this->currentQuestion);
            }
            return;
        }

        if ($ok === 'prev') {
            $qIndex = (int) $this->input('q_index', 0);
            if ($qIndex > 0) {
                $this->currentQuestion = $qIndex - 1;
                $this->session->set('quiz_current', $this->currentQuestion);
            }
            return;
        }

        if ($ok === 'reset_quiz') {
            $this->session->remove('quiz_answers');
            $this->session->remove('quiz_current');
            $this->session->remove('quiz_score');
            $this->session->remove('quiz_show_result');
            $this->currentQuestion = 0;
            $this->userAnswers = [];
            $this->showResult = false;
            $this->score = 0;
            $this->messages->addInfo('Quiz telah di-reset.', 'ZQUIZ', '003');
        }
    }

    public function onLayout(): array
    {
        $this->showResult = (bool) $this->session->get('quiz_show_result', false);
        $this->score = (int) $this->session->get('quiz_score', 0);

        $questions = self::QUESTIONS;
        $answeredCount = count($this->userAnswers);
        $totalQuestions = count($questions);
        $hasStarted = $answeredCount > 0 || $this->currentQuestion > 0;

        foreach ($questions as $i => &$q) {
            $q['user_answer'] = $this->userAnswers[$i] ?? -1;
            $q['is_correct'] = isset($this->userAnswers[$i]) && $this->userAnswers[$i] === $q['correct'];
        }
        unset($q);

        return [
            'questions' => $questions,
            'currentQuestion' => $this->currentQuestion,
            'showResult' => $this->showResult,
            'score' => $this->score,
            'totalQuestions' => $totalQuestions,
            'answeredCount' => $answeredCount,
            'hasStarted' => $hasStarted,
        ];
    }

    public function template(): string
    {
        return BSP_ROOT . '/pages/templates/mm-quiz.php';
    }
}
