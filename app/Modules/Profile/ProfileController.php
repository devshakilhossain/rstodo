<?php

namespace RS\App\Modules\Profile;

use WP_REST_Request;
use RS\App\Modules\Helpers\Sanitizer;
use WP_Error;

class ProfileController
{
    public static function show(WP_REST_Request $request)
    {
        if (!is_user_logged_in()) {
            return new WP_Error('unauthorized', 'Login required', ['status' => 401]);
        }

        return [
            'success' => true,
            'user' =>  Sanitizer::array($request->get_params())
        ];
    }
}
