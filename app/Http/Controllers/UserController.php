<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('cms.users.index', compact('users'));
    }

    public function create()
    {
        return view('cms.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator($request->all(), [
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }

        User::create([
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->get('password')),
            'status' => $request->get('status'),
        ]);

        return response()->json([
            'icon' => 'success',
            'title' => 'User created successfully',
        ], 200);
    }

    public function show(User $user)
    {
        return view('cms.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('cms.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator($request->all(), [
            'name' => 'required|string|min:3|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $data = [
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'status' => $request->get('status'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->get('password'));
        }

        $user->update($data);

        return response()->json([
            'icon' => 'success',
            'title' => 'User updated successfully',
            'redirect' => route('users.index'),
        ], 200);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'icon' => 'error',
                'title' => 'You cannot delete your own account',
            ], 400);
        }

        $user->delete();

        return response()->json(['status' => true]);
    }
}
