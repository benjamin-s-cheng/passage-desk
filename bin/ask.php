<?php

declare(strict_types=1);

require __DIR__ . '/../src/Corpus.php';
require __DIR__ . '/../src/Answer.php';

use Bench\Passage\Answer;
use Bench\Passage\Corpus;

$question = trim(implode(' ', array_slice($argv, 1)));
if ($question === '') {
    fwrite(STDERR, "usage: php bin/ask.php <question>\n");
    exit(2);
}
$result = Answer::cite($question, Corpus::load(__DIR__ . '/../data'));
echo $result['answer'], PHP_EOL;
if ($result['citation'] !== null) {
    echo '- ', $result['citation'], PHP_EOL;
}
