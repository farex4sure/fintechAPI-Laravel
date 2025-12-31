<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycVerification;
use App\Services\Admin\KycService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KycController extends Controller
{
    protected KycService $kycService;

    public function __construct(KycService $kycService)
    {
        $this->kycService = $kycService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['user_id', 'status', 'document_type', 'per_page']);
        $verifications = $this->kycService->getAllVerifications($filters);

        return response()->json($verifications);
    }

    public function show(string $id): JsonResponse
    {
        $verification = $this->kycService->getVerificationById($id);

        return response()->json($verification);
    }

    public function approve(string $id): JsonResponse
    {
        $verification = KycVerification::findOrFail($id);
        $admin = Auth::user();

        $this->kycService->approveVerification($verification, $admin);

        return response()->json([
            'message' => 'KYC verification approved successfully',
            'verification' => $verification->fresh()->load(['user', 'verifier']),
        ]);
    }

    public function reject(string $id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $verification = KycVerification::findOrFail($id);
        $admin = Auth::user();

        $this->kycService->rejectVerification($verification, $admin, $request->reason);

        return response()->json([
            'message' => 'KYC verification rejected',
            'verification' => $verification->fresh()->load(['user', 'verifier']),
        ]);
    }
}
