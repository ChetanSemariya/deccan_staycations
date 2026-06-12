<?php

namespace App\Http\Controllers\Watchmen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{MaintenanceIssue,Property};
use App\Helpers\Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaintenanceIssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $isAdmin = Auth::guard('admin')->check();
        $watchmen = Auth::guard('watchmen')->user();
        $common = Helper::getCommonData('Maintenance Issue');

        $maintenanceIssues = MaintenanceIssue::with(['property','watchmen'])
            ->when(! $isAdmin && $watchmen, function ($query) use ($watchmen) {
                $query->where('watchmen_id', $watchmen->id);
            })
            ->latest()
            ->get();

        return view('watchmen.maintenance-issue.index', compact('common', 'maintenanceIssues'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $common = Helper::getCommonData('Add Maintenance Issue', null, 'Submit');
        $watchmen = Auth::guard('watchmen')->user();
        $properties = Property::select('id', 'name');

        if ($watchmen) {
            $properties->where('id', $watchmen->property_id);
        }

        $properties = $properties->get();

        return view('watchmen.maintenance-issue.create', compact('common', 'properties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $watchmen = Auth::guard('watchmen')->user();

        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'maintenance_type' => 'required|in:minor,major',
            'priority' => 'required|in:low,medium,high,urgent',
            // 'reported_at' => 'required|date',
            'images' => 'required|array|min:1',
            'images.*' => 'required|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        // return $request->all();

        $imagePaths = [];

        foreach ($request->file('images', []) as $image) {
            $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('maintenance-issues', $fileName, 'public');
            $imagePaths[] = 'storage/' . $path;
        }

        MaintenanceIssue::create([
            'property_id' => $request->property_id,
            'watchmen_id' => $watchmen?->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'images' => $imagePaths,
            'maintenance_type' => $validated['maintenance_type'],
            'priority' => $validated['priority'],
            'status' => 'pending',
            'reported_at' => now(),
        ]);

        $notification = [
            'message' => 'Maintenance issue added Successfully!',
            'alert-type' => 'success',
        ];

        return Helper::redirectFunction('maintenance-issue.index', $notification);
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
        $common = Helper::getCommonData('Edit Maintenance Issue', null, 'update');
        $watchmen = Auth::guard('watchmen')->user();
        $properties = Property::select('id', 'name');

        $maintenanceIssue = MaintenanceIssue::findOrFail(decrypt($id));

        if ($watchmen && $maintenanceIssue->watchmen_id !== $watchmen->id) {
            abort(403);
        }

        if ($watchmen) {
            $properties->where('id', $watchmen->property_id);
        }

        $properties = $properties->get();

        return view('watchmen.maintenance-issue.edit', compact('common','maintenanceIssue','properties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $watchmen = Auth::guard('watchmen')->user();
        $maintenanceIssue = MaintenanceIssue::findOrFail(decrypt($id));

        if ($watchmen && $maintenanceIssue->watchmen_id !== $watchmen->id) {
            abort(403);
        }

        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'maintenance_type' => 'required|in:minor,major',
            'priority' => 'required|in:low,medium,high,urgent',
            'images' => 'nullable|array',
            'images.*' => 'nullable|mimes:jpeg,jpg,png,svg|max:2048',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'nullable|string',
        ]);

        $imagePaths = $validated['existing_images'] ?? $maintenanceIssue->images ?? [];

        foreach ($request->file('images', []) as $image) {
            $fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('maintenance-issues', $fileName, 'public');
            $imagePaths[] = 'storage/' . $path;
        }

        $maintenanceIssue->update([
            'property_id' => $validated['property_id'],
            'watchmen_id' => $watchmen?->id ?? $maintenanceIssue->watchmen_id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'images' => array_values(array_filter($imagePaths)),
            'maintenance_type' => $validated['maintenance_type'],
            'priority' => $validated['priority'],
        ]);

        $notification = [
            'message' => 'Maintenance issue updated Successfully!',
            'alert-type' => 'success',
        ];

        return Helper::redirectFunction('maintenance-issue.index', $notification);
    }

    public function updateStatus(Request $request, string $id)
    {
        abort_unless(Auth::guard('admin')->check(), 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,rejected',
        ]);

        $maintenanceIssue = MaintenanceIssue::findOrFail(decrypt($id));
        $maintenanceIssue->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with([
            'message' => 'Maintenance issue status updated successfully!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $watchmen = Auth::guard('watchmen')->user();
            $maintenanceIssue = MaintenanceIssue::findOrFail(decrypt($id));

            if ($watchmen && $maintenanceIssue->watchmen_id !== $watchmen->id) {
                abort(403);
            }

            foreach ($maintenanceIssue->images ?? [] as $imagePath) {
                $storagePath = str_starts_with($imagePath, 'storage/')
                ? substr($imagePath, strlen('storage/'))
                : $imagePath;
                
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            }

            $maintenanceIssue->delete();

            $notification = [
                'message' => 'Maintenance Issue deleted Successfully!',
                'alert-type' => 'success',
            ];
            
            return Helper::redirectFunction('maintenance-issue.index', $notification);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
