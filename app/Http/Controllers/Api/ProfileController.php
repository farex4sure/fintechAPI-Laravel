<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Services\KycService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    protected KycService $kycService;

    public function __construct(KycService $kycService)
    {
        $this->kycService = $kycService;
    }

    public function show(): JsonResponse
    {
        $user = Auth::user();
        $user->load(['profile', 'wallet']);

        return response()->json([
            'profile' => $user->profile,
            'user' => $user,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'preferences' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $profile = $user->profile;

        if (!$profile) {
            $profile = Profile::create([
                'user_id' => $user->id,
                'kyc_status' => 'pending',
                'kyc_level' => 1,
            ]);
        }

        $profile->update($request->only([
            'phone',
            'date_of_birth',
            'address',
            'city',
            'state',
            'country',
            'postal_code',
            'preferences',
        ]));

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile,
        ]);
    }

    public function uploadDocument(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:id_card,passport,driver_license',
            'document_number' => 'required|string|max:100',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $file = $request->file('document');
        $path = $file->store('kyc-documents', 'public');

        $verification = $this->kycService->submitVerification(
            $user,
            $request->document_type,
            $request->document_number,
            $path
        );

        return response()->json([
            'message' => 'Document uploaded successfully',
            'verification' => $verification,
        ], 201);
    }
}
