<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        $perPage = in_array($request->input('per_page'), [10, 15, 25, 50, 100]) ? $request->input('per_page') : 10;

        $users = User::with('unit')
            ->orderByRaw("CASE WHEN level = 'Admin' THEN 1 WHEN level IN ('Ketua', 'Sarana dan Prasarana') THEN 2 ELSE 3 END")
            ->orderBy('id', 'asc');

        if (in_array($request->user()->level, config('permissions.abilities.users.manageOperational', []), true)) {
            $users->where('level', '!=', 'Admin');
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $users->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('username', 'ILIKE', "%{$search}%")
                    ->orWhere('email', 'ILIKE', "%{$search}%");
            });
        }

        if ($request->filled('unit_id')) {
            $users->where('unit_id', $request->unit_id);
        }

        if ($request->filled('level')) {
            $users->where('level', $request->level);
        }

        if ($request->filled('status')) {
            $users->where('status', $request->status);
        }

        $users = $users->paginate($perPage)->appends($request->query());

        $units = Unit::orderBy('category')->orderBy('name')->get();
        $levels = User::query()
            ->select('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        return view('users.index', compact('users', 'units', 'levels'));
    }

    public function create()
    {
        $this->authorize('create', User::class);
        $levels = $this->assignableLevels(auth()->user());

        $units = Unit::orderBy('category')->orderBy('name')->get();

        return view('users.create', compact('levels', 'units'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'level' => ['required', Rule::in(config('permissions.levels', []))],
            'unit_id' => $request->input('level') === 'Mahasiswa' ? 'required|exists:units,id' : 'nullable|exists:units,id',
            'phone' => 'required|string|max:25',
            'identity_number' => in_array($request->input('level'), ['Aslab', ''], true) ? 'nullable|string|max:50' : 'required|string|max:50',
            'rombel' => $request->input('level') === 'Mahasiswa' ? 'required|string|max:50' : 'nullable|string|max:50',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        Gate::authorize('assignRole', [User::class, $validated['level']]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 'Aktif';

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        if (($validated['level'] ?? '') !== 'Mahasiswa') {
            $validated['rombel'] = null;
        }
        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        $levels = $this->assignableLevels(auth()->user());

        $units = Unit::orderBy('category')->orderBy('name')->get();

        return view('users.edit', compact('user', 'levels', 'units'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $isSelf = $request->user()->is($user);
        $originalEmail = $user->email;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'level' => ['required', Rule::in($isSelf ? [$user->level] : config('permissions.levels', []))],
            'unit_id' => $isSelf
                ? ['nullable', Rule::in([$user->unit_id])]
                : ($request->input('level') === 'Mahasiswa' ? 'required|exists:units,id' : 'nullable|exists:units,id'),
            'phone' => 'required|string|max:25',
            'identity_number' => in_array($request->input('level'), ['Aslab', ''], true) ? 'nullable|string|max:50' : 'required|string|max:50',
            'rombel' => $request->input('level') === 'Mahasiswa' ? 'required|string|max:50' : 'nullable|string|max:50',
            'status' => 'required|in:Aktif,Nonaktif',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        Gate::authorize('assignRole', [User::class, $validated['level']]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }

        if (($validated['level'] ?? '') !== 'Mahasiswa') {
            $validated['rombel'] = null;
        }
        $user->fill($validated);
        if ($validated['email'] !== $originalEmail) {
            $user->email_verified_at = null;
        }
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        if ($user->id === 1) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat menghapus user admin utama!');
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus!');
    }

    private function assignableLevels(User $actor): array
    {
        if (in_array($actor->level, config('permissions.abilities.users.manageAll', []), true)) {
            return config('permissions.levels', []);
        }

        return config('permissions.abilities.users.assignableOperational', []);
    }
}
