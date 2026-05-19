@include('partials.header')

<main>
  <section class="soft-gradient-section relative overflow-hidden pt-32 pb-20">
    <div class="hero-grid absolute inset-0"></div>
    <div class="absolute left-1/2 top-28 h-72 w-72 -translate-x-1/2 rounded-full bg-violet-300/30 blur-3xl"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-8 text-center" data-aos="fade-up">
      <div class="eyebrow-pill mb-6">
        <span class="material-symbols-outlined text-sm text-violet-700">forum</span>
        <span class="text-label-md font-semibold text-slate-700">Get in Touch</span>
      </div>
      <h1 class="font-display-xl text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 mb-6">Let's Build Your <span class="gradient-text">Dynamics 365</span> Success Story</h1>
      <p class="text-xl text-slate-600 leading-relaxed max-w-2xl mx-auto">Talk to Boscosoft Dynamics 365 experts about CRM implementation, customization, automation, reporting, integration, and long-term support.</p>
    </div>
  </section>

  <section class="py-20 bg-white relative z-10">
    <div class="max-w-7xl mx-auto px-8">
      <div class="grid lg:grid-cols-2 gap-16">
        <div data-aos="fade-right">
          <h2 class="text-3xl font-bold text-slate-900 mb-6">Ready to Start or Improve Your Dynamics 365 Journey?</h2>
          <p class="text-lg text-slate-600 leading-relaxed mb-6">Whether you are planning a new Dynamics 365 CRM implementation, improving an existing system, replacing disconnected tools, automating manual processes, building dashboards, or exploring AI-assisted customer experiences, Boscosoft Technologies is ready to help.</p>
          <p class="text-lg text-slate-600 leading-relaxed mb-10">Our team will understand your goals, review your current challenges, and guide you toward the right Dynamics 365 solution for your business.</p>

          <h3 class="text-2xl font-bold text-slate-900 mb-6">How Can We Help?</h3>
          <p class="font-semibold text-slate-700 mb-4">You can contact us for:</p>
          <ul class="space-y-4 mb-12">
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">New Microsoft Dynamics 365 CRM implementation</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">CRM strategy and consulting</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Sales and service process optimization</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Dynamics 365 customization and configuration</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Workflow automation with Power Automate</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Power BI dashboards and reporting</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Dataverse data architecture and governance</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Copilot Studio and AI-assisted experiences</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">Integration and migration</span></li>
            <li class="flex items-start gap-4"><div class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"><i class="fa-solid fa-check text-xs"></i></div><span class="text-slate-700 font-medium">User training and post-go-live support</span></li>
          </ul>

          <div class="glass-card rounded-[24px] p-8 border-none bg-gradient-to-br from-slate-50 to-white shadow-lg bg-slate-50">
            <h3 class="font-bold text-slate-900 mb-4">Direct Contact</h3>
            <div class="space-y-3 text-slate-600">
              <p class="flex items-center gap-3"><i class="fa-solid fa-envelope text-violet-600"></i> info@Boscosofttech.com</p>
              <p class="flex items-center gap-3"><i class="fa-solid fa-phone text-violet-600"></i> +91 98765 43210</p>
            </div>
          </div>
        </div>

        <div data-aos="fade-left">
          <div class="glass-card rounded-[32px] p-8 lg:p-12 shadow-xl border border-slate-200 bg-white">
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Book a Consultation</h2>
            <p class="text-slate-600 text-sm mb-8">Share a few details about your Dynamics 365 requirement. Our team will get in touch to understand your needs and recommend the next best step.</p>

            @if(session('success'))
              <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
              <div class="mb-6 rounded-xl bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
              @csrf
              <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700" for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="John Doe" />
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-slate-700" for="email">Business Email</label>
                  <input id="email" type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="john@company.com" />
                </div>
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-slate-700" for="phone">Phone Number</label>
                  <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="+1 (555) 000-0000" />
                </div>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-slate-700" for="company">Company Name</label>
                  <input id="company" type="text" name="company" value="{{ old('company') }}" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="Acme Corp" />
                </div>
                <div class="space-y-2">
                  <label class="text-sm font-semibold text-slate-700" for="country">Country / Region</label>
                  <input id="country" type="text" name="country" value="{{ old('country') }}" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="United States" />
                </div>
              </div>
              <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700" for="service_interest">Service Interest</label>
                <select id="service_interest" name="service_interest" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3">
                  <option value="">Select a service</option>
                  <option value="Dynamics 365 Consulting" {{ old('service_interest') == 'Dynamics 365 Consulting' ? 'selected' : '' }}>Dynamics 365 Consulting</option>
                  <option value="Dynamics 365 Implementation" {{ old('service_interest') == 'Dynamics 365 Implementation' ? 'selected' : '' }}>Dynamics 365 Implementation</option>
                  <option value="CRM Customization" {{ old('service_interest') == 'CRM Customization' ? 'selected' : '' }}>CRM Customization</option>
                  <option value="Workflow Automation" {{ old('service_interest') == 'Workflow Automation' ? 'selected' : '' }}>Workflow Automation</option>
                  <option value="Power BI Reporting" {{ old('service_interest') == 'Power BI Reporting' ? 'selected' : '' }}>Power BI Reporting</option>
                  <option value="Dataverse Data Design" {{ old('service_interest') == 'Dataverse Data Design' ? 'selected' : '' }}>Dataverse Data Design</option>
                  <option value="Copilot Studio" {{ old('service_interest') == 'Copilot Studio' ? 'selected' : '' }}>Copilot Studio</option>
                  <option value="Integration / Migration" {{ old('service_interest') == 'Integration / Migration' ? 'selected' : '' }}>Integration / Migration</option>
                  <option value="Training and Support" {{ old('service_interest') == 'Training and Support' ? 'selected' : '' }}>Training and Support</option>
                  <option value="Not Sure Yet" {{ old('service_interest') == 'Not Sure Yet' ? 'selected' : '' }}>Not Sure Yet</option>
                </select>
              </div>
              <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700" for="notes">Brief Requirement / Message</label>
                <textarea id="notes" name="notes" rows="4" class="w-full rounded-xl border-slate-200 focus:border-violet-600 focus:ring-violet-600 bg-slate-50/50 px-4 py-3" placeholder="Tell us a little about your project...">{{ old('notes') }}</textarea>
              </div>
              <button type="submit" class="w-full rounded-full bg-violet-600 px-6 py-4 font-bold text-white shadow-lg shadow-violet-600/30 transition-all hover:bg-violet-700 hover:-translate-y-0.5 mt-4">Submit Your Requirement</button>
              <p class="text-xs text-slate-500 text-center mt-4"><i class="fa-solid fa-lock text-slate-400 mr-1"></i> We respect your privacy. Your information will be used only to respond to your enquiry.</p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-24 bg-gradient-to-br from-violet-900 to-slate-900 relative overflow-hidden text-center">
    <div class="absolute inset-0 bg-[url('{{ asset('assets/dash01.jpg') }}')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-8" data-aos="fade-up">
      <h2 class="font-display-xl text-3xl md:text-5xl font-bold text-white mb-6">Build a CRM Platform That Works for Your Business</h2>
      <p class="text-xl text-violet-100 mb-10 max-w-2xl mx-auto">With Boscosoft as your Dynamics 365 partner, you can move from scattered processes to a connected, automated, and insight-driven Microsoft CRM platform.</p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ route('page','contact') }}" class="rounded-full bg-white px-8 py-4 font-bold text-violet-900 shadow-lg transition hover:-translate-y-1 hover:shadow-xl w-full sm:w-auto">Get in Touch</a>
        <a href="{{ route('page','contact') }}" class="rounded-full border border-violet-200/30 bg-violet-800/30 px-8 py-4 font-bold text-white backdrop-blur-sm transition hover:bg-violet-800/50 w-full sm:w-auto">Book a Consultation</a>
      </div>
    </div>
  </section>
</main>

@include('partials.footer')
