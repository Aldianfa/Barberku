<?php

namespace App\Http\Controllers;

use App\Models\MembershipPackage;
use Illuminate\Http\Request;

class MembershipPackageController extends Controller
{
    public function index()
    {
        return response()->json(MembershipPackage::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'visit_limit' => 'required|integer|min:1',
        ]);

        $package = MembershipPackage::create($validated);
        return response()->json($package, 201);
    }

    public function show(MembershipPackage $membershipPackage)
    {
        return response()->json($membershipPackage);
    }

    public function update(Request $request, MembershipPackage $membershipPackage)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'duration_days' => 'sometimes|required|integer|min:1',
            'visit_limit' => 'sometimes|required|integer|min:1',
        ]);

        $membershipPackage->update($validated);
        return response()->json($membershipPackage);
    }

    public function destroy(MembershipPackage $membershipPackage)
    {
        $membershipPackage->delete();
        return response()->json(null, 204);
    }
}
