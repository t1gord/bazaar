<?php
namespace App\Http\Middleware;

use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtUser
{
    public function handle($request, Closure $next)
    {
//        $token = $_SERVER['HTTP_JWT'] ?? "";

        /** TMP. For test in Postman.
         * TODO: remove
         */
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? "";
        $token = str_replace('Bearer ', '', $token);
        /** TODO: remove */

        try {
            $decoded = JWT::decode($token, new Key(env('JWT_KEY'), 'HS256'));
            $decoded_array = (array)$decoded;
            if ($decoded_array["type"] == UsersJwtToken::TYPE_PRIMARY) {
                $esxistToken = UsersJwtToken::where([
                    'user_id' => $decoded_array['userId'],
                    'token' => $token,
                    'type' => UsersJwtToken::TYPE_PRIMARY
                ])->where('expire_at', '>', Carbon::now()->timestamp)
                    ->first();
                if (!$esxistToken) {
                    return response()->json('Access is denied token not found 1', 403);
                }
                session([
                    'user_id' => $decoded_array['userId']
                ]);
            }
        } catch (\Exception $e) {
            return response()->json('Access is denied token not found ' . $e, 403);
        }
        return $next($request);
    }
}

