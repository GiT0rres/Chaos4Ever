<?php
namespace App\Policies;
use App\Models\Drama;
use App\Models\User;
class DramaPolicy
{
    public function update(User $user, Drama $drama): bool
    {
        return $user->id === $drama->user_id;
    }

    public function delete(User $user, Drama $drama): bool
    {
        return $user->id === $drama->user_id;
    }
}