<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Traits\HandlesExceptions;
use App\Mail\ResetLostPassword;
use App\Models\Base\PasswordReset;
use App\Models\Base\Subscription;
use App\Models\Base\User;
use App\Models\Base\UserMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    use HandlesExceptions;
    public function login(Request $request){
        try
        {
            $user       = User::where('email', $request->input('email'))->orWhere('username', $request->input('username'))->first();

            # return $user;
            if(!empty($user) && Hash::check($request->input('password'), $user->password) )
            {
                $tokenName = $request->input('deviceID') ?? '';
                $user->tokens()->where('name', $tokenName)->delete();
                $token = $user->createToken($tokenName);
                $json = $this->authUser($request, $user);
                $json['token'] = $token->plainTextToken;

                $subscription =   Subscription::where('is_current','=',1)
                    ->where('exp_date','>=', Carbon::now()->format('Y-m-d H:i:s'))
                    ->first();

                if(!empty($subscription)){
                    $subscriptionOK = !empty($subscription->paid_on) || Carbon::now()->lt($subscription->date_due);
                } else {
                    $subscriptionOK = false;
                }

                if($subscriptionOK){

                    return response()->json($json);
                }
                else{
                    if($user->hasRole('root')){
                        return response()->json($json);
                    }
                    else{
                        return response()->json([
                            'message' => 'Subscription has expired, Please contact the System Admin for assistance'
                        ], 400);
                    }
                }
            }
            else
            {
                return response()->json([
                    'message' => 'Invalid login credentials'
                ], 400);
            }
        }
        catch (\Exception $e)
        {
            return $this->handleException($e);
        }
    }

    public function authUser(Request $request, $user=null){

        $internal = false;
        if(empty($user)){
            $user           = $request->user();
        } else {
            $internal = true;
        }
        $roles          = [];
        $permissions    = [];
        $menuIDs        = [];
        foreach ($user->roles as $role)
        {
            $roles[] = $role->name;
            foreach ($role->permissions as $permission){
                $permissions[] = $permission->name;
                foreach ($permission->menus as $menu){
                    $menuIDs[] = $menu->id;
                }
            }
        }
        $menus = UserMenu::query()
            ->select('name','icon','url')
            ->whereIn('id', array_unique($menuIDs))
            ->orderBy('id','asc')
            ->get();

        $json = [
            'user'          => Arr::only($user->toArray(), ['id','username','name','email']),
            'access' =>[
                'roles'         => $roles,
                'permissions'   => $permissions,
            ],
            'menus'         => $menus
        ];
        if($internal){
            return  $json;
        }
        return response()->json($json);
    }

    public function logoutUser(Request $request){
        $request->user()->currentAccessToken()->delete();
    }
    public function sendResetPassword(Request $request)
    {
        #return $request->input();
        # email/username unique
        $user = User::query()
            ->where('email', $request->input('email'))
            ->orWhere('username', $request->input('email'))
            ->first();

        if(empty($user))
        {
            $json = [
                'error'     => true,
                'message'   => "Invalid registered email/username. Kindly contact the system admin should this error persists.",
            ];
            return response()->json($json, 404);
        }

        $otp   = Str::random(6);
        $reset = [
            'user_id'           => $user->id,
            'reset_password'    => bcrypt($otp),
            'email'             => $user->email,
            'expires_at'        => Carbon::now()->addMinutes(10)->format('Y-m-d H:i:s')
        ];

        PasswordReset::create($reset);

        $content = '<p>'.$user->name.',</p>';
        $content = $content. 'A password reset request has been initiated with your email on the quarry management application. Kindly use the following one time password (OTP) to complete your request.';
        $content = $content. ' <p>Your one time password is: <strong>'.$otp.'</strong></p>';
        $content = $content. '<p>You may ignore this message if you did not initiate the password reset process.</p>';

        $data['content'] = $content;
        Mail::to($user->email)->queue(new ResetLostPassword($data));
        $json = [
            'error'     => false,
            'message'   => "One time password send to the registered email address. Enter the OTP and your new password to complete your password reset.",
        ];
        return response()->json($json);
    }

    public function resetPassword(Request $request)
    {
        $user = User::query()
            ->where('email', $request->input('email'))
            ->orWhere('username', $request->input('email'))
            ->first();
        if(empty($user))
        {
            $json = [
                'error'     => true,
                'message'   => "Invalid registered email/username. Kindly contact the system admin should this error persists.",
            ];
            return response()->json($json, 404);
        }

        $pwdReset = PasswordReset::with('user')
            ->where('email', $user->email)
            ->where('expires_at', '>', Carbon::now()->format('Y-m-d H:i:s'))
            ->orderBy('id', 'desc')
            ->first();

        if(empty($pwdReset))
        {
            $json = [
                'error'     => true,
                'message'   => "Invalid credentials! Your onetime password may have expired.",
            ];
            return response()->json($json, 404);
        }

        if(Hash::check($request->input('oneTimePassword'), $pwdReset->reset_password))
        {
            $pwdReset['user']['password'] = bcrypt($request->input('newPassword'));
            if(empty($pwdReset['user']['email_verified_at']))
            {
                $pwdReset['user']['email_verified_at'] = Carbon::now()->format('Y-m-d H:i:s');
            }
            $pwdReset['user']->save();
            #delete user tokens
            $pwdReset['user']->tokens()->delete();
            $json = [
                'error'     => false,
                'message'   => "Your password was reset successfully.",
            ];
            $pwdReset->delete();
            return response()->json($json);
        }

        $json = [
            'error'     => true,
            'message'   => "Server Error",
        ];
        return response()->json($json, 500);
    }
    public function checkVersion(){
        return [
            'version' => env('FRONT_END_VER') ?? '1.0'
        ];
    }
}
