<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\{Guest,Property};
use Illuminate\Support\Facades\Auth;
use Hash;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $isAdmin = Auth::guard('admin')->check();
        $isWatchmen = Auth::guard('watchmen')->check();
        $isSales = Auth::guard('sales')->check();
        $canManageCheckInStatus = $isAdmin || $isWatchmen;
        $canManageReviewStatus = $isAdmin || $isSales;
        $common = Helper::getCommonData('Guests');
        $guests = Guest::with('property')->latest()->get();
        $homeUrl = $isAdmin
            ? url('admin/dashboard')
            : ($isWatchmen ? url('watchmen/dashboard') : url('sales/dashboard'));
        $guestStatusRoute = $isAdmin
            ? 'guest.update-check-in-status'
            : ($isWatchmen ? 'watchmen.guest.update-check-in-status' : null);
        $guestReviewRoute = $isAdmin
            ? 'guest.update-review-status'
            : ($isSales ? 'sales.guest.update-review-status' : null);

        return view('admin.guest.index', compact(
            'common',
            'guests',
            'isAdmin',
            'isSales',
            'homeUrl',
            'guestStatusRoute',
            'guestReviewRoute',
            'canManageCheckInStatus',
            'canManageReviewStatus'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $common = Helper::getCommonData('Add Guest', null, 'Submit');

        $properties = Property::select('id','name')->get();
        return view('admin.guest.create', compact('common', 'properties'));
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
            'email'        => 'required|email|unique:guests,email',
            'phone_number' => 'nullable',
            'checkIn_date' => 'required|date|after_or_equal:today',
            'checkOut_date'=> 'required|date|after:checkIn_date'
        ], [
            'checkIn_date.after_or_equal' => 'Check-in date must be today or a future date.',
            'checkOut_date.after' => 'Check-out date must be after the check-in date.'
        ]);
        
        $guests = Guest::create([
            'property_id'   => $request->property_id,
            'name'          => $request->name,
            'image'         => Helper::handleFileUpload($request, 'image', 'guest') ?: null,
            'email'         => $request->email,
            'phone_number'  => $request->phone_number ?: null,
            'check_in_date' =>$request->checkIn_date,
            'check_out_date'=> $request->checkOut_date,
            'is_checked_in' => $request->is_guest_checked_in,
        ]);
        
        $notification = [
            'message'    => 'Guest added Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('guest.index', $notification);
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
        $common = Helper::getCommonData('Edit Guest', null, 'update');
        $properties = Property::select('id','name')->get();
        $guest = Guest::findOrFail(decrypt($id));
        
        return view('admin.guest.edit', compact('common','guest', 'properties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $guest = Guest::findOrFail(decrypt($id));

        $validated = $request->validate([
            'property_id'  => 'required|string',
            'name'         => 'required|string',
            'image'        => 'nullable|mimes:jpeg,jpg,png,svg',
            'email' => [
                'required',
                'email',
                Rule::unique('guests', 'email')->ignore($guest->id),
            ],
            'phone_number' => 'nullable',
            'checkIn_date' => 'required|date|after_or_equal:today',
            'checkOut_date'=> 'required|date|after:checkIn_date',
            'is_guest_checked_in' => 'nullable'
        ], [
            'checkIn_date.after_or_equal' => 'Check-in date must be today or a future date.',
            'checkOut_date.after' => 'Check-out date must be after the check-in date.'
            ]);
            
        $updatedData = [
            'property_id'   => $validated['property_id'],
            'name'          => $validated['name'],
            'image'         => Helper::handleFileUpload($request, 'image', 'guest', $guest->image) ?: null,
            'email'         => $validated['email'],
            'phone_number'  => $validated['phone_number'] ?: null,
            'check_in_date' => $validated['checkIn_date'],
            'check_out_date'=> $validated['checkOut_date'],
            'is_checked_in' => $validated['is_guest_checked_in'],
        ];

        $guest->update($updatedData);
        
        $notification = [
            'message'    => 'Guest updated Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('guest.index', $notification);
    }

    /**
     * Update the guest check-in status.
     */
    public function updateCheckInStatus(Request $request, string $id)
    {
        abort_unless(Auth::guard('admin')->check() || Auth::guard('watchmen')->check(), 403);

        $guest = Guest::findOrFail(decrypt($id));

        $validated = $request->validate([
            'is_checked_in' => 'required|boolean',
        ]);

        $guest->update([
            'is_checked_in' => $validated['is_checked_in'],
        ]);

        return redirect()->back()->with([
            'message' => 'Guest check-in status updated successfully!',
            'alert-type' => 'success',
        ]);
    }

    public function updateReviewStatus(Request $request, string $id)
    {
        abort_unless(Auth::guard('admin')->check() || Auth::guard('sales')->check(), 403);

        $guest = Guest::findOrFail(decrypt($id));

        $validated = $request->validate([
            'has_review' => 'required|boolean',
        ]);

        $guest->update([
            'has_review' => $validated['has_review'],
        ]);

        return redirect()->back()->with([
            'message' => 'Guest review status updated successfully!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $deleteGuest = Guest::findOrFail(decrypt($id));

            $filePath = public_path($deleteGuest->image);
            
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            $deleteGuest->delete();
            
            $notification = [
                'message' => 'Guest deleted Successfully!',
                'alert-type' => 'success',
            ];
            
            return Helper::redirectFunction('guest.index', $notification);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
