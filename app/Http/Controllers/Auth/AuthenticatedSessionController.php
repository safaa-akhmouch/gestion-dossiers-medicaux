<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $redirectTo = $this->safeRedirectPath($request->input('redirect_to'), $request);

        // Connexion depuis la prise de RDV publique → retour calendrier
        if ($redirectTo !== null && $this->isPublicBookingRedirect($redirectTo)) {
            return redirect($redirectTo)->with(
                'status',
                'Connexion réussie. Choisissez maintenant votre créneau.'
            );
        }

        // Espace Pro : tableau de bord adapté au rôle (admin / médecin / patient)
        $welcomeMessage = match ($user->role) {
            User::ROLE_ADMIN => 'Bienvenue dans l\'espace Administration.',
            User::ROLE_MEDECIN => 'Bienvenue dans l\'espace Médecin.',
            User::ROLE_PATIENT => 'Bienvenue dans votre espace Patient.',
            default => 'Connexion réussie.',
        };

        return redirect()
            ->route('dashboard')
            ->with('status', $welcomeMessage);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function isPublicBookingRedirect(string $path): bool
    {
        return str_starts_with($path, '/prendre-rdv');
    }

    private function safeRedirectPath(mixed $redirectTo, Request $request): ?string
    {
        if (! is_string($redirectTo) || $redirectTo === '') {
            return null;
        }

        if (str_starts_with($redirectTo, '/') && ! str_starts_with($redirectTo, '//')) {
            return $redirectTo;
        }

        $parsed = parse_url($redirectTo);

        if (! isset($parsed['path'])) {
            return null;
        }

        $host = $parsed['host'] ?? null;

        if ($host !== null && $host !== $request->getHost()) {
            return null;
        }

        $path = $parsed['path'];

        if (! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        if (! empty($parsed['query'])) {
            $path .= '?'.$parsed['query'];
        }

        return $path;
    }
}
