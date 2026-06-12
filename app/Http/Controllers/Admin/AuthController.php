<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Watchmen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\{Auth,Hash};

class AuthController extends Controller
{
    /* ----- admin login ----*/
    public function Login(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::guard('admin')->attempt($credentials)) {
            
                // Remember admin email and password with cookies
                if (isset($data['remember']) && ! empty($data['remember'])) {
                    // set cookie for email
                    setcookie('email', $data['email'], time() + 86400);

                    // set cookie for password
                    setcookie('password', $data['password'], time() + 86400);
                } else {
                    setcookie('email', '');
                    setcookie('password', '');
                }

                return redirect()->route('admin.dashboard');
            } else {
                return back()->with('error_message', __('messages.Invalid Credentials!'));
            }
        }

        return view('admin.login');
    }

    /* ----- watchmen login ----*/
    public function watchmenLogin(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $validated = $request->validate([
                'login'    => 'required|string',
                'password' => 'required',
            ]);

            $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
            $credentials = [
                $loginField => $validated['login'],
                'password' => $validated['password'],
            ];

            if (Auth::guard('watchmen')->attempt($credentials)) {
                // Remember watchmen login and password with cookies
                if (isset($data['remember']) && ! empty($data['remember'])) {
                    setcookie('login', $data['login'], time() + 86400);

                    setcookie('password', $data['password'], time() + 86400);
                } else {
                    setcookie('login', '');
                    setcookie('password', '');
                }

                return redirect()->route('watchmen.dashboard');
            } else {
                return back()->with('error_message', __('messages.Invalid Credentials!'));
            }
        }

        return view('watchmen.login');
    }

     /* ----- Sales Team login ----*/
    public function salesRepresentativeLogin(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $validated = $request->validate([
                'login'    => 'required|string',
                'password' => 'required',
            ]);

            
            $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
            $credentials = [
                $loginField => $validated['login'],
                'password' => $validated['password'],
            ];

            if (Auth::guard('sales')->attempt($credentials)) {
                // Remember watchmen login and password with cookies
                if (isset($data['remember']) && ! empty($data['remember'])) {
                    setcookie('login', $data['login'], time() + 86400);

                    setcookie('password', $data['password'], time() + 86400);
                } else {
                    setcookie('login', '');
                    setcookie('password', '');
                }

                return redirect()->route('sales.dashboard');
            } else {
                return back()->with('error_message', 'Invalid Credentials!');
            }
        }

        return view('sales.login');
    }
    
    
    /* ----- change language ------*/
    public function changeLanguage(Request $request){
        
        $language = $request->input('language');
             
        if(in_array($language, ['en','es'])) { 
            session(['language' => $language]);
            app()->setLocale($language);
        
            return redirect()->back()->with('language_switch', $language);
        }
    }

    /* --- view profile --- */
    public function viewProfile(Request $request)
    {
        $common = Helper::getCommonData('View Profile', null, 'Update');
        $guard = Auth::guard('admin')->check() ? 'admin' : (Auth::guard('watchmen')->check() ? 'watchmen' : 'sales');
        $profileUser = Auth::guard($guard)->user();

        if (! $profileUser) {
            return redirect()->route($guard === 'admin' ? 'admin.login' : ($guard === 'watchmen' ? 'watchmen.login' : 'sales.login'));
        }

        $profileRoute = $guard === 'admin' ? 'admin.profile' : ($guard === 'watchmen' ? 'watchmen.profile' : 'sales.profile');
        $homeUrl = $guard === 'admin' ? url('admin/dashboard') : ($guard === 'watchmen' ? url('watchmen/dashboard') : url('sales/dashboard'));
        $profileRoleLabel = $guard === 'admin' ? 'administrator' : ($guard === 'watchmen' ? 'watchmen' : 'sales representative');
        $profileImagePath = $guard === 'admin' ? 'admin_logo' : ($guard === 'watchmen' ? 'watchmen' : 'sales_representative');
        $profileTable = $guard === 'admin' ? 'admins' : ($guard === 'watchmen' ? 'watchmens' : 'sales');

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|string',
                'email' => [
                    'required',
                    'email',
                    Rule::unique($profileTable, 'email')->ignore($profileUser->id),
                ],
                'image' => 'mimes:jpeg,jpg,png,svg',
            ]);

            $profileUser->name = $validated['name'];
            $profileUser->email = $validated['email'];
            $profileUser->image = Helper::handleFileUpload($request, 'image', $profileImagePath, $profileUser->image);
            $profileUser->save();

            $notification = [
                'message' => 'Profile Updated Successfully!',
                'alert-type' => 'success',
            ];

            return Helper::redirectFunction($profileRoute, $notification);

        }

        return view('admin.profile', compact('common', 'profileUser', 'profileRoute', 'homeUrl', 'profileRoleLabel'));
    }

    /* --- change password --- */
    public function changePassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            if (Hash::check($data['current_pwd'], Auth::guard('admin')->user()->password)) {
                if ($data['confirm_pwd'] == $data['current_pwd']) {
                    return back()->with('error_message', __('messages.validation.new_password_different'));
                } elseif ($data['new_pwd'] == $data['confirm_pwd']) {
                    Admin::where('id', Auth::guard('admin')->user()->id)->update(['password' => Hash::make($data['new_pwd'])]);

                    return redirect()->back()->with('success_message', __('messages.validation.password_updated'));
                } else {
                    return back()->with('error_message', __('messages.validation.password_mismatch'));
                }
            } else {
                return back()->with('error_message', __('messages.validation.incorrect_old_password'));
            }
        }

        return view('admin.change_password');
    }

    /* --- check current password via ajax-- */
    public function CheckCurrentPassword(Request $request)
    {
        $data = $request->all();
        if (Hash::check($data['current_pwd'], Auth::guard('admin')->user()->password)) {
            return 'true';
        } else {
            return 'false';
        }
    }

    /* ------ logout ---- */
    public function logout(Request $request)
    {
        $guard = Auth::guard('admin')->check() ? 'admin' : (Auth::guard('watchmen')->check() ? 'watchmen' : 'sales');
        Auth::guard($guard)->logout();
        
        return redirect()->route($guard === 'admin' ? 'admin.login' : ($guard === 'watchmen' ? 'watchmen.login' : 'sales.login'));
    }
}
