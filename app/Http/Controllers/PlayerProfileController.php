<?php

namespace App\Http\Controllers;

use App\Services\PlayerProfileService;
use Illuminate\Http\JsonResponse;

class PlayerProfileController extends Controller
{
    public function show(
        string $player,
        PlayerProfileService $profileService
    ): JsonResponse {

        $playerId = filter_var(
            $player,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        abort_if($playerId === false, 404);

        return response()
            ->json($profileService->get($playerId))
            ->header('Cache-Control', 'no-store');
    }
}
