<?php

declare(strict_types=1);

namespace Bench\Passage;

final class Corpus
{
    /** @return list<array{id:string,text:string}> */
    public static function load(string $dir): array
    {
        $passages = [];
        foreach (scandir($dir) ?: [] as $name) {
            if (!str_ends_with($name, '.txt')) {
                continue;
            }
            $raw = file_get_contents($dir . DIRECTORY_SEPARATOR . $name);
            $blocks = preg_split("/\n\s*\n/", trim((string) $raw)) ?: [];
            $index = 1;
            foreach ($blocks as $block) {
                $text = trim($block);
                if ($text === '') {
                    continue;
                }
                $passages[] = ['id' => $name . '#' . $index, 'text' => $text];
                $index++;
            }
        }
        return $passages;
    }
}
