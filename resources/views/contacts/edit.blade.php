@include('partials.header')

<main class="py-12">
  <div class="max-w-3xl mx-auto px-6">
    <h1 class="text-2xl font-bold mb-4">Edit Contact</h1>
    @if($errors->any())
      <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.contacts.update', $contact) }}">
      @csrf @method('PUT')
      <label class="block mb-3">Name<input name="name" value="{{ old('name', $contact->name) }}" class="w-full border px-3 py-2 rounded" required></label>
      <label class="block mb-3">Email<input name="email" value="{{ old('email', $contact->email) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Phone<input name="phone" value="{{ old('phone', $contact->phone) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Company<input name="company" value="{{ old('company', $contact->company) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Country<input name="country" value="{{ old('country', $contact->country) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Service Interest
        <select name="service_interest" class="w-full border px-3 py-2 rounded">
          <option value="">Select a service</option>
          <option value="Dynamics 365 Consulting" {{ old('service_interest', $contact->service_interest) == 'Dynamics 365 Consulting' ? 'selected' : '' }}>Dynamics 365 Consulting</option>
          <option value="Dynamics 365 Implementation" {{ old('service_interest', $contact->service_interest) == 'Dynamics 365 Implementation' ? 'selected' : '' }}>Dynamics 365 Implementation</option>
          <option value="CRM Customization" {{ old('service_interest', $contact->service_interest) == 'CRM Customization' ? 'selected' : '' }}>CRM Customization</option>
          <option value="Workflow Automation" {{ old('service_interest', $contact->service_interest) == 'Workflow Automation' ? 'selected' : '' }}>Workflow Automation</option>
          <option value="Power BI Reporting" {{ old('service_interest', $contact->service_interest) == 'Power BI Reporting' ? 'selected' : '' }}>Power BI Reporting</option>
          <option value="Dataverse Data Design" {{ old('service_interest', $contact->service_interest) == 'Dataverse Data Design' ? 'selected' : '' }}>Dataverse Data Design</option>
          <option value="Copilot Studio" {{ old('service_interest', $contact->service_interest) == 'Copilot Studio' ? 'selected' : '' }}>Copilot Studio</option>
          <option value="Integration / Migration" {{ old('service_interest', $contact->service_interest) == 'Integration / Migration' ? 'selected' : '' }}>Integration / Migration</option>
          <option value="Training and Support" {{ old('service_interest', $contact->service_interest) == 'Training and Support' ? 'selected' : '' }}>Training and Support</option>
          <option value="Not Sure Yet" {{ old('service_interest', $contact->service_interest) == 'Not Sure Yet' ? 'selected' : '' }}>Not Sure Yet</option>
        </select>
      </label>
      <label class="block mb-3">Source<input name="source" value="{{ old('source', $contact->source) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Status
        <select name="status" class="w-full border px-3 py-2 rounded">
          @foreach(['new','contacted','qualified','converted','lost'] as $s)
            <option value="{{ $s }}" {{ $contact->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </label>
      <label class="block mb-3">Notes<textarea name="notes" class="w-full border px-3 py-2 rounded">{{ old('notes', $contact->notes) }}</textarea></label>
      <div class="flex gap-3">
        <button class="rounded bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-4 py-2 text-white">Save</button>
        <a href="{{ route('admin.contacts.index') }}" class="rounded border px-4 py-2">Cancel</a>
      </div>
    </form>
  </div>
</main>

@include('partials.footer')
