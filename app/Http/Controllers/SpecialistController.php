<?php

namespace App\Http\Controllers;

use App\Models\Specialist;
use Illuminate\Http\Request;

class SpecialistController extends Controller
{
    public function index()
    {
        return Specialist::all();
    }

    public function store(Request $request)
    {
        return Specialist::create($request->all());
    }

    public function show(Specialist $specialist)
    {
        return $specialist;
    }

    public function update(Request $request, Specialist $specialist)
    {
        $specialist->update($request->all());

        return $specialist;
    }

    public function destroy(Specialist $specialist)
    {
        $specialist->delete();

        return response()->json([
            'message' => 'Deleted'
        ]);
    }
}