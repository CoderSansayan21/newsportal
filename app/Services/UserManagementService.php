<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UserManagementService
{
    public function index(array $filters): mixed
    {
        return User::query()
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(fn ($query) => $query
                ->where('name', 'like', '%'.addcslashes($term, '%_\\').'%')
                ->orWhere('email', 'like', '%'.addcslashes($term, '%_\\').'%')))
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when(array_key_exists('is_active', $filters) && $filters['is_active'] !== '', fn ($query) => $query->where('is_active', $filters['is_active']))
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    public function setActive(User $target, User $actor, bool $active): User
    {
        if (! $active && $target->isAdmin()) {
            $this->guardAdminChange($target, $actor);
        }

        $target->forceFill(['is_active' => $active])->save();

        return $target->refresh();
    }

    public function setRole(User $target, User $actor, Role $role): User
    {
        if ($role !== Role::Admin && $target->isAdmin()) {
            $this->guardAdminChange($target, $actor);
        }

        $target->forceFill(['role' => $role])->save();

        return $target->refresh();
    }

    public function delete(User $target, User $actor): void
    {
        if ($target->isAdmin()) {
            $this->guardAdminChange($target, $actor);
        }

        DB::transaction(fn () => $target->delete());
    }

    private function guardAdminChange(User $target, User $actor): void
    {
        abort_if($target->is($actor), 422, 'You cannot modify your own administrator account.');

        if ($target->is_active && User::query()->where('role', Role::Admin->value)->where('is_active', true)->count() <= 1) {
            throw new HttpException(422, 'The last active administrator cannot be changed.');
        }
    }
}
