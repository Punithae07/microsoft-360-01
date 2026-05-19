<!doctype html>

<html class="light" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Boscosoft Technologies | Dynamics 365 CRM Solutions</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "on-secondary-fixed": "#1c1b22",
              "outline-variant": "#cac4d4",
              "surface-container": "#f4eaff",
              "on-background": "#1e182b",
              "surface-container-low": "#f9f1ff",
              "on-primary": "#ffffff",
              "primary-container": "#311081",
              "on-surface": "#1e182b",
              "on-tertiary": "#ffffff",
              "primary-fixed": "#e7deff",
              "tertiary-fixed-dim": "#c0c1ff",
              "secondary-container": "#e0dbe6",
              "on-tertiary-fixed-variant": "#2f2ebe",
              "surface-variant": "#e9def9",
              primary: "#1b0057",
              "secondary-fixed-dim": "#c9c5cf",
              "on-tertiary-fixed": "#07006c",
              "primary-fixed-dim": "#ccbeff",
              "error-container": "#ffdad6",
              "on-secondary": "#ffffff",
              "on-error-container": "#93000a",
              "on-tertiary-container": "#8488ff",
              surface: "#fef7ff",
              "on-secondary-container": "#625f69",
              "surface-tint": "#644cb5",
              "surface-container-high": "#efe3ff",
              tertiary: "#050063",
              "on-surface-variant": "#484552",
              secondary: "#5f5d66",
              "inverse-surface": "#342d41",
              "surface-bright": "#fef7ff",
              "surface-container-lowest": "#ffffff",
              "on-primary-container": "#9b84f0",
              "surface-dim": "#e0d5f0",
              error: "#ba1a1a",
              "secondary-fixed": "#e5e1eb",
              "on-secondary-fixed-variant": "#48464e",
              "tertiary-fixed": "#e1e0ff",
              "inverse-primary": "#ccbeff",
              "on-primary-fixed": "#1f0060",
              "inverse-on-surface": "#f6edff",
              outline: "#797583",
              "tertiary-container": "#0f009f",
              "on-error": "#ffffff",
              "on-primary-fixed-variant": "#4c339c",
              background: "#fef7ff",
              "surface-container-highest": "#e9def9",
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px",
            },
            spacing: {
              "margin-desktop": "48px",
              "stack-xs": "4px",
              "margin-mobile": "16px",
              "stack-xl": "64px",
              unit: "8px",
              gutter: "24px",
              "stack-md": "16px",
              "container-max": "1280px",
            },
            fontFamily: {
              "body-lg": ["Inter"],
              caption: ["Inter"],
              "body-md": ["Inter"],
              "label-md": ["Inter"],
              "headline-lg": ["Manrope"],
              "headline-md": ["Manrope"],
              "display-xl": ["Manrope"],
              manrope: ["Manrope"],
            },
            fontSize: {
              "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
              caption: ["12px", { lineHeight: "16px", fontWeight: "500" }],
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              "label-md": [
                "14px",
                {
                  lineHeight: "20px",
                  letterSpacing: "0.02em",
                  fontWeight: "600",
                },
              ],
              "headline-lg": [
                "40px",
                {
                  lineHeight: "48px",
                  letterSpacing: "-0.01em",
                  fontWeight: "700",
                },
              ],
              "headline-md": [
                "32px",
                { lineHeight: "40px", fontWeight: "600" },
              ],
              "display-xl": [
                "64px",
                {
                  lineHeight: "72px",
                  letterSpacing: "-0.02em",
                  fontWeight: "800",
                },
              ],
            },
          },
        },
      };
    </script>
    <style>
      /* (styles omitted for brevity in this scaffold) */
    </style>
  </head>

  <body
    class="soft-gradient-section font-body-md text-on-background selection:bg-primary-fixed selection:text-primary"
  >
    <!-- TopNavBar -->
    <nav id="site-nav" class="fixed top-0 left-0 right-0 z-50 px-4 pt-6">
      <div class="glass-nav mx-auto flex min-h-16 w-full max-w-6xl items-center justify-between gap-4 rounded-full px-4 py-3 lg:px-5">
        <a class="flex items-center gap-3 rounded-full pr-2" href="{{ route('home') }}" aria-label="Boscosoft home">
          <div class="flex items-center justify-center rounded-xl bg-white px-3 py-1.5 shadow-sm">
            <img class="h-8 w-auto object-contain mix-blend-multiply" src="{{ asset('assets/bosco-logo.png') }}" alt="Boscosoft logo" />
          </div>
        </a>
        <div class="hidden items-center gap-2 lg:flex">
          <a class="rounded-full px-4 py-2 font-manrope text-sm font-semibold tracking-tight text-slate-700 transition-all hover:bg-white/70 hover:text-violet-800" href="{{ route('home') }}">Home</a>
          <a class="rounded-full px-4 py-2 font-manrope text-sm font-semibold tracking-tight text-slate-700 transition-all hover:bg-white/70 hover:text-violet-800" href="{{ route('page','about') }}">About Us</a>
          <a class="rounded-full px-4 py-2 font-manrope text-sm font-semibold tracking-tight text-slate-700 transition-all hover:bg-white/70 hover:text-violet-800" href="{{ route('page','services') }}">Services</a>
          <a class="rounded-full px-4 py-2 font-manrope text-sm font-semibold tracking-tight text-slate-700 transition-all hover:bg-white/70 hover:text-violet-800" href="{{ route('page','industries') }}">Industries</a>
          <a class="rounded-full px-4 py-2 font-manrope text-sm font-semibold tracking-tight text-slate-700 transition-all hover:bg-white/70 hover:text-violet-800" href="{{ route('page','contact') }}">Contact</a>
        </div>

        <a class="hidden rounded-full bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-6 py-3 font-manrope text-sm font-bold tracking-tight text-white shadow-lg shadow-violet-900/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl active:scale-95 lg:inline-flex" href="{{ route('page','contact') }}">Book a Consultation</a>
        <button id="nav-toggle" class="lg:hidden flex h-11 w-11 items-center justify-center rounded-full bg-white/70 text-slate-800 shadow-md transition hover:bg-white" aria-label="Open navigation menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </nav>

    <div id="mobile-menu" class="fixed inset-0 z-[60] hidden">
      <div id="mobile-backdrop" class="absolute inset-0 bg-slate-900/30 backdrop-blur-sm"></div>
      <div class="relative mx-4 mt-24 rounded-3xl glass-mega-menu p-6">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3 text-lg font-bold text-slate-900">
            <img class="h-9 w-9 rounded-full bg-white object-contain p-1" src="{{ asset('assets/bosco-logo.png') }}" alt="Boscosoft logo" />
            Boscosoft
          </div>
          <button id="mobile-close" class="p-3 rounded-full bg-blue-100 text-blue-600" type="button">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <nav class="max-h-[calc(100vh-150px)] space-y-3 overflow-y-auto pr-1">
          <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('home') }}">Home</a>
          <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('page','about') }}">About Us</a>
          <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('page','services') }}">Services</a>
          <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('page','industries') }}">Industries</a>
          <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('page','contact') }}">Contact</a>
          @auth
            @if(auth()->user()->is_admin)
              <a class="block text-base font-semibold text-slate-900 hover:text-violet-700" href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
              @csrf
              <button class="w-full text-left text-base font-semibold text-slate-900 hover:text-violet-700">Logout</button>
            </form>
          @endauth
          <a class="mt-3 block w-full rounded-full bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-6 py-3 text-center font-manrope text-sm font-bold tracking-tight text-white shadow-lg shadow-violet-900/25" href="{{ route('page','contact') }}">Book a Consultation</a>
        </nav>
      </div>
    </div>
