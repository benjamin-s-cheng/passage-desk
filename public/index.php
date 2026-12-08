<?php

declare(strict_types=1);

require __DIR__ . '/../src/Corpus.php';
require __DIR__ . '/../src/Answer.php';

use Bench\Passage\Answer;
use Bench\Passage\Corpus;

header('Content-Type: application/json');
$raw = file_get_contents('php://input') ?: '{}';
$body = json_decode($raw, true);
$question = is_array($body) ? (string) ($body['question'] ?? '') : '';
echo json_encode(Answer::cite($question, Corpus::load(__DIR__ . '/../data')));
