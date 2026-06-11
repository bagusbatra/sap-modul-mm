<?php
/** @var array<int, array> $questions */
/** @var int $currentQuestion */
/** @var bool $showResult */
/** @var int $score */
/** @var int $totalQuestions */
/** @var int $answeredCount */
/** @var bool $hasStarted */
?>
<div class="sap-content-block">
    <h2>📝 SAP MM Quiz — Uji Pengetahuan Anda</h2>
    <p class="sap-hint">Quiz interaktif untuk menguji pemahaman Anda tentang SAP MM: transaction codes, tabel database, BAPI, dan konsep purchasing. Terdapat <?= (int) $totalQuestions ?> pertanyaan untuk dijawab.</p>

    <?php if (!$hasStarted && !$showResult): ?>
        <div class="sap-quiz-start">
            <h3>🎯 Siap Menguji Pengetahuan SAP MM Anda?</h3>
            <p>Quiz ini mencakup:</p>
            <ul>
                <li>🔑 Transaction Code SAP MM</li>
                <li>📊 Tabel Database SAP MM</li>
                <li>💻 BAPI & Function Module</li>
                <li>🔄 Business Process & Flow Logic</li>
                <li>✅ Release Strategy & Approval</li>
            </ul>
            <p>Total <strong><?= (int) $totalQuestions ?></strong> pertanyaan pilihan ganda.</p>
            <form method="post" action="?page=mm-quiz">
                <button type="submit" name="okcode" value="start_quiz" class="sap-btn sap-btn-primary" style="font-size:16px;padding:12px 32px;">🚀 Mulai Quiz</button>
            </form>
        </div>
    <?php elseif ($showResult): ?>
        <div class="sap-quiz-result">
            <h3>📊 Hasil Quiz</h3>
            <?php
                $percentage = $totalQuestions > 0 ? round(($score / $totalQuestions) * 100) : 0;
                $grade = $percentage >= 80 ? 'Sangat Baik' : ($percentage >= 60 ? 'Baik' : ($percentage >= 40 ? 'Cukup' : 'Perlu Belajar Lagi'));
                $gradeClass = $percentage >= 80 ? 'sap-badge-approved' : ($percentage >= 60 ? 'sap-badge-pending' : 'sap-badge-rejected');
            ?>
            <div class="sap-quiz-score">
                <span class="sap-quiz-score-value"><?= (int) $score ?> / <?= (int) $totalQuestions ?></span>
                <span class="sap-quiz-score-pct">(<?= $percentage ?>%)</span>
                <span class="sap-badge <?= $gradeClass ?>" style="font-size:14px;margin-left:12px;"><?= htmlspecialchars($grade) ?></span>
            </div>
            <div class="sap-quiz-review">
                <h4>Review Jawaban</h4>
                <?php foreach ($questions as $i => $q): ?>
                    <div class="sap-quiz-review-item <?= $q['is_correct'] ? 'correct' : 'incorrect' ?>">
                        <p><strong>Pertanyaan <?= $i + 1 ?>:</strong> <?= htmlspecialchars($q['question'] ?? '') ?></p>
                        <p>Jawaban Anda: <strong><?= $q['user_answer'] >= 0 ? htmlspecialchars($q['options'][$q['user_answer']] ?? '-') : '(Tidak dijawab)' ?></strong>
                        <?php if (!$q['is_correct']): ?>
                            <br>Jawaban Benar: <strong><?= htmlspecialchars($q['options'][$q['correct']] ?? '') ?></strong>
                        <?php endif; ?>
                        </p>
                        <p class="sap-hint">💡 <?= htmlspecialchars($q['explanation'] ?? '') ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <form method="post" action="?page=mm-quiz" style="margin-top:16px;">
                <button type="submit" name="okcode" value="reset_quiz" class="sap-btn">🔄 Ulangi Quiz</button>
            </form>
        </div>
    <?php else: ?>
        <?php $q = $questions[$currentQuestion] ?? null; ?>
        <?php if ($q): ?>
            <div class="sap-quiz-progress">
                <span>Pertanyaan <?= $currentQuestion + 1 ?> dari <?= (int) $totalQuestions ?></span>
                <span>Terjawab: <?= (int) $answeredCount ?> / <?= (int) $totalQuestions ?></span>
                <div class="sap-quiz-progress-bar">
                    <div class="sap-quiz-progress-fill" style="width: <?= ($currentQuestion / $totalQuestions) * 100 ?>%"></div>
                </div>
            </div>

            <div class="sap-quiz-question">
                <h3><?= htmlspecialchars($q['question'] ?? '') ?></h3>
                <form method="post" action="?page=mm-quiz">
                    <input type="hidden" name="q_index" value="<?= (int) $currentQuestion ?>">
                    <div class="sap-quiz-options">
                        <?php foreach ($q['options'] as $optIdx => $opt): ?>
                            <label class="sap-quiz-option <?= $q['user_answer'] === $optIdx ? 'selected' : '' ?>">
                                <input type="radio" name="answer" value="<?= (int) $optIdx ?>" <?= $q['user_answer'] === $optIdx ? 'checked' : '' ?> required>
                                <span><?= htmlspecialchars($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($q['user_answer'] >= 0): ?>
                        <div class="sap-quiz-feedback <?= $q['is_correct'] ? 'sap-msg-success' : 'sap-msg-error' ?>">
                            <?php if ($q['is_correct']): ?>
                                ✅ Benar!
                            <?php else: ?>
                                ❌ Salah. Jawaban benar: <strong><?= htmlspecialchars($q['options'][$q['correct']] ?? '') ?></strong>
                            <?php endif; ?>
                            <br><span class="sap-hint">💡 <?= htmlspecialchars($q['explanation'] ?? '') ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="sap-quiz-actions" style="margin-top:12px;">
                        <?php if ($currentQuestion > 0): ?>
                            <button type="submit" name="okcode" value="prev" class="sap-btn">⬅ Sebelumnya</button>
                        <?php endif; ?>
                        <button type="submit" name="okcode" value="answer" class="sap-btn sap-btn-primary">
                            <?= $currentQuestion + 1 < $totalQuestions ? '✅ Jawab & Lanjut' : '📊 Lihat Hasil' ?>
                        </button>
                        <?php if ($currentQuestion + 1 < $totalQuestions && $q['user_answer'] >= 0): ?>
                            <button type="submit" name="okcode" value="next" class="sap-btn">➡ Selanjutnya</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
