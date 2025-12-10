<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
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
        $masters = Master::with('details')->get();
        return response()->json($masters);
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
            'details' => 'array',
            'details.*.item_name' => 'required_with:details|string|max:255',
            'details.*.site' => 'required_with:details|in:Batam,Jakarta',
            'details.*.value' => 'required_with:details|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Create Master
            $master = Master::create([
                'email' => $request->email,
                'title' => $request->title,
                'description' => $request->description,
            ]);

            // Create Details if provided
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $detailData) {
                    Detail::create([
                        'master_id' => $master->id,
                        'item_name' => $detailData['item_name'],
                        'site' => $detailData['site'],
                        'value' => $detailData['value'],
                    ]);
                }
            }

            DB::commit();
            
            // Load details for response
            $master->load('details');
            
            return response()->json([
                'message' => 'Master created successfully',
                'data' => $master
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => 'Failed to create master',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $master = Master::with('details')->find($id);
        
        if (!$master) {
            return response()->json(['message' => 'Master not found'], 404);
        }
        
        return response()->json($master);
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
            'details' => 'array',
            'details.*.item_name' => 'required_with:details|string|max:255',
            'details.*.site' => 'required_with:details|in:Batam,Jakarta',
            'details.*.value' => 'required_with:details|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $master = Master::find($id);
            
            if (!$master) {
                return response()->json(['message' => 'Master not found'], 404);
            }
            
            // Update Master
            $master->update([
                'email' => $request->email,
                'title' => $request->title,
                'description' => $request->description,
            ]);

            // Delete old details and create new ones if provided
            if ($request->has('details')) {
                $master->details()->delete();
                
                if (is_array($request->details)) {
                    foreach ($request->details as $detailData) {
                        Detail::create([
                            'master_id' => $master->id,
                            'item_name' => $detailData['item_name'],
                            'site' => $detailData['site'],
                            'value' => $detailData['value'],
                        ]);
                    }
                }
            }

            DB::commit();
            
            // Load details for response
            $master->load('details');
            
            return response()->json([
                'message' => 'Master updated successfully',
                'data' => $master
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => 'Failed to update master',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $master = Master::find($id);
            
            if (!$master) {
                return response()->json(['message' => 'Master not found'], 404);
            }
            
            $master->delete(); // Details will be deleted automatically due to cascade
            
            return response()->json(['message' => 'Master deleted successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete master',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
