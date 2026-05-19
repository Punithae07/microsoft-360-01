@include('partials.header')

<main class="min-h-screen bg-slate-50 pt-24">
  <section class="max-w-6xl mx-auto px-6 py-16 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-center">
      <div class="space-y-6">
        <span class="eyebrow-pill inline-flex items-center gap-2 px-4 py-2 rounded-full bg-violet-100 text-violet-700 text-sm font-semibold">
          <i class="fa-solid fa-lock"></i>
          Secure Admin Access
        </span>
        <h1 class="text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">
          Admin Login
        </h1>
        <p class="max-w-2xl text-lg leading-8 text-slate-600">
          Sign in to manage contacts, view dashboard analytics, and access the Boscosoft admin portal.
          Use the credentials provided by your team or the seeded admin account below.
        </p>
        <div class="rounded-3xl border border-slate-200 bg-white/90 p-8 shadow-xl">
          <p class="text-sm text-slate-500">Use this default admin login if no custom account has been configured:</p>
          <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl bg-violet-50 p-4">
              <p class="text-sm text-slate-500">Email</p>
              <p class="text-base font-semibold text-slate-900">admin@example.com</p>
            </div>
            <div class="rounded-2xl bg-sky-50 p-4">
              <p class="text-sm text-slate-500">Password</p>
              <p class="text-base font-semibold text-slate-900">secret</p>
            </div>
          </div>
        </div>
      </div>

      <div class="rounded-[32px] bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-gradient-to-br from-violet-700 to-sky-600 px-8 py-10 text-white">
          <h2 class="text-2xl font-bold">Welcome Back</h2>
          <p class="mt-4 text-slate-200">Enter your email and password to access the admin dashboard and manage contacts.</p>
        </div>
        <div class="p-8">
          @if($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
              {{ $errors->first() }}
            </div>
          @endif
          <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
            @csrf
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Email</span>
              <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100" />
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-slate-700">Password</span>
              <input type="password" name="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100" />
            </label>
            <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-violet-700 to-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition hover:opacity-95">Sign In</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

@include('partials.footer')
