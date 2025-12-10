<?php

namespace App\Http\Controllers;

use App\Models\Master;
use App\Models\Detail;
use App\Models\UserLogin;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $masters = Master::with('details')->orderBy('created_at', 'desc')->get();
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
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'nullable|array',
            'details.*.item_name' => 'required|string|max:255',
            'details.*.site' => 'required|string|max:255',
            'details.*.value' => 'required|string|max:255',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
        ]);

        // Check if email exists in UserLogin
        $userExists = UserLogin::where('email', $validated['email'])->exists();
        if (!$userExists) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan di database User Login. Silakan gunakan email yang sudah terdaftar.'
            ])->withInput();
        }

        // Create Master
        $master = Master::create([
            'email' => $validated['email'],
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        // Create Details if provided
        if (isset($validated['details']) && is_array($validated['details'])) {
            foreach ($validated['details'] as $detail) {
                Detail::create([
                    'master_id' => $master->id,
                    'item_name' => $detail['item_name'],
                    'site' => $detail['site'],
                    'value' => $detail['value'],
                ]);
            }
        }

        return redirect()->route('master.index')
            ->with('success', 'Master and Details created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Master $master)
    {
        $master->load('details');
        return view('Master.show', compact('master'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Master $master)
    {
        $master->load('details');
        return view('Master.edit', compact('master'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Master $master)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'nullable|array',
            'details.*.id' => 'nullable|exists:tbl_detail,id',
            'details.*.item_name' => 'required|string|max:255',
            'details.*.site' => 'required|string|max:255',
            'details.*.value' => 'required|string|max:255',
            'details.*.delete' => 'nullable|boolean',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
        ]);

        // Check if email exists in UserLogin
        $userExists = UserLogin::where('email', $validated['email'])->exists();
        if (!$userExists) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan di database User Login. Silakan gunakan email yang sudah terdaftar.'
            ])->withInput();
        }

        // Update Master
        $master->update([
            'email' => $validated['email'],
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        // Process Details
        if (isset($validated['details']) && is_array($validated['details'])) {
            $existingDetailIds = [];
            
            foreach ($validated['details'] as $detailData) {
                // Delete detail if marked for deletion
                if (isset($detailData['delete']) && $detailData['delete']) {
                    if (isset($detailData['id'])) {
                        Detail::where('id', $detailData['id'])->where('master_id', $master->id)->delete();
                    }
                    continue;
                }

                // Update existing detail or create new
                if (isset($detailData['id']) && $detailData['id']) {
                    $detail = Detail::where('id', $detailData['id'])->where('master_id', $master->id)->first();
                    if ($detail) {
                        $detail->update([
                            'item_name' => $detailData['item_name'],
                            'site' => $detailData['site'],
                            'value' => $detailData['value'],
                        ]);
                        $existingDetailIds[] = $detail->id;
                    }
                } else {
                    // Create new detail
                    $newDetail = Detail::create([
                        'master_id' => $master->id,
                        'item_name' => $detailData['item_name'],
                        'site' => $detailData['site'],
                        'value' => $detailData['value'],
                    ]);
                    $existingDetailIds[] = $newDetail->id;
                }
            }
        }

        return redirect()->route('master.index')
            ->with('success', 'Master and Details updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Master $master)
    {
        // Delete all related details first
        $master->details()->delete();
        
        // Delete the master
        $master->delete();

        return redirect()->route('master.index')
            ->with('success', 'Master and all related Details deleted successfully!');
    }
}
