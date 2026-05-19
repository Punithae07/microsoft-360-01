@include('partials.header')

<main class="py-12">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Admin Dashboard</h1>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="rounded bg-slate-800 text-white px-3 py-2">Logout</button>
      </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
      <div class="p-6 bg-white rounded shadow">
        <p class="text-sm text-slate-500">Total Leads</p>
        <p class="text-2xl font-bold">{{ number_format($totalLeads) }}</p>
      </div>
      <div class="p-6 bg-white rounded shadow">
        <p class="text-sm text-slate-500">Open Opportunities</p>
        <p class="text-2xl font-bold">{{ number_format($openOpportunities) }}</p>
      </div>
      <div class="p-6 bg-white rounded shadow">
        <p class="text-sm text-slate-500">Recent Contacts</p>
        <p class="text-2xl font-bold">{{ $recentContacts->count() }}</p>
      </div>
    </div>

    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Recent Contacts</h2>
      <table class="min-w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-3 py-2 text-left">Name</th>
            <th class="px-3 py-2 text-left">Email</th>
            <th class="px-3 py-2 text-left">Status</th>
            <th class="px-3 py-2 text-left">Created</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentContacts as $c)
            <tr class="border-t">
              <td class="px-3 py-2">{{ $c->name }}</td>
              <td class="px-3 py-2">{{ $c->email }}</td>
              <td class="px-3 py-2">{{ ucfirst($c->status) }}</td>
              <td class="px-3 py-2">{{ $c->created_at->diffForHumans() }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</main>

@include('partials.footer')
