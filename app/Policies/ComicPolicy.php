<?php

namespace App\Policies;

use App\Models\Comic;
use App\Models\User;

class ComicPolicy
{
    public function view(User $user, Comic $comic): bool
    {
        return $user->isAdmin() || $comic->user_id === $user->id;
    }

    public function update(User $user, Comic $comic): bool
    {
        return $user->isAdmin() || $comic->user_id === $user->id;
    }

    public function delete(User $user, Comic $comic): bool
    {
        return $user->isAdmin() || $comic->user_id === $user->id;
    }
}
