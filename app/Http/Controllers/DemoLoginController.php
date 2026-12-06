<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * One-click sign-in as a seeded user on the public demo. Off unless CRM_DEMO is true.
 */
class DemoLoginController extends Controller
{
    public function __invoke(Request $request, string $role): RedirectResponse
    {
        abort_unless(config('crm.demo') === true, 404);

        $email = match (UserRole::tryFrom($role)) {
            UserRole::Head => DatabaseSeeder::HEAD_EMAIL,
            UserRole::Manager => DatabaseSeeder::MANAGER_EMAIL,
            null => abort(404),
        };

        $user = User::query()->where('email', $email)->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->to(Filament::getDefaultPanel()->getUrl() ?? '/');
    }
}
