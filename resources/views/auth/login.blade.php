<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{env('APP_NAME')}}</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="{{ asset("css/login/font-awesome.css") }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset("css/login/style.css") }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset("css/custom.css") }}" rel="stylesheet" type="text/css"/>
    <title>CCMS</title>
</head>
<body class="loginbg loginbg-l"
      >
<div class="login-container">
    <div class="pull-left"><img src="{{ asset('images/login/leftShadow.png') }}" alt=""></div>
    <div class="login-box pull-left">
        {{--  asset('images/sih_logo.png')<div class="login-logo-box"><img src="{{ asset("images/login/loginLogo.png") }}" alt=""/></div>--}}
        <div align="center" class="login-logo-box">
            {{-- <img src="{{ asset('images/login/loginLogo.png') }}" class="height-l" alt=""/> --}}
            <span class="span-l">{{env('APP_NAME')}}</span>
            {{-- <span  style="font-weight: bold; display: block; font-size: 15px;; color: #61859d">{{env('APP_NAME')}}</span> --}}
            </div>


        @if(!isset($show_auth_code))
        <form method="POST" action="{{ route('login.verify_user') }}">
            {{ csrf_field() }}
            <div class="login-field">
                <div class="username{{ $errors->has('username') ? ' has-error' : '' }} has-feedback">
                    <input autocomplete="off"  id="username" type="text" class="form-control" placeholder="Username" name="username"
                           value="{{ old('username') }}" required autofocus>
                           @if ($errors->has('throttle'))
                           <span class="help-block">
                           <small class="color-red">{{ $errors->first('throttle') }}</small>
                           </span>
                       @endif
                    @if ($errors->has('username'))
                        <span class="help-block">
                        <small class="color-red">{{ $errors->first('username') }}</small>
                    </span>
                    @endif
                    @if (session()->has('csrf_error'))
                        <span class="help-block">
                            <small class="color-red">{{ session('csrf_error') }}</small>
                        </span>
                    @endif
                </div>
                <div class="password{{ $errors->has('password') ? ' has-error' : '' }} has-feedback">
                    <input autocomplete="off"  id="password" type="password" placeholder="Password" class="form-control" name="password"
                           required>
                    @if ($errors->has('password'))
                        <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                    @endif
                </div>
                <div class="has-feedback mrgn-top-r">
                    <div class="col-md-6 col-md-offset-4 form-control">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="login-btn-wrap">
                <button type="submit" class="login-btn">Login</button>
            </div>
        </form>
        @else
        <form method="POST" action="{{ route('login.verify_code') }}">
            {{ csrf_field() }}
            @if(!$secret_exist)
            <div style="text-align: center;">
                <img src="{!! $qrCode !!}" />
            </div>
            @endif
            @if($resend_msg)
            <div style="text-align: center;">
                <p>{{ $resend_msg }}</p>
            </div>
            @endif
            <div class="login-field" style="padding-top: 25px;">
                <input type="hidden" name="user_id" value="{{ $user_id }}" />
                <div class="username{{ $errors->has('code') ? ' has-error' : '' }} has-feedback">
                    <input autocomplete="off"  id="code" type="text" class="form-control" placeholder="Enter code" name="code"
                           value="{{ old('code') }}" required autofocus>
                    @if ($errors->has('code'))
                        <span class="help-block">
                            <small class="color-red">{{ $errors->first('code') }}</small><br>
                        </span>
                    @endif
                    <small>{{ $msg }}</small>
                    @if($show_resend_button)
                        <br>
                        <a href="{{ route('login.resend_code') }}">Resend Code</a>
                    @endif
                </div>
            </div>
            <div class="login-btn-wrap">
                <button type="submit" class="login-btn">Verify</button>
            </div>
        </form>
        @endif
    </div>
    <div class="pull-left"><img src="{{ asset("images/login/rightShadow.png") }}" alt=""></div>
</div>
<div class="footer-login"> <strong>Copyright © {{ date('Y') }}  - <span class="text-danger">{{env('APP_NAME')}}</span>.</strong> All rights reserved.</div>
<script type="text/javascript" src="{{ asset("assets/jquery/dist/jquery.min.js") }}"></script>
</body>
</html>
