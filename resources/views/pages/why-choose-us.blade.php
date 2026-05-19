@include('partials.header')

<main>
  <section class="soft-gradient-section relative overflow-hidden pt-32 pb-20">
    <div class="hero-grid absolute inset-0"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center" data-aos="fade-up">
      <div class="eyebrow-pill mb-6">
        <span class="material-symbols-outlined text-sm text-violet-700">award</span>
        <span class="text-label-md font-semibold text-slate-700">Why Choose Us</span>
      </div>
      <h1 class="font-display-xl text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 mb-6">Why Choose <span class="gradient-text">Boscosoft</span></h1>
      <p class="text-xl text-slate-600 leading-relaxed max-w-3xl mx-auto">We bring Microsoft partner experience, practical CRM design, and execution discipline to Dynamics 365 projects.</p>
    </div>
  </section>

  <section class="py-20 bg-white relative z-10">
    <div class="max-w-7xl mx-auto px-6 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-[32px] bg-violet-50 p-8 shadow-lg border border-violet-100" data-aos="fade-up">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Microsoft Partner</h2>
        <p class="text-slate-600 leading-relaxed">Official Dynamics 365 partner experience for CRM, Power Platform, and integration solutions.</p>
      </div>
      <div class="rounded-[32px] bg-sky-50 p-8 shadow-lg border border-sky-100" data-aos="fade-up" data-aos-delay="100">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Business-first Delivery</h2>
        <p class="text-slate-600 leading-relaxed">We design solutions around real users, business processes, and measurable outcomes.</p>
      </div>
      <div class="rounded-[32px] bg-emerald-50 p-8 shadow-lg border border-emerald-100" data-aos="fade-up" data-aos-delay="200">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Support & Adoption</h2>
        <p class="text-slate-600 leading-relaxed">Training, go-live support, and adoption help keep your Dynamics project successful beyond launch.</p>
      </div>
      <div class="rounded-[32px] bg-fuchsia-50 p-8 shadow-lg border border-fuchsia-100" data-aos="fade-up" data-aos-delay="300">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Practical Solutions</h2>
        <p class="text-slate-600 leading-relaxed">We build Dynamics 365 solutions that are usable, maintainable, and aligned with real business workflows.</p>
      </div>
      <div class="rounded-[32px] bg-amber-50 p-8 shadow-lg border border-amber-100" data-aos="fade-up" data-aos-delay="400">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Data-first Design</h2>
        <p class="text-slate-600 leading-relaxed">We focus on clean data models, reporting readiness, and secure Dataverse design.</p>
      </div>
      <div class="rounded-[32px] bg-slate-50 p-8 shadow-lg border border-slate-100" data-aos="fade-up" data-aos-delay="500">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">Measured Outcomes</h2>
        <p class="text-slate-600 leading-relaxed">We help organizations improve visibility, reduce manual effort, and gain measurable value from Dynamics 365.</p>
      </div>
    </div>
  </section>
</main>

@include('partials.footer')
