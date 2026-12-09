<?php

declare(strict_types=1);

namespace App\Services;

use App\Policies\AttachmentPolicy;

final class AttachmentService
{
    /** @var array<string, array<string, mixed>> */
    private array $rows = [];

    public function __construct(private readonly AttachmentPolicy $policy)
    {
    }

    /** @param array<string, mixed> $command */
    public function save(array $command): array
    {
        $detail = trim((string) ($command['detail'] ?? ''));
        $note = $this->policy->decide('save', $detail, (int) ($command['priority'] ?? 1));
        if (str_starts_with($note, 'block:')) {
            throw new \InvalidArgumentException($note);
        }
        $row = [
            'externalId' => trim((string) ($command['externalId'] ?? '')),
            'title' => trim((string) ($command['title'] ?? '')),
            'lane' => trim((string) ($command['lane'] ?? 'attachment')),
            'detail' => $detail,
            'openItem' => true,
            'priority' => (int) ($command['priority'] ?? 1),
            'note' => $note,
        ];
        $this->rows[$row['externalId']] = $row;
        return $row;
    }

    public function close(string $externalId, string $detail): array
    {
        $row = $this->load($externalId);
        $note = $this->policy->decide('close', $detail, (int) $row['priority']);
        if (str_starts_with($note, 'block:') || str_starts_with($note, 'hold:')) {
            throw new \InvalidArgumentException($note);
        }
        $row['openItem'] = false;
        $row['detail'] = trim($detail);
        $row['note'] = $note;
        $this->rows[$externalId] = $row;
        return $row;
    }

    /** @return list<array<string, mixed>> */
    public function search(string $query, bool $openOnly, int $limit): array
    {
        $needle = strtolower($query);
        $found = [];
        foreach ($this->rows as $row) {
            if ($openOnly && !$row['openItem']) {
                continue;
            }
            $hay = strtolower($row['title'] . ' ' . $row['detail'] . ' ' . $row['lane']);
            if ($needle !== '' && !str_contains($hay, $needle)) {
                continue;
            }
            $found[] = $row;
            if (count($found) >= $limit) {
                break;
            }
        }
        return $found;
    }

    public function seed(): void
    {
        if ($this->rows !== []) {
            return;
        }
        for ($number = 1; $number <= 24; $number++) {
            $this->save([
                'externalId' => sprintf('attachment-passage-%02d', $number),
                'title' => 'file attachment ' . $number,
                'lane' => 'attachment',
                'detail' => 'Seeded file attachment ' . $number . ' for passage.',
                'priority' => 1 + ($number % 5),
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function load(string $externalId): array
    {
        if (!isset($this->rows[$externalId])) {
            throw new \InvalidArgumentException('missing ' . $externalId);
        }
        return $this->rows[$externalId];
    }
}
