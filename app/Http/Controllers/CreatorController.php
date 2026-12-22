<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CreatorController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();

        $creators = User::query()
            ->whereIn('role', [UserRole::Creator->value, UserRole::Admin->value])
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            }))
            ->withCount([
                'comics as published_comics_count' => fn ($query) => $query->published(),
                'followers',
            ])
            ->orderByDesc('followers_count')
            ->orderByDesc('published_comics_count')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('creators/Index', [
            'creators' => $creators,
            'search' => $search,
        ]);
    }
}
