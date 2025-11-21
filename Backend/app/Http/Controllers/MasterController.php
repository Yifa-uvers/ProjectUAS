<?php

namespace App\Http\Controllers;

use App\Models\Master;
use App\Models\Detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $masters = Master::with(['userLogin', 'details'])->get();
        return view('Master.index', compact('masters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:tbl_user_login,email',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.item_name' => 'required|string|max:255',
            'details.*.site' => 'required|in:Batam,Jakarta',
            'details.*.value' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Create Master
            $master = Master::create([
                'email' => $request->email,
                'title' => $request->title,
                'description' => $request->description,
            ]);

            // Create Details
            foreach ($request->details as $detailData) {
                Detail::create([
                    'master_id' => $master->id,
                    'item_name' => $detailData['item_name'],
                    'site' => $detailData['site'],
                    'value' => $detailData['value'],
                ]);
            }

            DB::commit();
            return redirect()->route('master.index')->with('success', 'Master data created successfully with ' . count($request->details) . ' detail items');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Failed to create master data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $master = Master::with(['userLogin', 'details'])->findOrFail($id);
        return view('Master.show', compact('master'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $master = Master::with('details')->findOrFail($id);
        return view('Master.edit', compact('master'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email|exists:tbl_user_login,email',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.item_name' => 'required|string|max:255',
            'details.*.site' => 'required|in:Batam,Jakarta',
            'details.*.value' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $master = Master::findOrFail($id);
            
            // Update Master
            $master->update([
                'email' => $request->email,
                'title' => $request->title,
                'description' => $request->description,
            ]);

            // Delete old details and create new ones
            $master->details()->delete();
            
            foreach ($request->details as $detailData) {
                Detail::create([
                    'master_id' => $master->id,
                    'item_name' => $detailData['item_name'],
                    'site' => $detailData['site'],
                    'value' => $detailData['value'],
                ]);
            }

            DB::commit();
            return redirect()->route('master.index')->with('success', 'Master data updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Failed to update master data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $master = Master::findOrFail($id);
            $master->delete(); // Details will be deleted automatically due to cascade
            return redirect()->route('master.index')->with('success', 'Master data deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete master data: ' . $e->getMessage());
        }
    }
}
