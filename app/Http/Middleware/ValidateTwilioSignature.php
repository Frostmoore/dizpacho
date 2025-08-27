<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Twilio\Security\RequestValidator;

class ValidateTwilioSignature
{
    public function handle(Request $request, Closure $next)
    {
        $signature = $request->header('X-Twilio-Signature');
        if (!$signature) {
            return response('Missing Twilio signature', 403);
        }

        $validator = new RequestValidator(config('services.twilio.auth_token'));
        $url      = $request->fullUrl();  // URL completo (https, query, ecc.)
        $params   = $request->post();     // body form-urlencoded

        if (!$validator->validate($signature, $url, $params)) {
            return response('Invalid Twilio signature', 403);
        }
        return $next($request);
    }
}
