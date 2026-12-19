<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserTokenRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

/** API tokens for the scraper account (ability articles:ingest). */
class UserTokenController extends Controller
{
    public function store(UserTokenRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Scraper, 403, 'Token API hanya untuk akun scraper.');

        $token = $user->createToken($request->validated('token_name'), ['articles:ingest']);

        // Plain-text token is shown exactly once.
        return redirect()->route('admin.users.edit', $user)
            ->with('plain_token', $token->plainTextToken)
            ->with('status', 'Token dibuat. Salin sekarang — token tidak akan ditampilkan lagi.');
    }

    public function destroy(User $user, int $token): RedirectResponse
    {
        $user->tokens()->whereKey($token)->delete();

        return redirect()->route('admin.users.edit', $user)->with('status', 'Token dicabut.');
    }
}
