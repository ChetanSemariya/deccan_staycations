<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PrivacyPolicy,TermsAndCondition};
use App\Helpers\Helper;

class PagesController extends Controller
{
    // privacy policy
    public function privacyPolicy(Request $request)
    {
        $common = Helper::getCommonData('Privacy Policy', null, 'Update');
        $privacyPolicy = PrivacyPolicy::where('id', 1)->first();

        if ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required',
                'description' => 'required'
            ]);

            $privacyPolicy = PrivacyPolicy::where('id', 1)->update(['title' => $request->title, 'description' => $request->description]);
            
            $notification = [
                'message' => 'Privacy Policy Updated Successfully!',
                'alert-type' => 'success',
            ];

            return Helper::redirectFunction('admin.privacy-policy', $notification);
        }

        return view('admin.pages.privacy_policy', compact('common', 'privacyPolicy'));
    }
    
    // tnc
    public function tnc(Request $request)
    {
        $common = Helper::getCommonData('Terms and Conditions', null, 'Update');
        
        $tnc = TermsAndCondition::where('id', 1)->first();

        if ($request->isMethod('post')) {
            $request->validate([
                'title' => 'required',
                'description' => 'required'
            ]);

            $tnc = TermsAndCondition::where('id', 1)->update(['title' => $request->title, 'description' => $request->description]);
            
            $notification = [
                'message' => 'Terms & Conditions Updated Successfully!',
                'alert-type' => 'success',
            ];

            return Helper::redirectFunction('admin.tnc', $notification);
        }

        return view('admin.pages.terms_and_condition', compact('common', 'tnc'));
    }
}
