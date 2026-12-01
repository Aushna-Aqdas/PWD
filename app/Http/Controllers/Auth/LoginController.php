<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session; // Ensure Session is imported
use Illuminate\Http\Request;
use App\Models\User;
use HasRoles;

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
    protected function sendFailedLoginResponse(Request $request)
    {

        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ])->redirectTo('/login');
    }

    protected $redirectTo = RouteServiceProvider::HOME;
    protected $username;
    protected function authenticated($request, $user)
    {


        $currentDateTime = date('Y-m-d H:i:s');
        $loggedinpwd = User::find(auth()->user()->id);
        $loggedin = $loggedinpwd->loggedin;
        $loggedin++;
        $loggedinpwd->loggedin = $loggedin;
        $loggedinpwd->save();
        //dd($loggedinpwd);

        if ($user->email === 'maryam@gmail.com' || $user->email === 'maryam@pwd.local' || $user->email === 'admin@pwd.local' || ($user->hasRole('Admin') && strtolower(trim($user->name)) === 'maryam')) {
            return redirect()->route('admin.new.dashboard');
        }

        $userRoles = $user->roles->pluck('name')->toArray();

        $c = count($userRoles);
        if ($c > 1) {
            return  redirect('/dashboardtwo');
        } else {
            if ($user->hasrole('Admin')) {
                return redirect('/admindashboard');
            } 
            elseif ($user->hasrole('JobQuotaAdmin')) {   
                return redirect()->route('JobQuota.dashboard');
            } elseif ($user->hasrole('DD')) {
                return redirect('/dddashboard1');
            } elseif ($user->hasrole('nadra')) {
                return redirect('/dashnadra');
            } elseif ($user->hasrole('thqswo')) {
                return redirect('/thqdashboard');
            } elseif ($user->hasrole('NASHEMAN')) {
                return redirect('/SNASHEMANdashboard');
            } elseif ($user->hasrole('SDC-1')) {  
                return redirect('/nasheman'); 
            } elseif ($user->hasrole('Medical Board')) {
                return redirect('/MBdashboard');
            } elseif ($user->hasrole('AMIS')) {
                return redirect('/amisdashboard');
            } elseif ($user->hasrole('Assessment Board')) {
                return redirect('/abdashboard');
            } elseif ($user->hasrole('MS DHQ')) {
                return redirect('/abdashboard');
            } elseif ($user->hasrole('Vocational Trainer')) {
                return redirect('/abdashboard');
            } elseif ($user->hasrole('tevta')) {
                return redirect('/abdashboard');
            } elseif ($user->hasrole('DO Welfare')) {
                return redirect('/abdashboard');
            } elseif ($user->hasrole('QA role')) {
                return redirect('/vendordashboard');
            } elseif ($user->hasrole('vendor')) {
                return redirect('/filesentrydashboard');
            } elseif ($user->hasrole('Directorpcrdp') || $user->hasrole('Secretary')) {
                return redirect('/');
            } elseif ($user->hasrole('consultantdoc')) {
                return redirect('/consultantdashboard');
            } elseif ($user->hasrole('Drtc Swo')) {
                return redirect('/DSdashboard');
            } elseif ($user->hasrole('PAC')) {
                return redirect('/pacdashboard');
            } elseif ($user->hasrole('PSPA')) {
                return redirect('/PSPAdashboard');
            } elseif ($user->hasrole('assessmentrechecking')) {
                return redirect('/assessmentRecheckingDashboard');
            } elseif ($user->hasrole('divisionaldirector')) {
                return redirect('/divisiondashboard');
            } elseif ($user->hasrole('FocalPerson')) {
                return redirect('/focalperson/dashboard');
            } elseif ($user->hasrole('employers')) {
                return redirect('/employer/dashboard');
            } elseif ($user->hasrole('serviceprovider')) {
                return redirect('/serviceprovider/dashboard');
            } elseif ($user->hasrole('minister')) {
                return redirect('/minister/dashboard');
            } elseif ($user->hasrole('BISP')) {
                return redirect('/bisp/dashboard');
            } elseif ($user->hasrole('verifier')) {
                return redirect('/verifier/dashboard');
            } elseif ($user->hasrole('HCBOP')) {
                return redirect('/HCBOP/dashboard');
            } elseif ($user->hasrole('campofficer')) {
                return redirect('/campofficer/dashboard');
            }elseif ($user->hasrole('SED')) {
                return redirect('/sed1-dashboard1');
            }
             elseif ($user->hasrole('SDC')) {
                return redirect('/pwd-dashboard');
            }
            elseif ($user->hasrole('deos')) {
                return redirect('/sed-district');
            }
            elseif ($user->hasrole('DBA')) {
                return redirect()->route('db-query-viewer-readonly.index');
            }
            // elseif ($user->hasrole('ADB')) {                  
            //     return redirect()->route('adb.dashboard');
            // }
            // elseif ($user->hasRole('ADO')) {
            //     return redirect()->route('ado.dashboard');
            // }
            elseif ($user->hasRole('SEDverifier')) {
                return redirect()->route('sed.verifier.dashboard');
            } else {
                return redirect('/dashboard');
            }
           
        }
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

        $this->middleware('guest')->except('logout');
        $this->username = $this->findUsername();
    }
    // public function findUsername()
    // {


    //     $login = request()->input('login');



    //     if (is_numeric($login)) {
    //         $fieldType = 'cnic';
    //     } elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
    //         $fieldType = 'email';
    //     } elseif (ctype_alnum($login)) {
    //         $fieldType = 'crms';
    //     } else {
    //         $fieldType = 'name';
    //     }


    //     request()->merge([$fieldType => $login]);

    //     return $fieldType;
    // }



    public function findUsername()
    {
        $login = request()->input('login');



        // Determine the username field type
        if (is_numeric($login)) {
            $fieldType = 'cnic';
        } elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $fieldType = 'email';
        } elseif (ctype_alnum($login)) {
            $fieldType = 'crms';
        } else {
            $fieldType = 'name';
        }

        request()->merge([$fieldType => $login]);

        return $fieldType;
    }

    public function username()
    {

        return $this->username;
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    // protected function credentials(Request $request)
    // {
    //     if(is_numeric($request->get('login'))){
    //         return ['cnic'=>$request->get('login'),'password'=>$request->get('password')];
    //     }
    //     return $request->only($this->username(), 'password');
    // }


    /**
 * Validate the user login request.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return void
 *
 * @throws \Illuminate\Validation\ValidationException
 */
// protected function validateLogin(Request $request)
// {
//     $request->validate([
//         $this->username() => 'required|string',
//         'password' => 'required|string',
//         'captcha' => [
//             'required',
//             function ($attribute, $value, $fail) {
//                 $stored = Session::pull('captcha_code');
//                 if (!$stored || strtolower($value) !== strtolower($stored)) {
//                     $fail('The CAPTCHA is incorrect or has expired.');
//                 }
//             },
//         ],
//     ]);
// }

}
