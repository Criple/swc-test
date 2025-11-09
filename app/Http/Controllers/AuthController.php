<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\ResponseResource;
use App\Services\DTO\ResponseDTO;
use App\Services\Enums\Response\ResponseCodesEnum;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    /**
     * Get a JWT via given credentials.
     *
     * @param LoginRequest $loginRequest
     * @return ResponseResource
     */
    public function login(LoginRequest $loginRequest): ResponseResource
    {
        $credentials = $loginRequest->validated();

        if (!$token = Auth::attempt($credentials)) {
            return new ResponseResource(
                new ResponseDTO(
                    false,
                    ResponseCodesEnum::UNAUTHORIZED->value,
                    ['error' => 'Unauthorized']
                )
            );
        }

        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                $this->responseWithToken($token)
            )
        );
    }

    /**
     * Get the authenticated User.
     *
     * @return ResponseResource
     */
    public function me(): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                Auth::user()?->toArray()
            )
        );
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return ResponseResource
     */
    public function logout(): ResponseResource
    {
        Auth::logout();

        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                ['message' => 'Successfully logged out']
            )
        );
    }

    /**
     * Refresh a token.
     *
     * @return ResponseResource
     */
    public function refresh(): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseCodesEnum::SUCCESS->value,
                $this->responseWithToken(Auth::refresh())
            )
        );
    }

    /**
     * Get the token array structure.
     *
     * @param string $token
     *
     * @return array
     */
    protected function responseWithToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::factory()->getTTL() * 60
        ];
    }

}
