<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactEnquiryRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;

class ContactEnquiryController extends Controller
{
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
