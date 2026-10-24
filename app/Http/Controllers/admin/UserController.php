<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\PasswordChangedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $users = User::query()->orderBy('name')->get();

        return view('admin.users', compact('user', 'users'));
    }

    public function create(): View
    {
        return view('admin.user-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_SUPERADMIN])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        $user->sendEmailVerificationNotification();

        return redirect()->route('admin.users')->with(
            'success',
            'User berhasil ditambahkan. Link verifikasi telah dikirim ke email user.',
        );
    }

    public function profile(): View
    {
        return view('admin.user-form', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $emailChanged = $user->email !== $validated['email'];
        $passwordChanged = $request->filled('password');

        $user->name = $validated['name'];

        if ($emailChanged) {
            $user->email = $validated['email'];
            $user->email_verified_at = null;
        }

        if ($passwordChanged) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        if ($passwordChanged) {
            $user->notify(new PasswordChangedNotification);
        }

        $messages = ['Profil berhasil diperbarui.'];

        if ($emailChanged) {
            $messages[] = 'Link verifikasi telah dikirim ke email baru.';
        }

        if ($passwordChanged) {
            $messages[] = 'Pemberitahuan perubahan password telah dikirim ke email Anda.';
        }

        return redirect()->route('admin.account.profile')->with('success', implode(' ', $messages));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->isAdmin(), 403, 'Hanya akun admin yang dapat dinonaktifkan.');

        $user->is_active = ! $user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users')->with(
            'success',
            "Akun admin {$user->name} berhasil {$status}.",
        );
    }
}
