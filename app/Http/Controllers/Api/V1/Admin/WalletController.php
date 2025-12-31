<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Admin\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['user_id', 'status', 'currency', 'per_page']);
        $wallets = $this->walletService->getAllWallets($filters);

        return response()->json($wallets);
    }

    public function show(string $id): JsonResponse
    {
        $wallet = $this->walletService->getWalletById($id);

        return response()->json($wallet);
    }

    public function getUserWallet(string $userId): JsonResponse
    {
        $user = User::findOrFail($userId);
        $wallet = $this->walletService->getUserWallet($user);

        if (!$wallet) {
            return response()->json(['error' => 'Wallet not found'], 404);
        }

        return response()->json($wallet);
    }

    public function updateBalance(string $id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'balance' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $wallet = $this->walletService->getWalletById($id);
        $this->walletService->updateWalletBalance($wallet, $request->balance);

        return response()->json([
            'message' => 'Wallet balance updated successfully',
            'wallet' => $wallet->fresh(),
        ]);
    }

    public function updateStatus(string $id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,frozen,closed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $wallet = $this->walletService->getWalletById($id);
        $this->walletService->updateWalletStatus($wallet, $request->status);

        return response()->json([
            'message' => 'Wallet status updated successfully',
            'wallet' => $wallet->fresh(),
        ]);
    }
}
