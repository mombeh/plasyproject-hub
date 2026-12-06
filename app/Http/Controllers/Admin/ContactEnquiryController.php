<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactEnquiryRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactEnquiryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', Rule::in(ContactEnquiry::STATUSES)],
        ]);

        $query = ContactEnquiry::query()->latest();

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return response()->json($query->paginate(20));
    }

    public function show(ContactEnquiry $contactEnquiry): JsonResponse
    {
        return response()->json([
            'enquiry' => $contactEnquiry,
        ]);
    }

    public function update(UpdateContactEnquiryRequest $request, ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $contactEnquiry->update($request->validated());

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $contactEnquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
