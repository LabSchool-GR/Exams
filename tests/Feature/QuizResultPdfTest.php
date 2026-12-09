<?php

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

test('result PDF reports the exam outcome separately from correct and incorrect answers', function (
    string $locale,
    float $score,
    string $resultLabel,
    string $outcome,
    string $correct,
    string $incorrect,
) {
    app()->setLocale($locale);

    $quiz = new Quiz([
        'title' => 'Exam results test',
        'pass_percentage' => 50,
    ]);
    $quiz->setRelation('creator', new User(['name' => 'Teacher']));
    $quiz->setRelation('questions', collect());

    $html = view('quiz_attempts.result_pdf', [
        'quiz' => $quiz,
        'attempt' => new QuizAttempt(['score' => $score]),
        'scorePercentage' => $score,
        'groupedAnswersByQuestion' => collect(),
        'questionResults' => [],
        'correctAnswersMap' => [],
    ])->render();

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    expect($xpath->evaluate('normalize-space(//td[@class="meta-label"][.="'.$resultLabel.'"]/following-sibling::td[1])'))
        ->toBe($outcome);

    expect($html)->toContain('<div class="metric-label">'.$correct.'</div>')
        ->toContain('<div class="metric-label">'.$incorrect.'</div>');
})->with([
    'Greek, below the threshold' => ['el', 25.0, 'Αποτέλεσμα εξέτασης', 'Αποτυχία', 'Σωστό', 'Λάθος'],
    'Greek, exactly at the threshold' => ['el', 50.0, 'Αποτέλεσμα εξέτασης', 'Επιτυχία', 'Σωστό', 'Λάθος'],
    'English, below the threshold' => ['en', 25.0, 'Exam result', 'Not passed', 'Correct', 'Incorrect'],
    'English, exactly at the threshold' => ['en', 50.0, 'Exam result', 'Passed', 'Correct', 'Incorrect'],
]);
