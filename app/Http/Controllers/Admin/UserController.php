<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Admin\StoreUsersRequest;
use App\Http\Requests\Admin\UpdateUsersRequest;

class UserController extends Controller
{

    public function index()
    {
        $users = User::with('roles')->get();
        // $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $users = User::all();
        $roles = auth()->user()->role;
        return view('admin.users.create', compact('users','roles'));
    }

    public function store(StoreUsersRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->syncRoles($validated['role']);

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' as role ' . $request->role . ' created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $user = User::find($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUsersRequest $request, User $user)
    {
        $validated = $request->validated();

        // Update basic fields
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update password only if provided
        if (!empty($validated['password'])) {
            $user->update([
                'password' => bcrypt($validated['password']),
            ]);
        }

        // Sync role
        $user->syncRoles($validated['role']);

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' as role ' . $request->role . ' updated successfully.');
    }


    public function destroy(User $user)
    {
        $user->syncRoles([]);

        // Delete the user
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
