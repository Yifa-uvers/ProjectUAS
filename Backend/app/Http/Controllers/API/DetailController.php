<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Detail;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = Detail::with('master')->get();
        return response()->json($details);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'master_id' => 'required|exists:tbl_master,id',
            'item_name' => 'required|string|max:255',
            'site' => 'required|in:Batam,Jakarta',
            'value' => 'required|string|max:255',
        ]);

        $detail = Detail::create($request->all());
        return response()->json($detail, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $detail = Detail::with('master')->findOrFail($id);
        return response()->json($detail);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'master_id' => 'sometimes|required|exists:tbl_master,id',
            'item_name' => 'sometimes|required|string|max:255',
            'site' => 'sometimes|required|in:Batam,Jakarta',
            'value' => 'sometimes|required|string|max:255',
        ]);

        $detail = Detail::findOrFail($id);
        $detail->update($request->all());
        return response()->json($detail);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $detail = Detail::findOrFail($id);
        $detail->delete();
        return response()->json(['message' => 'Detail deleted successfully']);
    }

    /**
     * Get details by master_id
     */
    public function getByMaster($masterId)
    {
        $details = Detail::where('master_id', $masterId)->get();
        return response()->json($details);
    }
}
