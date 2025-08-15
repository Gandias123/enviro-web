<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Mail\ForgotPassword;
use App\Models\BookingMember;
use App\Models\ResetPassword;
use App\Models\User;
use App\Models\OtpVerify;
use App\Models\UserType;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use Mail;
use Carbon\Carbon;

class AuthController extends AppBaseController
{
    use VerifiesEmails;

    public function register(Request $request)
    {

        $this->validate(
            $request,
            [
                'first_name' => 'required|max:255',
                'last_name'  => 'required|max:255',
                'email'      => 'required|email|unique:users|max:255',
                'password'   => 'required',
                'c_password' => 'required|same:password',
            ],
            [],
            [
                'first_name' => 'Nama Lengkap',
                'last_name' => 'Nama Terakhir',
                'email' => 'Email',
                'password' => 'Password',
                'c_password' => 'Konfirmasi Password'
            ]
        );

        $input             = $request->all();
        // $input['password'] = bcrypt($input['password']);

        // $input['default_sc_id'] = 0;
        // $input['status'] = 0;

        // check is already user and update
        $user = User::firstOrNew([
            'phone' => $input['phone'],
            'email' => $input['email']
        ]);
        $user->user_type_id = UserType::where('is_default', 1)->first()->id;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->password = bcrypt($input['password']);
        $user->gender = $request->gender;
        $user->province_id = $request->province_id;
        $user->city_id = $request->city_id;
        $user->status = 0;
        $user->save();


        $user->sendApiEmailVerificationNotification($user);

        $msg = 'Registrasi berhasil. Mohon cek akun email, untuk aktivasi akun Anda.';
        // $msg = 'Registrasi berhasil.';

        return $this->sendResponse([], $msg);
    }



    public function otp(Request $request)
    {
        $this->validate($request, [
            'otp'       => 'required|numeric|exists:otp_verification,otp_number',
            'email'     => 'required|email|exists:users',
            'device_id' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        $otp  = OtpVerify::where('user_id', $user->id)
            ->where('otp_number', $request->otp)
            ->firstOrFail();

        if (Carbon::now()->diffInMinutes($otp->expired_at) > 60) {
            return $this->sendError('OTP sudah kedaluwarsa, silahkan kirim otp ulang ');
        }

        $user->email_verified_at = Carbon::now();
        $user->save();

        $access_token          = $user->createToken('rumahKumbang123');
        $token                 = $access_token->token;
        $success['token']      = $access_token->accessToken;
        $success['user_id']    = $user->id;
        $success['name']       = $user->name;
        $user_token            = \App\Models\AccessToken::find($token->id);
        $user_token->device_id = $request->device_id;
        $user_token->save();

        $otp->delete();

        return $this->sendResponse($success, 'Registrasi berhasil, akun Anda telah aktif');
    }

    public function otpRequest(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:users',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $user->sendApiEmailVerificationNotification($user);

        return $this->sendSuccess('kode OTP berhasil dikirim');
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'email'     => 'required|email|exists:users',
            'password'  => 'required',
            'device_id' => 'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            if ($user->email_verified_at !== null) {
            } else {
                return $this->sendError('Akun Anda belum aktif, silahkan cek email terlebih dahulu untuk verifikasi email.');
            }
            $access_token          = $user->createToken('enviro-123');
            $token                 = $access_token->token;
            $success['token']      = $access_token->accessToken;
            $success['user_id']    = $user->id;
            $success['name']       = $user->name;
            $success['default_sc_id'] = $user->default_sc_id;
            $user_token            = \App\Models\AccessToken::find($token->id);
            $user_token->device_id = $request->device_id;
            $user_token->save();

            return $this->sendResponse($success, 'User login successfully.');
        } else {
            return $this->sendError('Login gagal, Identitas tersebut tidak cocok dengan data kami.');
        }
    }

    public function logout(Request $request)
    {

        $request->user()->token()->revoke();
        $request->user()->token()->delete();
        $data['message'] = 'Logout Succesfully';
        return $this->sendResponse($data, 'successfully');
    }

    public function forgot(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:users',
        ]);

        $user = User::where('email', $request->email)
            ->firstOrFail();

        $token = rand(1111, 9999);

        $reset = ResetPassword::firstOrNew([
            'email' => $request->email,
            'token' => $token
        ]);
        $reset->email      = $request->email;
        $reset->token      = $token;
        $reset->created_at = Carbon::now();
        $reset->save();

        Mail::to($user->email)->send(new ForgotPassword($token));

        $success['message'] = 'Kami telah mengirim nomor token pengaturan ulang kata sandi anda.';

        return $this->sendResponse($success, 'Kami telah mengirim nomor OTP pengaturan ulang kata sandi anda.');
    }
    public function forgotVerify(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:users',
            'token' => [
                'required',
                'numeric',
                Rule::exists('password_resets')->where(function ($query)
                use ($request) {
                    return $query->where('token', $request->token)
                        ->where('email', $request->email);
                }),
            ],
        ]);

        return $this->sendSuccess('OTP valid');
    }

    public function changePassword(Request $request)
    {
        $this->validate($request, [
            'email'      => 'required|email',
            'token'      => [
                'required',
                'numeric',
                Rule::exists('password_resets')->where(function ($query)
                use ($request) {
                    return $query->where('token', $request->token)
                        ->where('email', $request->email);
                }),
            ],
            'password'   => 'required|min:6',
            'c_password' => 'required|min:6|same:password',
        ]);

        $user           = User::where('email', $request->email)->firstOrFail();
        $user->password = (bcrypt($request->password));
        $user->save();

        ResetPassword::where('email', $user->email)->delete();

        return $this->sendSuccess('Password berhasil di perbarui');
    }
}
