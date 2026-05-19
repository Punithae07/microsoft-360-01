@include('partials.header')

<main>
  <section class="soft-gradient-section relative overflow-hidden pt-32 pb-20">
    <div class="hero-grid absolute inset-0"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center" data-aos="fade-up">
      <div class="eyebrow-pill mb-6">
        <span class="material-symbols-outlined text-sm text-violet-700">suitcase</span>
        <span class="text-label-md font-semibold text-slate-700">Solutions</span>
      </div>
      <h1 class="font-display-xl text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 mb-6">Dynamics 365 CRM Solutions Designed for <span class="gradient-text">Business Outcomes</span></h1>
      <p class="text-xl text-slate-600 leading-relaxed max-w-3xl mx-auto">Boscosoft builds Dynamics 365 solutions for sales, service, marketing, operations, and reporting.</p>
    </div>
  </section>

  <section class="py-20 bg-white relative z-10">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid gap-8 lg:grid-cols-2">
        <div class="glass-card rounded-[32px] p-8 bg-violet-50 border border-violet-100 shadow-xl" data-aos="fade-up">
          <h2 class="text-2xl font-bold text-slate-900 mb-4">Sales CRM</h2>
          <p class="text-slate-600 leading-relaxed mb-6">Manage pipelines, opportunities, quotes, and forecasts with connected Dynamics 365 Sales.</p>
          <ul class="space-y-3 text-slate-600">
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-violet-600"></i> Opportunity management</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-violet-600"></i> Pipeline visibility</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-violet-600"></i> Forecasting and reporting</li>
          </ul>
        </div>

        <div class="glass-card rounded-[32px] p-8 bg-sky-50 border border-sky-100 shadow-xl" data-aos="fade-up" data-aos-delay="100">
          <h2 class="text-2xl font-bold text-slate-900 mb-4">Customer Service</h2>
          <p class="text-slate-600 leading-relaxed mb-6">Support customers with case management, service scheduling, knowledge, and omni-channel engagement.</p>
          <ul class="space-y-3 text-slate-600">
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-sky-600"></i> Case tracking</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-sky-600"></i> SLA management</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-sky-600"></i> Self-service experiences</li>
          </ul>
        </div>

        <div class="glass-card rounded-[32px] p-8 bg-emerald-50 border border-emerald-100 shadow-xl" data-aos="fade-up">
          <h2 class="text-2xl font-bold text-slate-900 mb-4">Field Service</h2>
          <p class="text-slate-600 leading-relaxed mb-6">Coordinate field teams, work orders, scheduling, and asset management with Dynamics 365 Field Service.</p>
          <ul class="space-y-3 text-slate-600">
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-emerald-600"></i> Work order management</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-emerald-600"></i> Resource scheduling</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-emerald-600"></i> Mobile field execution</li>
          </ul>
        </div>

        <div class="glass-card rounded-[32px] p-8 bg-fuchsia-50 border border-fuchsia-100 shadow-xl" data-aos="fade-up" data-aos-delay="100">
          <h2 class="text-2xl font-bold text-slate-900 mb-4">Power Platform</h2>
          <p class="text-slate-600 leading-relaxed mb-6">Extend Dynamics with Power Apps, Power Automate, Power BI and Copilot Studio for automation and insights.</p>
          <ul class="space-y-3 text-slate-600">
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-fuchsia-600"></i> Custom business apps</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-fuchsia-600"></i> Automated workflows</li>
            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-fuchsia-600"></i> Insightful dashboards</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</main>

@include('partials.footer')
