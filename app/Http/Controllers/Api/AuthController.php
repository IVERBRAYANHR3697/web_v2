<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'     => 'required|string|min:4',
                'email'    => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            return response()->json([
                'response_code' => 201,
                'status'        => 'success',
                'message'       => 'Successfully registered',
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'response_code' => 422,
                'status'        => 'error',
                'message'       => 'Validation failed',
                'errors'        => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());

            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'Registration failed',
            ], 500);
        }
    }

   public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email'    => 'required',
                'password' => 'required|string',
            ]);

            $key = sprintf(
                'login:%s|%s',
                strtolower($request->input('email', '')),
                $request->ip()
            );

            if (RateLimiter::tooManyAttempts($key, 3)) {
                $seconds = RateLimiter::availableIn($key);
                return response()->json([
                    'status'  => 429,
                    'message' => "Demasiados intentos. Intenta de nuevo en {$seconds} segundos.",
                ], 429)->header('Retry-After', $seconds);
            }

            if (!Auth::attempt($credentials)) {
                RateLimiter::hit($key, 60);
                return response()->json([
                    'status'  => 401,
                    'message' => 'No autorizado.',
                ], 401);
            }

            RateLimiter::clear($key);

            $user  = Auth::user();
            $token = $user->createToken('authToken_' . uniqid())->plainTextToken;

            return response()->json([
                'status'  => 200,
                'message' => 'Inicio de sesión exitoso.',
                'user'    => [
                    'id'               => $user->id,
                    'id_staff'         => $user->staff->id,
                    'nombre'           => $user->staff->name.' '.$user->staff->pat_surname.' '.$user->staff->mat_surname,
                    'departamento_id'  => $user->staff->departamento->id,
                    'departamento'     => $user->staff->departamento->name,
                    'grado'            => trim(implode(' ', array_filter([
                        $user->staff->grade ?? '',
                        optional($user->staff->arma)->nombre ?? '',
                        optional($user->staff->especialidad)->nombre ?? '',
                    ]))),
                    'role'             => $user->role,
                    'status'           => $user->status,
                    'change'           => $user->force_password_change,
                ],
                'token'   => $token,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 422,
                'message' => 'Validación fallida.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return response()->json([
                'status'  => 500,
                'message' => 'Inicio de sesión fallido.',
            ], 500);
        }
    }

    public function userInfo()
    {
        try {
            $users = User::latest()->paginate(10);

            return response()->json([
                'response_code'  => 200,
                'status'         => 'success',
                'message'        => 'Fetched user list successfully',
                'data_user_list' => $users,
            ]);
        } catch (\Exception $e) {
            Log::error('User List Error: ' . $e->getMessage());

            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'Failed to fetch user list',
            ], 500);
        }
    }


    public function logOut(Request $request)
    {
        try {
            $user = $request->user();

            if ($user) {
                $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
                return response()->json([
                    'response_code' => 200,
                    'status'        => 'success',
                    'message'       => 'Successfully logged out',
                ]);
            }

            return response()->json([
                'response_code' => 401,
                'status'        => 'error',
                'message'       => 'User not authenticated',
            ], 401);
        } catch (\Exception $e) {
            Log::error('Logout Error: ' . $e->getMessage());

            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'An error occurred during logout',
            ], 500);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'current_password'      => 'required|string',
                'new_password'          => 'required|string|min:8|confirmed',
            ]);

            $user = $request->user();

            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'status'  => 422,
                    'message' => 'La contraseña actual no es correcta.',
                ], 422);
            }

            $user->password = Hash::make($validated['new_password']);
            $user->force_password_change = false;
            $user->save();

            return response()->json([
                'status'  => 200,
                'message' => 'La contraseña se cambió correctamente.',
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 422,
                'message' => 'Validación fallida.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Change Password Error: ' . $e->getMessage());

            return response()->json([
                'status'  => 500,
                'message' => 'Error al intentar cambiar la contraseña.',
            ], 500);
        }
    }


}