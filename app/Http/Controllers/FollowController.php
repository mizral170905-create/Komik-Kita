<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use App\Notifications\NewFollowerNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user)
    {
        $follower = $request->user();

        abort_if($follower->id === $user->id, 422, 'Kamu tidak bisa mengikuti dirimu sendiri.');

        $existing = Follow::query()
            ->where('follower_id', $follower->id)
            ->where('following_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            Inertia::flash('toast', ['type' => 'success', 'message' => "Berhenti mengikuti {$user->name}."]);
        } else {
            Follow::create([
                'follower_id' => $follower->id,
                'following_id' => $user->id,
            ]);

            $user->notify(new NewFollowerNotification($follower));

            Inertia::flash('toast', ['type' => 'success', 'message' => "Mengikuti {$user->name}."]);
        }

        return back();
    }
}
