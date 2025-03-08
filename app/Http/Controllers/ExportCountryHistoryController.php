<?php

namespace App\Http\Controllers;

use App\Models\ExportCountryHistory;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ExportCountryHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $histories = ExportCountryHistory::paginate(10);
        return response()->json($histories);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ExportCountryHistory $exportCountryHistory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExportCountryHistory $exportCountryHistory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExportCountryHistory $exportCountryHistory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExportCountryHistory $exportCountryHistory)
    {

        Storage::disk('s3')->delete($exportCountryHistory->file_path);

        $exportCountryHistory->delete();
        return response()->json(['message' => 'History deleted successfully']);
    }
}
