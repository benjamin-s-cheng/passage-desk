<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\PlaybookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PlaybookController extends Controller
{
    public function __construct(private readonly PlaybookService $service)
    {
    }

    public function save(Request $request): JsonResponse
    {
        return response()->json($this->service->save($request->all()), 201);
    }

    public function close(Request $request, string $externalId): JsonResponse
    {
        return response()->json($this->service->close($externalId, (string) $request->input('detail', '')));
    }

    public function search(Request $request): JsonResponse
    {
        return response()->json($this->service->search(
            (string) $request->query('q', ''),
            $request->query('open', 'true') !== 'false',
            (int) $request->query('limit', 20),
        ));
    }
}
