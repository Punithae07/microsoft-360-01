@include('partials.header')

<main class="py-12">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Contacts / Leads</h1>
      <a href="{{ route('admin.contacts.create') }}" class="rounded bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-4 py-2 text-white">New Contact</a>
    </div>

    @if(session('success'))
      <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded shadow overflow-hidden">
      <table class="min-w-full table-auto">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-4 py-3 text-left">Name</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-left">Phone</th>
            <th class="px-4 py-3 text-left">Status</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $c)
            <tr class="border-t">
              <td class="px-4 py-3">{{ $c->name }}</td>
              <td class="px-4 py-3">{{ $c->email }}</td>
              <td class="px-4 py-3">{{ $c->phone }}</td>
              <td class="px-4 py-3">{{ ucfirst($c->status) }}</td>
              <td class="px-4 py-3 text-right">
                <a href="{{ route('admin.contacts.edit', $c) }}" class="text-blue-600 mr-3">Edit</a>
                <form action="{{ route('admin.contacts.destroy', $c) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="text-red-600" onclick="return confirm('Delete this contact?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $contacts->links() }}
    </div>
  </div>
</main>

@include('partials.footer')
