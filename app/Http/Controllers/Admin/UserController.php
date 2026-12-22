<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(UserRole::values())],
        ]);

        abort_if(
            $request->user()->id === $user->id && $data['role'] !== UserRole::Admin->value,
            422,
            'Kamu tidak bisa menurunkan role akun sendiri.',
        );

        $user->update(['role' => $data['role']]);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Role {$user->name} diperbarui."]);

        return back();
    }

    public function toggleStatus(Request $request, User $user)
    {
        abort_if($request->user()->id === $user->id, 422, 'Kamu tidak bisa menonaktifkan akun sendiri.');

        $user->update(['is_active' => ! $user->is_active]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $user->is_active ? "{$user->name} diaktifkan." : "{$user->name} dinonaktifkan.",
        ]);

        return back();
    }

    public function toggleComicPublish(Request $request, Comic $comic)
    {
        $comic->update([
            'is_published' => ! $comic->is_published,
            'published_at' => $comic->is_published ? null : now(),
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $comic->is_published ? 'Komik diterbitkan.' : 'Komik disembunyikan.',
        ]);

        return back();
    }
}
