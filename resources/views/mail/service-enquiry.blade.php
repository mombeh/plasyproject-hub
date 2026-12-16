New service enquiry from PlasyProject Hub

Name: {{ $enquiry->name }}
Email: {{ $enquiry->email }}
Phone: {{ $enquiry->phone ?? 'Not provided' }}
Organization: {{ $enquiry->organization ?? 'Not provided' }}
Preferred contact: {{ $enquiry->preferred_contact_method ?? 'Not specified' }}
Service: {{ $enquiry->service->title }}
Subject: {{ $enquiry->subject }}

Message:
{{ $enquiry->message }}
