<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateServiceEnquiryRequest;
use App\Models\ServiceEnquiry;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ServiceEnquiryController extends Controller
{
    public function index(): RedirectResponse|Response
    {
        $enquiries = ServiceEnquiry::query()
            ->with('service:id,title,slug')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/ServiceEnquiries/Index', [
            'enquiries' => $enquiries,
        ]);
    }

    public function show(ServiceEnquiry $serviceEnquiry): Response
    {
        $serviceEnquiry->load('service:id,title,slug');

        return Inertia::render('Admin/ServiceEnquiries/Show', [
            'enquiry' => $serviceEnquiry,
        ]);
    }

    public function update(
        UpdateServiceEnquiryRequest $request,
        ServiceEnquiry $serviceEnquiry
    ): RedirectResponse {
        $serviceEnquiry->update($request->validated());

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(ServiceEnquiry $serviceEnquiry): RedirectResponse
    {
        $serviceEnquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
