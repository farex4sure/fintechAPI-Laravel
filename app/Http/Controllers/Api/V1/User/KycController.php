<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Services\User\KycService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class KycController extends Controller
{
    protected KycService $kycService;

    public function __construct(KycService $kycService)
    {
        $this->kycService = $kycService;
    }

    public function status(): JsonResponse
    {
        $user = Auth::user();
        $status = $this->kycService->getVerificationStatus($user);

        return response()->json($status);
    }

    public function documents(): JsonResponse
    {
        $user = Auth::user();
        $documents = $user->kycVerifications()->latest()->get();

        return response()->json([
            'documents' => $documents,
        ]);
    }
}
