<?php

declare(strict_types=1);

namespace Bench\Passage;

final class Answer
{
    /** @param list<string> $tokens */
    public static function tokens(string $text): array
    {
        preg_match_all("/[a-z0-9']+/", strtolower($text), $found);
        $stop = ['the', 'a', 'an', 'what', 'does', 'at', 'who', 'won'];
        return array_values(array_filter($found[0], static fn (string $word): bool => !in_array($word, $stop, true)));
    }

    /**
     * @param list<array{id:string,text:string}> $passages
     * @return array{answer:string,citation:?string,refused:bool}
     */
    public static function cite(string $question, array $passages, float $threshold = 0.34): array
    {
        $wanted = self::tokens($question);
        $best = null;
        $bestScore = 0.0;
        foreach ($passages as $passage) {
            $have = array_flip(self::tokens($passage['text']));
            $overlap = 0;
            foreach ($wanted as $word) {
                if (isset($have[$word])) {
                    $overlap++;
                }
            }
            $score = count($wanted) === 0 ? 0.0 : $overlap / count($wanted);
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $passage;
            }
        }
        if ($best === null || $bestScore < $threshold) {
            return ['answer' => "I won't answer that from this folder.", 'citation' => null, 'refused' => true];
        }
        return ['answer' => $best['text'], 'citation' => $best['id'], 'refused' => false];
    }
}
