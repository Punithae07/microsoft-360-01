<p>New contact submitted:</p>
<ul>
  <li><strong>Name:</strong> {{ $contact->name }}</li>
  <li><strong>Email:</strong> {{ $contact->email ?? '-' }}</li>
  <li><strong>Phone:</strong> {{ $contact->phone ?? '-' }}</li>
  <li><strong>Source:</strong> {{ $contact->source ?? '-' }}</li>
  <li><strong>Status:</strong> {{ ucfirst($contact->status) }}</li>
  <li><strong>Notes:</strong> {{ $contact->notes ?? '-' }}</li>
  <li><strong>Submitted:</strong> {{ $contact->created_at->toDayDateTimeString() }}</li>
</ul>
