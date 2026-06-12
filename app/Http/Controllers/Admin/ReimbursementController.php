<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use App\Models\Reimbursement;

class ReimbursementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $common = Helper::getCommonData('Reimbursement');
        $reimbursement = Reimbursement::latest()->get();
        return view('admin.reimbursement.index', compact('common', 'reimbursement'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $common = Helper::getCommonData('Add Reimbursement', null, 'Submit');
        return view('admin.reimbursement.create', compact('common'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string',
            'description' => 'required'
        ]);
        
        $addReimbursement = Reimbursement::create([
             'title' => $request->title,
             'description' => $request->description
        ]);
        
        $notification = [
            'message' => 'Reimbursement added Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('reimbursement.index', $notification);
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
        $common = Helper::getCommonData('Edit Reimbursement', null, 'update');
        $reimbursement = Reimbursement::findOrFail(decrypt($id));
        
        return view('admin.reimbursement.edit', compact('common','reimbursement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'       => 'required|string',
            'description' => 'required'
        ]);
        
        $updateReimbursement = Reimbursement::findOrFail(decrypt($id));
        $updateReimbursement->update(['title' => $request->title, 'description'=> $request->description]);
        
        $notification = [
            'message' => 'Reimbursement Updated Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('reimbursement.index', $notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleteReimbursement = Reimbursement::findOrFail(decrypt($id));
        $deleteReimbursement->delete();
        
        $notification = [
            'message' => 'Reimbursement deleted Successfully!',
            'alert-type' => 'success',
        ];
        
        return Helper::redirectFunction('reimbursement.index', $notification);
    }
}
