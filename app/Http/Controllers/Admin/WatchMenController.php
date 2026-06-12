<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\{Watchmen,Property};
use Hash;
use Illuminate\Validation\Rule;

class WatchMenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $common = Helper::getCommonData('Watchmen');
        $watchmens = Watchmen::with('property')->latest()->get();
        // return $watchmens;
        return view('admin.watchmen.index', compact('common', 'watchmens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $common = Helper::getCommonData('Add Watchmen', null, 'Submit');

        $properties = Property::doesntHave('watchmen')->select('id','name')->get();
        return view('admin.watchmen.create', compact('common', 'properties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'property_id'  => 'required|string',
            'name'         => 'required|string',
            'image'        => 'nullable|mimes:jpeg,jpg,png,svg',
            'email'        => 'required',
            'phone_number' => 'nullable|string|max:20',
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
        
        $addWatchmen = Watchmen::create([
            'property_id'   => $request->property_id,
            'name'          => $request->name,
            'image'         => Helper::handleFileUpload($request, 'image', 'watchmen') ?: null,
            'email'         => $request->email,
            'phone_number'  => $request->phone_number ?: null,
            'password'      => Hash::make($request->password),
            'decrypted_password' => $request->password,
        ]);
        
        $notification = [
            'message' => 'Watchmen added Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('watchmen.index', $notification);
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
        $common = Helper::getCommonData('Edit Watchmen', null, 'update');
        $properties = Property::select('id','name')->get();
        $watchmen = Watchmen::findOrFail(decrypt($id));
        
        return view('admin.watchmen.edit', compact('common','watchmen', 'properties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $watchmen = Watchmen::findOrFail(decrypt($id));

        $validated = $request->validate([
            'property_id' => [
                'required',
                'integer',
                'exists:properties,id',
                Rule::unique('watchmens', 'property_id')->ignore($watchmen->id),
            ],
            'name' => 'required|string|max:255',
            'image' => 'nullable|mimes:jpeg,jpg,png,svg',
            'email' => [
                'required',
                'email',
                Rule::unique('watchmens', 'email')->ignore($watchmen->id),
            ],
            'phone_number'     => 'required|string|max:20',
            'password' => [
                'nullable',
                'string',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
            'confirm_password' => 'nullable|required_with:password|same:password',
        ]);

        $updateData = [
            'property_id' => $validated['property_id'],
            'name'  => $validated['name'],
            'image' => Helper::handleFileUpload($request, 'image', 'watchmen', $watchmen->image),
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['decrypted_password'] = $validated['password'];
        }

        $watchmen->update($updateData);
        
        $notification = [
            'message' => 'Watchmen updated Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('watchmen.index', $notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $deleteWatchmen = Watchmen::findOrFail(decrypt($id));
            
            // $cleanPath = str_replace('public/', '', $deleteVehicle->image);
            $filePath = public_path($deleteWatchmen->image);
            // return $filePath;
            
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $deleteWatchmen->delete();
            
            $notification = [
                'message' => 'Watchmen deleted Successfully!',
                'alert-type' => 'success',
            ];
            
            return Helper::redirectFunction('watchmen.index', $notification);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // update watchmen status
    public function updateWatchMenStatus(Request $request)
    {
        $request->validate([
            'watchmen_id' => 'required|exists:watchmens,id',
        ]);
        
        try {
            $status = $request->status === "Inactive" ? 1 : 0;
            $updateDocStatus = Watchmen::findOrFail($request->watchmen_id)
                                  ->update([ 'active' => $status]);
            
            return response()->json(['success' => true, 'status' => $status, 'message' => 'Status updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update status'], 500);
        }
    }
}
