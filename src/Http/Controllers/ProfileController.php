<?php

namespace OneDigi\Affiliate\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use OneDigi\Affiliate\Services\AffiliateManager;

class ProfileController extends Controller
{
    public function __construct(private readonly AffiliateManager $affiliateManager) {}

    public function show(Request $request): View
    {
        $user = $request->user(config('affiliate.auth_guard'));
        abort_unless($user, 401);

        $affiliate = $this->affiliateManager->forUser($user);
        abort_unless($affiliate, 403, 'This account is not registered as an affiliate.');

        return view('affiliate::profile.show', [
            'user' => $user,
            'affiliate' => $affiliate,
            'referralUrl' => $this->affiliateManager->referralUrl($affiliate),
        ]);
    }

    public function updatePassword(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $request->user(config('affiliate.auth_guard'));
        abort_unless($user && $this->affiliateManager->forUser($user), 403);

        $passwordColumn = config('affiliate.user_columns.password', 'password');
        if (! Hash::check($validated['current_password'], (string) $user->getAttribute($passwordColumn))) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Current password is incorrect.'], 422);
            }

            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->setAttribute($passwordColumn, Hash::make($validated['password']));
        $user->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Password changed successfully.']);
        }

        return back()->with('status', 'Password changed successfully.');
    }
}
