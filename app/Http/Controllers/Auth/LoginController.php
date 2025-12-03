<?php

namespace App\Http\Controllers\Auth;

use Auth;
use App\Models\User;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\MessageBag;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use PragmaRX\Google2FA\Support\Constants;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

// defined('GLOBAL_SMS_SERVER') || define('GLOBAL_SMS_SERVER', '10.109.5.218');

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'username';
    }

    public function validateLogin(Request $request){
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        $user_exist = Auth::once($credentials);

        
        // check if user exist
        if ($user_exist) {
          Auth::attempt($credentials, $request->has('remember'));
          return redirect('/');
          // get user info
          $user = auth()->user();

          // get authentication method for user
          $twofa_type = $user->twofa_type;

          // get client settings
          $settings = $this->getTwoFASettings($twofa_type);

          $twofa_type = $settings['twofa_type'];
          $twofa_internal_disabled = $settings['twofa_internal_disabled'];

          // check user's ip if twofa_internal_disabled is true
          if($twofa_internal_disabled){
            $agentIp = $request->ip();
            $vlan_check = preg_match('/(^::1$)|(^127\.+)|(^10\.+)|(^192\.168\.+)|(^172\.(1[6-9]|2[0-9]|3[0-1])\.+)/', $agentIp, $match);
            if($vlan_check){
              $twofa_type = '';
            }
          }

          // put user_id and twofa_type in session
          Session::put('current_user_id', $user->id);
          Session::put('twofa_type', $twofa_type);

          // set remember in session to login user accordingly
          if($request->has('remember')){
              Session::put('remember', true);
          }else{
              Session::put('remember', false);
          }

          // make verification code according to method
          if($twofa_type == 'google2fa'){
              return $this->google2FA($user);
          }else if($twofa_type == 'email'){
              return $this->makeTwoFactorEmail($user);
          }else if($twofa_type == 'sms'){
            return $this->makeTwoFactorSMS($user);
          }else{
            Auth::attempt($credentials, $request->has('remember'));
            return redirect('/');
          }
        }

        // return with error if credentials are wrong
        $errors = new MessageBag(['username' => ['These credentials do not match our records.']]);
        return redirect()->back()->withErrors($errors);
    }

    public function showCodeForm(){
        $user_id = Session::get('current_user_id');
        $twofa_type = Session::get('twofa_type');

        // redirect to login page if user id not set in session
        if(!$user_id){
            return redirect('/');
        }

        // set qrCode if its first time
        if(!Session::get('secret_exist')){
          $qrCode = Session::get('qrCode');
          $secret_exist = false;
        }else{
            $secret_exist = true;
            $qrCode = '';
        }

        // show resend button if twofa_type is not google2fa
        $show_resend_button = true;
        
        // set message for authenticate instruction
        if($twofa_type == 'google2fa'){
            $msg = 'Use Google Authenticator for verification';
            $show_resend_button = false;
        }else if($twofa_type == 'email'){
            $msg = 'Check your email for verification code';
        }else if($twofa_type == 'sms'){
            $msg = 'Check your mobile for verification code';
        }
        
        $resend_msg = "";
        // set resend_msg if resend flag is true
        if(session()->has('resend')){
            if($twofa_type == 'email'){
                $resend_msg = 'Code is sent again on your email';
            }else{
                $resend_msg = 'Code is sent again on your mobile';
            }
        }

        $show_auth_code = true;
        
        return view('auth/login', compact('twofa_type', 'show_auth_code', 'qrCode', 'secret_exist', 'user_id', 'msg', 'show_resend_button', 'resend_msg'));
    }

    public function verifyCode(Request $request){
        $request->validate([
            'user_id' => 'required',
            'code' => 'required',
        ]);

        $user_id = $request->get('user_id');
        $code = $request->get('code');

        $user = User::find($user_id);

        $twofa_type = Session::get('twofa_type');

        // verify code according to authentication method
        if($twofa_type == 'google2fa'){
            return $this->verifyGoogleCode($user, $code);
        }else{
            return $this->verifyCustomCode($user, $code);
        }
    }

    public function verifyGoogleCode($user, $code){
        try {
          $google2fa2 = new Google2FA();
          if(Session::has('secret')){
            $secret = Session::get('secret');
          }else{
            $secret = $user->g2fa_secret;
          }

          if ($google2fa2->verify($code, $secret, 10)) {
            if(Session::has('secret')){
              $user->g2fa_secret = $secret;
              $user->save();
            }
            // login user if code is verified
            Auth::loginUsingId($user->id, Session::get('remember'));
            return redirect('/');
          }else{
            $errors = new MessageBag(['code' => ['Code is not correct']]);
            return redirect()->back()->withErrors($errors);
          }
        } catch (\Exception $e) {
          $errors = new MessageBag(['code' => ['There was some error. Try again.']]);
          return redirect()->back()->withErrors($errors);
        }
    }

    public function verifyCustomCode($user, $code){
        // check if code exists and same
        if($user->two_factor_otp && $user->two_factor_otp == $code){
            // check if code is expired
            if($user->two_factor_otp_expires_at < time()){
                $errors = new MessageBag(['code' => ['Code is expired.']]);
                return redirect()->back()->withErrors($errors);
            }else{
                // login the user and reset code and expiry time
                Auth::loginUsingId($user->id, Session::get('remember'));
                $user->resetTwoFactorCode();
                return redirect('/');
            }

        }else{
            $errors = new MessageBag(['code' => ['Code is not correct']]);
            return redirect()->back()->withErrors($errors);
        }
    }

    public function google2FA($user) {

        try {

            $secret = $user->g2fa_secret;
            $google2fa2 = new Google2FA();
            $google2fa = (new \PragmaRX\Google2FAQRCode\Google2FA());
            
            $secret_exist = true;
            // make secret if not exists and save for user
            if ($secret == "") {
                $secret_exist = false;
                $secret = $google2fa2->generateSecretKey(16);
                Session::put('secret', $secret);
            }
            Session::put('secret_exist', $secret_exist);
            // make qr code to show it first time
            $qrCode = $google2fa->getQRCodeInline(
                    'City School',
                    $user->email,
                    $secret
            );
            Session::put('qrCode', $qrCode);
            return redirect()->route('login.enter_your_code');
        } catch (\Exception $e) {
            $errors = new MessageBag(['username' => ['There was some error. Try again.']]);

            return redirect()->back()->withErrors($errors); 
        }
    }

    public function makeTwoFactorEmail($user, $resend = false){
      // generate code for user
      $user->generateTwoFactorCode();

      $body = $this->email_template("City School", "Verification Code", $user->two_factor_otp);

      $email_data = [
        'time_id' => time(),
        'category'    => 'verification_code',
        'to'      => $user->email,
        'subject' => 'Verification Code',
        'body' => $body,
        'client_id' => env('CLIENT_ID', 0),
        'priority' => 10

      ];
      // insert email in db
      DB::table('ccm.outbound_emails')->insert($email_data);
      
      // return with resend flag for showing message to user
      if($resend){
          return redirect()->route('login.enter_your_code')->with(['resend' => true]);
      }

      return redirect()->route('login.enter_your_code');
    }

    public function makeTwoFactorSMS($user, $resend = false){
      // generate code for user
      $user->generateTwoFactorCode();

      $mobile_number = $user->contact_number;

      $message = "Your two factor verification code is ".$user->two_factor_otp.". The code will expire in 10 minutes.";

      $clientName = "City School";

      $client_mask = DB::table('ccm.otp_sms_config')->where('client_id', env('CLIENT_ID', 0))->first();

      if($client_mask){
        $mask = $client_mask->sender;
      }else{
        $mask = DB::table('ccm.otp_sms_config')->where('client_id', 0)->first()->sender;
      }
      
      // send sms here
      if($mask){
        $this->send_sms($mobile_number , $message, $clientName, $mask);
      }


      // return with resend flag for showing message to user
      if($resend){
          return redirect()->route('login.enter_your_code')->with(['resend' => true]);
      }

      return redirect()->route('login.enter_your_code');
  }

    public function resendCode(){
        $user_id = Session::get('current_user_id');
        // return to login if user id not set
        if(!$user_id){
            return redirect('/');
        }

        $user = User::find($user_id);
        $twofa_type = Session::get('twofa_type');

        if($twofa_type == 'email'){
            return $this->makeTwoFactorEmail($user, true);
            // true is used for resend flag
        }else if($twofa_type == 'sms'){
            return $this->makeTwoFactorSMS($user, true);
            // true is used for resend flag
        }

        return redirect('/');
    }

    public function email_template($portal_name, $subject, $code){
        $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
          <title>'.$subject.'</title>
          <style type="text/css" rel="stylesheet" media="all">
            /* Base ------------------------------ */
            *:not(br):not(tr):not(html) {
              font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
              -webkit-box-sizing: border-box;
              box-sizing: border-box;
            }
            body {
              width: 100% !important;
              height: 100%;
              margin: 0;
              line-height: 1.4;
              background-color: #F5F7F9;
              color: #839197;
              -webkit-text-size-adjust: none;
            }
            a {
              color: #414EF9;
            }
        
            /* Layout ------------------------------ */
            .email-wrapper {
              width: 100%;
              margin: 0;
              padding: 0;
              background-color: #F5F7F9;
            }
            .email-content {
              width: 100%;
              margin: 0;
              padding: 0;
            }
        
            /* Masthead ----------------------- */
            .email-masthead {
              padding: 25px 0;
              text-align: center;
            }
            .email-masthead_logo {
              max-width: 400px;
              border: 0;
            }
            .email-masthead_name {
              font-size: 16px;
              font-weight: bold;
              color: #839197;
              text-decoration: none;
              text-shadow: 0 1px 0 white;
            }
        
            /* Body ------------------------------ */
            .email-body {
              width: 100%;
              margin: 0;
              padding: 0;
              border-top: 1px solid #E7EAEC;
              border-bottom: 1px solid #E7EAEC;
              background-color: #FFFFFF;
            }
            .email-body_inner {
              width: 570px;
              margin: 0 auto;
              padding: 0;
            }
            .email-footer {
              width: 570px;
              margin: 0 auto;
              padding: 0;
              text-align: center;
            }
            .email-footer p {
              color: #839197;
            }
            .body-action {
              width: 100%;
              margin: 30px auto;
              padding: 0;
              text-align: center;
            }
            .body-sub {
              margin-top: 25px;
              padding-top: 25px;
              border-top: 1px solid #E7EAEC;
            }
            .content-cell {
              padding: 35px;
            }
            .align-right {
              text-align: right;
            }
        
            /* Type ------------------------------ */
            h1 {
              margin-top: 0;
              color: #292E31;
              font-size: 19px;
              font-weight: bold;
              text-align: left;
            }
            h2 {
              margin-top: 0;
              color: #292E31;
              font-size: 16px;
              font-weight: bold;
              text-align: left;
            }
            h3 {
              margin-top: 0;
              color: #292E31;
              font-size: 14px;
              font-weight: bold;
              text-align: left;
            }
            p {
              margin-top: 0;
              color: #839197;
              font-size: 16px;
              line-height: 1.5em;
              text-align: left;
            }
            p.sub {
              font-size: 12px;
            }
            p.center {
              text-align: center;
            }
        
            /* Buttons ------------------------------ */
            .button {
              display: inline-block;
              width: 200px;
              background-color: #414EF9;
              border-radius: 3px;
              color: #ffffff;
              font-size: 15px;
              line-height: 45px;
              text-align: center;
              text-decoration: none;
              -webkit-text-size-adjust: none;
              mso-hide: all;
            }
            .button--green {
              background-color: #28DB67;
            }
            .button--red {
              background-color: #FF3665;
            }
            .button--blue {
              background-color: #414EF9;
            }
        
            /*Media Queries ------------------------------ */
            @media only screen and (max-width: 600px) {
              .email-body_inner,
              .email-footer {
                width: 100% !important;
              }
            }
            @media only screen and (max-width: 500px) {
              .button {
                width: 100% !important;
              }
            }
          </style>
        </head>
        <body>
          <table class="email-wrapper" width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td align="center">
                <table class="email-content" width="100%" cellpadding="0" cellspacing="0">
                  <!-- Logo -->
                  <tr>
                    <td class="email-masthead">
                      <a class="email-masthead_name">'.$portal_name.'</a>
                    </td>
                  </tr>
                  <!-- Email Body -->
                  <tr>
                    <td class="email-body" width="100%">
                      <table class="email-body_inner" align="center" width="570" cellpadding="0" cellspacing="0">
                        <!-- Body content -->
                        <tr>
                          <td class="content-cell">
                            <h1>Hello!</h1>
                            <p>Your two factor code is '.$code.'</p><br>
                            <p>The code will expire in 10 minutes</p>
                            <p>If you have not tried to login, ignore this message.</p>
                            
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </body>
        </html>';

        return $html;
    }

    public function send_sms($phoneNo, $message, $clientName, $mask)
    {
        try {
            $soap_do = curl_init();
            $smsServer = config('app.sms.server');
            $url = "https://" . $smsServer . "/sms/send_sms.php?send_to=" . $phoneNo . "&message=" . urlencode($message) . "&scheduled_time=" . time() . "&client_name=" . urlencode($clientName) . "&mask=" . urlencode($mask);
            curl_setopt($soap_do, CURLOPT_URL, $url);
            curl_setopt($soap_do, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($soap_do, CURLOPT_TIMEOUT, 10);
            curl_setopt($soap_do, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($soap_do, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($soap_do, CURLOPT_SSL_VERIFYHOST, false);

            $rtn = curl_exec($soap_do);
            curl_close($soap_do);

            $rtn = json_decode($rtn, true);
            return $rtn;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function getTwoFASettings($user_twofa_type){
      $twofa_enabled = DB::table('client_settings')->select('value')->where('key', 'twofa_enabled')->first()->value;
      $client_twofa_internal_disabled = DB::table('client_settings')->select('value')->where('key', 'twofa_internal_disabled')->first()->value;
      $client_twofa_type = DB::table('client_settings')->select('value')->where('key', 'twofa_type')->first()->value;

      $twofa_type = '';
      $twofa_internal_disabled = false;


      if($twofa_enabled == "true"){
        // set twofa_type as client's twofa_type if user's twofa_type is empty
        $twofa_type = $user_twofa_type == "" ? $client_twofa_type : $user_twofa_type;

        // set twofa_internal_disabled status if twofa_type is not empty
        if($twofa_type){
          $twofa_internal_disabled = $client_twofa_internal_disabled == "true";
        }
      }

      return ["twofa_type" => $twofa_type, "twofa_internal_disabled" => $twofa_internal_disabled];
    }
}
