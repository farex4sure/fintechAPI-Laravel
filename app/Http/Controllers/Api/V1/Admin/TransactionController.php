<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Admin\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['type', 'status', 'user_id', 'start_date', 'end_date', 'per_page']);
        $transactions = $this->transactionService->getAllTransactions($filters);

        return response()->json($transactions);
    }

    public function show(string $id): JsonResponse
    {
        $transaction = $this->transactionService->getTransactionById($id);

        return response()->json($transaction);
    }

    public function getUserTransactions(string $userId, Request $request): JsonResponse
    {
        $user = User::findOrFail($userId);
        $filters = $request->only(['type', 'status', 'start_date', 'end_date', 'per_page']);
        $transactions = $this->transactionService->getUserTransactions($user, $filters);

        return response()->json($transactions);
    }
}
