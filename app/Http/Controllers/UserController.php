<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserAdminUpdateRequest;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function register(UserRegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (User::where('username', $data['username'])->count() == 1) {
            throw new HttpResponseException(response([
                "errors" => [
                    "username" => [
                        "username already registered"
                    ]
                ]
            ], 400));
        }

        $user = new User($data);
        $user->password = Hash::make($data['password']);
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    public function login(UserLoginRequest $request): UserResource
    {
        $data = $request->validated();

        $user = User::where('username', $data['username'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "username or password wrong"
                    ]
                ]
            ], 401));
        }

        $user->token = Str::uuid()->toString();
        $user->save();

        return new UserResource($user);
    }

    public function get(Request $request): UserResource
    {
        $user = Auth::user();
        return new UserResource($user);
    }

    public function update(UserUpdateRequest $request): UserResource
    {
        $data = $request->validated();
        $user = Auth::user();

        if (isset($data['name'])) {
            $user->name = $data['name'];
        }

        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        return new UserResource($user);
    }

    public function logout(Request $request): JsonResponse {
        $user = Auth::user();
        $user->token = null;
        $user->save();

        return response()->json([
            "data" => true
        ])->setStatusCode(200);
    }

    public function search(Request $request): UserCollection
    {
        $page = $request->input('page', 1);
        $size = $request->input('size', 10);

        $users = User::query();

        $users->where(function (Builder $builder) use ($request) {
            $username = $request->input('username');
            if ($username) {
                $builder->where('username', 'like', '%' . $username . '%');
            }

            $name = $request->input('name');
            if ($name) {
                $builder->where('name', 'like', '%' . $name . '%');
            }
        });

        $users = $users->paginate(perPage: $size, page: $page);

        return new UserCollection($users);
    }

    public function getById(int $id): UserResource
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            throw new HttpResponseException(response()->json([
                'errors' => [
                    'message' => [
                        'not found',
                    ],
                ],
            ])->setStatusCode(404));
        }

        return new UserResource($user);
    }

    public function updateById(int $id, UserAdminUpdateRequest $request): UserResource
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            throw new HttpResponseException(response()->json([
                'errors' => [
                    'message' => [
                        'not found',
                    ],
                ],
            ])->setStatusCode(404));
        }

        $data = $request->validated();

        if (isset($data['username']) && $data['username'] !== $user->username) {
            if (User::where('username', $data['username'])->exists()) {
                throw new HttpResponseException(response([
                    'errors' => [
                        'username' => [
                            'username already registered',
                        ],
                    ],
                ], 400));
            }
            $user->username = $data['username'];
        }

        if (isset($data['name'])) {
            $user->name = $data['name'];
        }

        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return new UserResource($user);
    }

    public function delete(int $id): JsonResponse
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            throw new HttpResponseException(response()->json([
                'errors' => [
                    'message' => [
                        'not found',
                    ],
                ],
            ])->setStatusCode(404));
        }

        $user->delete();

        return response()->json([
            'data' => true,
        ])->setStatusCode(200);
    }
}
