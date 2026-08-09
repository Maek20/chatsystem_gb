<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;

class OAuthController extends Controller
{
    function OAuthRedirect(Request $request, $driver)
    {

        $callback_url = $request->query('callback_url', '');
        //get call back url from vue

        $redirectUrl = Socialite::driver($driver)
            //not use session
            ->stateless()
            //input url in state as encode
            ->with(['state' => base64_encode($callback_url)])
            //make Google OAuth Redirect Response url for login
            ->redirect()
            // pull url as string
            ->getTargetUrl();
        //return to frontend
        return response(['redirect_url' => $redirectUrl], 200);
    }

    function OAuthCallback(Request $request, $driver)
    {
        //return callback_url
        $callback_url = base64_decode($request->query('state', ''));
        try {
            //get user from google
            $oauthUser = Socialite::driver($driver)->stateless()->user();
        } catch (\Exception $e) {
            //google error or user cancel login
            return redirect($callback_url . '?error= ' . $driver . '_failed');
        }

        $name = $oauthUser->getName();

        if (empty($name)) {
            $name = $oauthUser->getNickname();
        }

        if (empty($name)) {
            $email = $oauthUser->getEmail();

            $name = $email
                ? explode('@', $email)[0]
                : 'GitHub User';
        }

        $user = User::firstOrCreate(
            [
                'email' => $oauthUser->getEmail(),
            ],
            [
                'name' => $name,
            ]
        );

        $user->save();
        //check email verify
        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        $token = $user->createToken('auth_token', ['exchange-new-token'], now()->addMinute())->plainTextToken;
        //return vue
        return redirect($callback_url . '?token=' . urlencode($token));
    }

    function OAuthExchangeToken(Request $request)
    {
        // Get the authenticated user from the temporary Bearer token
        $user = $request->user();
        // Check whether the current token has the 'exchange-new-token' ability
        if (!$user->currentAccessToken()->can('exchange-new-token')) {
            return response(['message' => 'Invalid token.'], 403);
        }

        $user->currentAccessToken()->delete();
        // Create a new permanent Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response([
            'message' => 'User signed in.',
            'user' => new UserResource($user),
            'token' => $token
        ], 200);
    }
}
