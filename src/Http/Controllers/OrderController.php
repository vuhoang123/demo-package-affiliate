<?php

namespace OneDigi\Affiliate\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use OneDigi\Affiliate\Services\AffiliateManager;
use OneDigi\Affiliate\Services\AffiliateOrderService;

class OrderController extends Controller
{
    public function __construct(
        private readonly AffiliateManager $affiliateManager,
        private readonly AffiliateOrderService $affiliateOrderService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:20'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ]);

        $user = $request->user(config('affiliate.auth_guard'));
        abort_unless($user, 401);

        $affiliate = $this->affiliateManager->forUser($user);
        abort_unless($affiliate, 403, 'This account is not registered as an affiliate.');

        return view('affiliate::orders.index', [
            'user' => $user,
            'affiliate' => $affiliate,
            'orders' => $this->affiliateOrderService->paginate($affiliate, $filters),
            'columns' => config('affiliate.order_columns'),
            'statuses' => config('affiliate.order_statuses', []),
            'filters' => $filters,
        ]);
    }
}
