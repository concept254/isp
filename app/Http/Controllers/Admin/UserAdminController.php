<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount(['tickets', 'orders'])
            ->when($request->query('filter') === 'pending', fn ($q) => $q->where('is_active', false)->where('role', 'client'))
            ->when($request->query('filter') === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->query('filter') === 'admins', fn ($q) => $q->where('role', 'admin'))
            ->when(trim((string) $request->query('q')), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")->orWhere('company', 'like', "%$t%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:40', 'company' => 'nullable|string|max:160',
            'role' => 'required|in:client,admin', 'password' => 'required|min:8',
        ]);
        User::create($data + ['is_active' => $request->boolean('is_active'), 'email_verified_at' => now()]);
        ActivityLog::record('user.created', $data['email']);

        return redirect()->route('admin.users')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:40', 'company' => 'nullable|string|max:160',
            'role' => 'required|in:client,admin', 'password' => 'nullable|min:8',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($user->id === $request->user()->id) {
            $data['role'] = 'admin'; // never lock yourself out
        }
        $user->update($data + ['is_active' => $user->id === $request->user()->id ? true : $request->boolean('is_active')]);
        if ($request->boolean('verify') && ! $user->email_verified_at) {
            $user->update(['email_verified_at' => now()]);
        }
        ActivityLog::record('user.updated', $user->email);

        return redirect()->route('admin.users')->with('success', 'User updated.');
    }

    public function toggle(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'You cannot deactivate your own account.');
        $user->update(['is_active' => ! $user->is_active]);
        ActivityLog::record($user->is_active ? 'user.activated' : 'user.deactivated', $user->email);

        if ($user->is_active) {
            Notifier::send($user->email, 'Your ISP Technologies account is active', 'emails.user-activated', ['user' => $user]);
        }

        return back()->with('success', $user->name.($user->is_active ? ' activated.' : ' deactivated.'));
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'You cannot delete your own account.');
        $user->delete();
        ActivityLog::record('user.deleted', $user->email);

        return back()->with('success', 'User deleted.');
    }
}
