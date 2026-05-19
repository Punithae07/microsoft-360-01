@include('partials.header')

<main class="py-12">
  <div class="max-w-4xl mx-auto px-6">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">Contact Details</h1>
        <p class="text-sm text-slate-600">Review lead details and update status as needed.</p>
      </div>
      <a href="{{ route('admin.contacts.index') }}" class="rounded border px-4 py-2 text-slate-700">Back to contacts</a>
    </div>

    <div class="space-y-4 rounded-3xl bg-white p-8 shadow-lg">
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <p class="text-sm text-slate-500">Name</p>
          <p class="text-lg font-semibold">{{ $contact->name }}</p>
        </div>
        <div>
          <p class="text-sm text-slate-500">Email</p>
          <p class="text-lg font-semibold">{{ $contact->email ?? '—' }}</p>
        </div>
        <div>
          <p class="text-sm text-slate-500">Phone</p>
          <p class="text-lg font-semibold">{{ $contact->phone ?? '—' }}</p>
        </div>
        <div>
          <p class="text-sm text-slate-500">Status</p>
          <p class="text-lg font-semibold">{{ ucfirst($contact->status) }}</p>
        </div>
      </div>

      <div>
        <p class="text-sm text-slate-500">Source</p>
        <p class="text-lg font-semibold">{{ $contact->source ?? 'Not provided' }}</p>
      </div>
      <div>
        <p class="text-sm text-slate-500">Notes</p>
        <p class="whitespace-pre-line text-slate-700">{{ $contact->notes ?? 'No notes available.' }}</p>
      </div>
      <div>
        <p class="text-sm text-slate-500">Created</p>
        <p class="text-lg font-semibold">{{ $contact->created_at->format('F j, Y H:i') }}</p>
      </div>
    </div>
  </div>
</main>

@include('partials.footer')
