<?php

declare(strict_types=1);

require __DIR__ . '/../src/Corpus.php';
require __DIR__ . '/../src/Answer.php';

use Bench\Passage\Answer;
use Bench\Passage\Corpus;

$passages = Corpus::load(__DIR__ . '/../data');
$good = Answer::cite('what cone does the kiln top out at', $passages);
$bad = Answer::cite('who won the league', $passages);
if (!str_contains($good['answer'], 'cone 6') || $good['refused']) {
    fwrite(STDERR, "expected the kiln passage\n");
    exit(1);
}
if (!$bad['refused']) {
    fwrite(STDERR, "expected a refusal\n");
    exit(1);
}
echo "ok\n";
