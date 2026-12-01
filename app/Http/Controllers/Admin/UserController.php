<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagementRequest;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request, UserManagementService $users): Response
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => $users->index($request->only(['q', 'role', 'is_active'])),
            'filters' => $request->only(['q', 'role', 'is_active']),
            'roles' => array_map(fn (Role $role) => $role->value, Role::cases()),
        ]);
    }

    public function update(UserManagementRequest $request, User $user, UserManagementService $users): RedirectResponse
    {
        $data = $request->validated();
        $users->setRole($user, $request->user(), Role::from($data['role']));
        $users->setActive($user, $request->user(), (bool) $data['is_active']);

        return back()->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user, UserManagementService $users): RedirectResponse
    {
        $users->delete($user, $request->user());

        return back()->with('success', 'User deleted.');
    }
}
