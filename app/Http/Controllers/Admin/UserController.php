<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = ['candidate', 'recruiter', 'admin'];

    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $role = $request->string('role')->toString();
        $search = trim($request->string('q')->toString());

        $users = User::query()
            ->with('company')
            ->when(in_array($role, self::ROLES, true), fn ($query) => $query->where('role', $role))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => self::ROLES,
            'role' => $role,
            'search' => $search,
        ]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot change your own account.');
        }

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $user->update(['is_active' => $data['is_active']]);

        return back()->with('success', $user->is_active ? 'User activated.' : 'User deactivated.');
    }
}
