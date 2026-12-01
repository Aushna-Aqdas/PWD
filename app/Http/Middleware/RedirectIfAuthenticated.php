<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class RedirectIfAuthenticated
{
    use HasRoles;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param   HasRoles
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request,  Closure $next, ...$guards)
{
    if (Auth::guard($guards)->check()) {
        $u = Auth::user();
        if ($u->email === 'maryam@gmail.com' || $u->email === 'maryam@pwd.local' || $u->email === 'admin@pwd.local' || ($u->hasRole('Admin') && strtolower(trim($u->name)) === 'maryam')) {
            return redirect()->route('admin.new.dashboard');
        }
    }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('admin')) {
        return redirect()->route('home1');
     }
      // if (Auth::guard($guards)->check() && Auth::user()->HasRole('user')) {
      //   return redirect()->route('status');
     // }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('DD')) {
        return redirect()->route('dddashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('Medical Board')) {
        return redirect()->route('MBdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('AMIS')) {
        return redirect()->route('amisdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('Assessment Board')) {
        return redirect()->route('abdashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('tevta')) {
        return redirect()->route('abdashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('PAC')) {
        return redirect()->route('pacdashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('MS DHQ')) {
        return redirect()->route('abdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('Drtc Swo')) {
        return redirect()->route('dsdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('DO Welfare')) {
        return redirect()->route('abdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('consultantdoc')) {
        return redirect()->route('consultantdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('Vocational Trainer')) {
        return redirect()->route('abdashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('QA role')) {
        return redirect()->route('vendordashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('vendor')) {
        return redirect()->route('filesentrydashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('PSPA')) {
        return redirect()->route('PSPAdashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('nadra')) {
        return redirect()->route('/dashnadra');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('Directorpcrdp')) {
        return redirect()->route('director.maindashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('minister')) {
        return redirect()->route('minister.dashboard');
     }
      if (Auth::guard($guards)->check() && Auth::user()->HasRole('Secretary')) {
        return redirect()->route('director.maindashboard');
     }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('HCBOP')) {
      return redirect()->route('dashboardtwo');
   }
     if (Auth::guard($guards)->check() && Auth::user()->HasRole('TopUp')) {
      return redirect()->route('hcbop.topup-schedule.index');
   }
        if (Auth::guard($guards)->check() && Auth::user()->HasRole('SED')) {
      return redirect()->route('/sed1-dashboard1');
   }
        if (Auth::guard($guards)->check() && Auth::user()->HasRole('SDC')) {
      return redirect()->route('/pwd-dashboard');
   }
        if (Auth::guard($guards)->check() && Auth::user()->HasRole('SEDverifier')) {
      return redirect()->route('sed.verifier.dashboard');
   }
         if (Auth::guard($guards)->check() && Auth::user()->HasRole('SDC-1')) {
      return redirect()->route('/nasheman');
         }
     elseif(Auth::guard($guards)->check()) {
        return redirect(RouteServiceProvider::HOME);
    }
    return $next($request);


    
    }
}
