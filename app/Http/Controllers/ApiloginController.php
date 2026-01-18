<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Model\Record;
use App\Model\Usuario;


class ApiloginController extends Controller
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

 
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
           
            return $this->sendLoginResponse($request);
        }
       

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        //$this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    protected function sendLoginResponse(Request $request)
    {
        //dd("Login exitoso");
        $user= auth()->user();
        $record = Record::where('idusuario', $user->idusuario)->first();
        $resultado=new \StdClass();
        $resultado->idusuario=$user['idusuario'];
        $resultado->user=$user['user'];
        $resultado->record=$record['record'];
        $perfil[]=$resultado;
        echo '{"perfil":'.json_encode($perfil).'}';

        /*$request->session()->regenerate();

        $this->clearLoginAttempts($request);

        return $this->authenticated($request, $this->guard()->user())
                ?: redirect()->intended($this->redirectPath());
                */
    }
    
    protected function sendFailedLoginResponse(Request $request)
    {
        
        //$errors = [$this->username() => trans('auth.failed')];
        //$resultado=new \StdClass();
        //$resultado->status="NOT OK";
        return "Login Incorrecto";
    }

}