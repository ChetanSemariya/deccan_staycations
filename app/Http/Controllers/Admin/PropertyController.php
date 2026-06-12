<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\{Property,User};

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {
        $common = Helper::getCommonData('Properties');
        $properties = Property::select('name','category_name','property_location')->latest()->get();
        return view('admin.properties.index', compact('common', 'properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $common = Helper::getCommonData('Add Property', null, 'Submit');
        return view('admin.properties.create', compact('common'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:properties,name',
        ],[
            'name.unique' => 'Property name already exists.',
        ]);

        $properties = Property::create([
            'name' => $request->name,
        ]);
        
        $notification = [
            'message' => 'Property added Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('properties.index', $notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $users = User::findOrFail(decrypt($id));
        return view('admin.users.show', compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $users = User::findOrFail(decrypt($id));
        
        $appUrl = env('APP_URL');
        $baseUrl = parse_url($appUrl, PHP_URL_HOST) . parse_url($appUrl, PHP_URL_PATH);

        $basePath = '/home/aknoknqq/'.$baseUrl;
        if(!is_null($users->image)) {
            $imagePath = $basePath. '/'.$users->image;
        }
        
        // return $imagePath;
        
        if(file_exists($imagePath)) {
            @unlink($imagePath);
        }
        
        $users->delete();
        
        $notification = [
            'message' => 'User deleted Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('user.index', $notification);
    }
}
