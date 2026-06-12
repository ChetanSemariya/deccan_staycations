<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\Sale;
use Hash;
use Illuminate\Validation\Rule;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $common = Helper::getCommonData('Sales Representative');
        $salesRepresentatives = Sale::latest()->get();
        return view('admin.sales.index', compact('common','salesRepresentatives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $common = Helper::getCommonData('Add Sales Representative', null, 'Submit');

        return view('admin.sales.create', compact('common'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string',
            'image'        => 'nullable|mimes:jpeg,jpg,png,svg',
            'email'        => 'required',
            'phone_number' => 'nullable',
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
            'confirm_password' => 'required|same:password'
        ],[
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);
        
        $salesRepresentatives = Sale::create([
            'name'          => $request->name,
            'image'         => Helper::handleFileUpload($request, 'image', 'sales_representative') ?: null,
            'email'         => $request->email,
            'phone_number'  => $request->phone_number ?: null,
            'password'      => Hash::make($request->password),
            'decrypted_password' => $request->password,
        ]);
        
        $notification = [
            'message' => 'Sales Representative added Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('sales.index', $notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $common = Helper::getCommonData('Edit Sales Representative', null, 'update');
        $salesRepresentative = Sale::findOrFail(decrypt($id));
        
        return view('admin.sales.edit', compact('common','salesRepresentative'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $salesRepresentative = Sale::findOrFail(decrypt($id));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|mimes:jpeg,jpg,png,svg',
            'email' => [
                'required',
                'email',
                Rule::unique('sales', 'email')->ignore($salesRepresentative->id),
            ],
            'phone_number' => 'nullable|string|max:20',
            'password' => [
                'nullable',
                'string',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
            'confirm_password' => 'nullable|required_with:password|same:password',
        ],[
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);

        $updateData = [
            'name'  => $validated['name'],
            'image' => Helper::handleFileUpload($request, 'image', 'sales_representative', $salesRepresentative->image),
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?: null,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['decrypted_password'] = $validated['password'];
        }

        $salesRepresentative->update($updateData);
        
        $notification = [
            'message' => 'Sales representative updated Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('sales.index', $notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $salesRepresentative = Sale::findOrFail(decrypt($id));
            
            $filePath = public_path($salesRepresentative->image);
            
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $salesRepresentative->delete();
            
            $notification = [
                'message' => 'Sales Representative deleted Successfully!',
                'alert-type' => 'success',
            ];
            
            return Helper::redirectFunction('sales.index', $notification);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
