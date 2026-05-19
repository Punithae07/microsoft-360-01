@include('partials.header')

<main>
  <section class="soft-gradient-section relative overflow-hidden pt-32 pb-20">
    <div class="hero-grid absolute inset-0"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center" data-aos="fade-up">
      <div class="eyebrow-pill mb-6">
        <span class="material-symbols-outlined text-sm text-violet-700">work</span>
        <span class="text-label-md font-semibold text-slate-700">Case Studies</span>
      </div>
      <h1 class="font-display-xl text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 mb-6">Our Dynamics 365 <span class="gradient-text">Experience</span></h1>
      <p class="text-xl text-slate-600 leading-relaxed max-w-3xl mx-auto">Boscosoft brings hands-on experience in designing Dynamics 365 solutions for structured CRM processes, service operations, automation, dashboards, and training-oriented delivery.</p>
    </div>
  </section>

  <section class="py-20 bg-white relative z-10">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
      <div class="group rounded-[32px] overflow-hidden bg-white shadow-xl transition hover:shadow-2xl" data-aos="fade-up">
        <div class="grid gap-0 lg:grid-cols-2">
          <div class="relative h-80 lg:h-auto overflow-hidden">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" alt="Opportunity Management Dashboard" class="absolute inset-0 h-full w-full object-cover" />
          </div>
          <div class="p-10 lg:p-16 bg-gradient-to-br from-violet-50 to-white">
            <span class="mb-6 inline-flex items-center gap-3 rounded-full bg-violet-100 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-violet-700">Opportunity Management</span>
            <h2 class="text-3xl font-bold text-slate-900 mb-6">Dynamics 365 CRM for Opportunity Management</h2>
            <p class="text-slate-600 text-lg leading-relaxed mb-8">We have worked on Dynamics 365 CRM process design focused on opportunity lifecycle management, stage tracking, revenue visibility, activity management, dashboards, and user process standardization.</p>
            <ul class="space-y-3 text-slate-700 font-medium">
              <li class="flex items-center gap-3"><i class="fa-solid fa-check-circle text-violet-600"></i> Opportunity lifecycle management</li>
              <li class="flex items-center gap-3"><i class="fa-solid fa-check-circle text-violet-600"></i> Stage and revenue tracking</li>
              <li class="flex items-center gap-3"><i class="fa-solid fa-check-circle text-violet-600"></i> Dashboards and reporting</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="group rounded-[32px] overflow-hidden bg-white shadow-xl transition hover:shadow-2xl" data-aos="fade-up">
        <div class="grid gap-0 lg:grid-cols-2">
          <div class="p-10 lg:p-16 bg-gradient-to-br from-sky-50 to-white order-2 lg:order-1">
            <span class="mb-6 inline-flex items-center gap-3 rounded-full bg-sky-100 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-sky-700">Contact Center</span>
            <h2 class="text-3xl font-bold text-slate-900 mb-6">Dynamics 365 Contact Center & Omnichannel Solutions</h2>
            <p class="text-slate-600 text-lg leading-relaxed mb-8">Boscosoft has documented a Dynamics 365-based contact center implementation approach involving Omnichannel, Dataverse, Power Automate, Power BI, Microsoft Teams, and routing logic.</p>
            <div class="flex flex-wrap gap-2 mb-8">
              <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-sm text-slate-600">Power Automate</span>
              <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-sm text-slate-600">Microsoft Teams</span>
              <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-sm text-slate-600">Azure Communication</span>
              <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-sm text-slate-600">Routing Logic</span>
            </div>
            <button class="rounded-full bg-sky-600 px-6 py-3 text-white font-semibold shadow-lg shadow-sky-600/30 hover:bg-sky-700">Read Full Story</button>
          </div>
          <div class="relative h-80 lg:h-auto overflow-hidden order-1 lg:order-2">
            <img src="https://images.unsplash.com/photo-1556740714-a8395b3bf30f?auto=format&fit=crop&w=1200&q=80" alt="Contact Center Agent" class="absolute inset-0 h-full w-full object-cover" />
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

@include('partials.footer')
