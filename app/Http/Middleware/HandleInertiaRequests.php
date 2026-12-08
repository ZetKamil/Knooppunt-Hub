<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => fn () => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role->value,
                    'tenant_id' => $request->user()->tenant_id,
                ] : null,
            ],
            'flash' => fn () => [
                'generated_pitch' => $request->session()->get('generated_pitch'),
                'demo_simulated' => $request->session()->get('demo_simulated'),
                'submitted' => $request->session()->get('submitted'),
                'success' => $request->session()->get('success'),
                'generated_secrets' => $request->session()->get('generated_secrets'),
            ],
        ];
    }
}
