<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermission('view-dashboard');
    }

    public function view(User $user, Post $post)
    {
        return $user->hasPermission('view-dashboard');
    }

    public function create(User $user)
    {
        return $user->hasPermission('create-posts');
    }

    public function update(User $user, Post $post)
    {
        return $user->hasPermission('edit-posts') &&
               ($user->id === $post->user_id || $user->hasRole('admin'));
    }

    public function delete(User $user, Post $post)
    {
        return $user->hasPermission('delete-posts') &&
               ($user->id === $post->user_id || $user->hasRole('admin'));
    }

    public function publish(User $user, Post $post)
    {
        return $user->hasPermission('publish-posts');
    }
}
