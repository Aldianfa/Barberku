<?php

namespace App\Http\Controllers;

use App\Models\CustomerMembership;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\MembershipStatus;

class CustomerMembershipController extends Controller
{
    public function index()
    {
        return response()->json(CustomerMembership::with('customer', 'membershipPackage')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'membership_package_id' => 'required|exists:membership_packages,id',
            'purchase_date' => 'required|date',
            'expired_date' => 'required|date|after_or_equal:purchase_date',
            'remaining_visit' => 'required|integer|min:0',
            'status' => ['required', new Enum(MembershipStatus::class)],
        ]);

        $membership = CustomerMembership::create($validated);
        return response()->json($membership, 201);
    }

    public function show(CustomerMembership $customerMembership)
    {
        return response()->json($customerMembership->load('customer', 'membershipPackage'));
    }

    public function update(Request $request, CustomerMembership $customerMembership)
    {
        $validated = $request->validate([
            'customer_id' => 'sometimes|required|exists:customers,id',
            'membership_package_id' => 'sometimes|required|exists:membership_packages,id',
            'purchase_date' => 'sometimes|required|date',
            'expired_date' => 'sometimes|required|date|after_or_equal:purchase_date',
            'remaining_visit' => 'sometimes|required|integer|min:0',
            'status' => ['sometimes', 'required', new Enum(MembershipStatus::class)],
        ]);

        $customerMembership->update($validated);
        return response()->json($customerMembership);
    }

    public function destroy(CustomerMembership $customerMembership)
    {
        $customerMembership->delete();
        return response()->json(null, 204);
    }
}
