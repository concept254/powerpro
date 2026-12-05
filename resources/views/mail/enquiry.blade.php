<h2>{{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? 'Enquiry' }}: {{ $enquiry->reference }}</h2>
<p><strong>Name:</strong> {{ $enquiry->name }}<br>
<strong>Phone:</strong> {{ $enquiry->phone }}<br>
<strong>Email:</strong> {{ $enquiry->email }}<br>
<strong>Company:</strong> {{ $enquiry->company }}<br>
<strong>Area:</strong> {{ $enquiry->location }}<br>
<strong>Subject:</strong> {{ $enquiry->subject }}</p>
<p>{!! nl2br(e($enquiry->message)) !!}</p>
<ul>
    @foreach ($enquiry->items as $item)
        <li>{{ $item->qty }} x {{ $item->name }}</li>
    @endforeach
</ul>
<p><a href="{{ route('admin.enquiries.show', $enquiry->id) }}">Open in admin</a></p>
