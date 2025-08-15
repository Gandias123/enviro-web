<?php

namespace App\Http\Controllers\API;

use Auth;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Carbon;
use App\Http\Controllers\AppBaseController;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;

class AuthSsoController extends AppBaseController
{

    public function auth(Request $request)
    {
        $this->validate($request, [
            'tokenFirebase'  => 'required',
            'device_id'  => 'required',
        ]);

        $idTokenString = $request->tokenFirebase;

        $path = storage_path('enviro-a2693-firebase-adminsdk.json');

        $factory = (new Factory)->withServiceAccount($path);

        $auth = $factory->createAuth();
        try {
            $verifiedIdToken = $auth->verifyIdToken($idTokenString);
        } catch (FailedToVerifyToken $e) {
            //echo 'The token is invalid: ' . $e->getMessage();
            return $this->sendError('The token is invalid');
        }


        $uid = $verifiedIdToken->claims()->get('sub');

        $google = $auth->getUser($uid);

        //return $google;

        $user = User::where('email', $google->email)->first();
        //user jika tidak ditemukan create, jika tidak generate token login
        if ($user != "") {
            //create user 
        } else {

            if (empty($google->displayName)) {
                //handle via apple id
                $name = @$google->providerData[0]->displayName;
                $picture = @$google->providerData[0]->photoUrl;
            } else {
                $name = $google->displayName;
                $picture = $google->photoUrl;
            }

            if (empty($name)) {
                $email = $google->email;
                $name = substr($email, 0, strpos($email, '@'));
            }

            $photo = $picture;
            $filename = "";
            if ($photo != "") {
                $content = file_get_contents($photo);
                $filename = 'user_' . time() . '.jpg';
                $path = \Storage::disk('user')->put($filename, $content);
            }

            $user = User::create([
                'first_name' => @$name,
                'email' => @$google->email,
                'password' => 'sso-google',
                'status' => 1,
                'user_type_id' => UserType::where('is_default', 1)->first()->id,
                'photo' => @$filename,
                'email_verified_at' => Carbon::now()
            ]);
        }

        $access_token          = $user->createToken('rumahKumbang123');
        $token                 = $access_token->token;
        $success['token']      = $access_token->accessToken;
        $success['user_id']    = $user->id;
        $success['name']       = $user->name;
        $success['default_sc_id'] = $user->default_sc_id;
        $user_token            = \App\Models\AccessToken::find($token->id);
        $user_token->device_id = $request->device_id;
        $user_token->save();
        return $this->sendResponse($success, 'User login successfully.');
    }
}
