<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = User::create([
            'name'=> $data['name'],
            'email'=> $data['email'],
            'password'=> $data['password'],
       ]);
       
       $roleNames = $data['role'] === 'admin' ? ['admin', 'editor'] : ['editor'];
       $user->roles()->attach(Role::whereIn('name', $roleNames)->pluck('id'));

        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'roles' => $user->roles()->pluck('name'),

        ],201);

    }
}
