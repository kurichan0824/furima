<?php

namespace App\Actions\Fortify;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * 会員登録：RegisterRequest でバリデーション後、ユーザーを作成
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $request = RegisterRequest::createFrom(request())
            ->setContainer(app())
            ->setRedirector(app('redirect'));
        $request->validateResolved();

        $validated = $request->validated();

        return User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
    }
}
