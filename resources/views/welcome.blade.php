<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Refl') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            :root {
                --brand-lime: #D9FF00;
                --brand-dark: #0F172A;
            }
            body { font-family: 'Inter', sans-serif; }
            .text-balance { text-wrap: balance; }
        </style>
    </head>
   <body class="bg-white text-slate-800 antialiased">

  <!-- ====================================== -->
  <!-- NAVBAR -->
  <!-- ====================================== -->
  <!-- ====================================== -->
  <!-- NAVBAR (Pill Style) -->
  <!-- ====================================== -->
  <header class="fixed top-6 left-0 right-0 z-50 flex justify-center px-4">
    <nav class="flex items-center gap-6 px-6 py-3 bg-white/70 backdrop-blur-md border border-slate-200/50 shadow-xl shadow-slate-200/20 rounded-full max-w-fit transition-all hover:border-slate-300">
      <a href="#" class="flex items-center gap-2 group">
        <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center transition-transform group-hover:scale-105">
            <span class="text-white font-black text-xs">R</span>
        </div>
        <span class="text-slate-900 font-bold tracking-tight">Refl</span>
      </a>
      
      <div class="hidden md:flex items-center gap-6 border-l border-slate-200 pl-6">
        <a href="#features" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Características</a>
        <a href="#use-cases" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Casos de Uso</a>
        <a href="#pricing" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Precios</a>
      </div>

      <div class="flex items-center gap-3 border-l border-slate-200 pl-6">
        <a href="login" class="hidden sm:block text-sm font-semibold text-slate-900 hover:opacity-70 transition-opacity">Login</a>
        <a href="register" class="px-5 py-2 bg-slate-900 text-white text-sm font-semibold rounded-full hover:bg-slate-800 transition-all hover:shadow-lg hover:-translate-y-0.5 active:scale-95">
          Empezar <span class="hidden sm:inline">Gratis</span>
        </a>
      </div>
    </nav>
  </header>


  <!-- ====================================== -->
  <!-- HERO SECTION -->
  <!-- ====================================== -->
  <!-- ====================================== -->
  <!-- HERO SECTION (Centered Impact) -->
  <!-- ====================================== -->
  <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden bg-white">
    <!-- Grid Background -->
    <div class="absolute inset-0 z-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
    
    <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
      <!-- Badge -->
      <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-100 border border-slate-200 rounded-full mb-8 animate-fade-in text-[10px] sm:text-xs">
        <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span class="font-bold text-slate-600 uppercase tracking-widest">Programa de Afiliados Premium</span>
      </div>

      <!-- Headline -->
      <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8 pb-1">
        Monetiza tu audiencia con <br class="hidden md:block"> 
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-900 to-slate-600 italic">ingresos recurrentes</span>.
      </h1>

      <!-- Subheadline -->
      <p class="max-w-2xl mx-auto text-lg md:text-xl text-slate-500 mb-10 leading-relaxed text-balance">
        Únete a nuestro programa de partners y obtén comisiones de por vida por cada cliente que refieras. Tracking preciso y pagos puntuales garantizados.
      </p>

      <!-- CTA Buttons -->
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
        <a href="register" class="w-full sm:w-auto px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-slate-800 transition-all shadow-2xl shadow-slate-200 hover:-translate-y-1">
          Solicitar Acceso
        </a>
        <a href="#how-it-works" class="w-full sm:w-auto px-8 py-4 bg-white text-slate-900 font-bold rounded-2xl hover:bg-slate-50 transition-all border border-slate-200 shadow-sm hover:-translate-y-1 flex items-center justify-center gap-2">
          Ver Detalles del Programa
        </a>
      </div>

      <!-- Feature Icons Bar -->
      <div class="flex flex-wrap items-center justify-center gap-6 pt-10 border-t border-slate-100">
        <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Soporte Dedicado
        </div>
        <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Pagos Net-15
        </div>
        <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Tracking Avanzado
        </div>
      </div>
    </div>
  </section>


  <!-- ====================================== -->
  <!-- FEATURES SECTION -->
  <!-- ====================================== -->
  <section id="features" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Section Header -->
      <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-slate-900 mb-4">
          ¿Por Qué Unirte a Nuestro Programa?
        </h2>
        <p class="text-lg text-slate-600 max-w-2xl mx-auto">
          Ofrecemos las mejores condiciones del mercado para que puedas maximizar tus ingresos
        </p>
      </div>

      <!-- Features Grid -->
      <div class="grid md:grid-cols-3 gap-8 lg:gap-10">

        <!-- Feature 1 -->
        <article class="group bg-white p-8 rounded-2xl border-2 border-slate-100 hover:border-blue-200 hover:shadow-xl transition-all duration-300">
          <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Ingresos Recurrentes</h3>
          <p class="text-slate-600 leading-relaxed">
            Gana comisiones cada mes mientras tus referidos mantengan su suscripción activa. Ingresos pasivos reales.
          </p>
        </article>

        <!-- Feature 2 -->
        <article class="group bg-white p-8 rounded-2xl border-2 border-slate-100 hover:border-blue-200 hover:shadow-xl transition-all duration-300">
          <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Tracking Transparente</h3>
          <p class="text-slate-600 leading-relaxed">
            Dashboard en tiempo real con métricas detalladas. Atribución precisa de cada conversión sin sorpresas.
          </p>
        </article>

        <!-- Feature 3 -->
        <article class="group bg-white p-8 rounded-2xl border-2 border-slate-100 hover:border-blue-200 hover:shadow-xl transition-all duration-300">
          <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Pagos Rápidos</h3>
          <p class="text-slate-600 leading-relaxed">
            Recibe tus comisiones automáticamente el día 1 de cada mes. Sin complicaciones, sin demoras.
          </p>
        </article>

      </div>
    </div>
  </section>

  <!-- ====================================== -->
  <!-- EARNINGS CALCULATOR -->
  <!-- ====================================== -->
  <section id="earnings" class="py-16 md:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

        <!-- Left Column - Content -->
        <div>
          <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-slate-900 mb-6">
            Descubre Cuánto Puedes Ganar
          </h2>
          <p class="text-lg text-slate-600 mb-10 leading-relaxed">
            Nuestro programa ofrece <strong class="text-slate-900">25% de comisión recurrente</strong> sobre cada referido.
            Aquí algunos ejemplos reales de ingresos mensuales:
          </p>

          <div class="space-y-4">
            <!-- Tier 1 -->
            <div class="group bg-white p-6 rounded-xl border-2 border-slate-200 hover:border-blue-400 hover:shadow-lg transition-all">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-1">Nivel Inicial</p>
                  <p class="text-lg font-bold text-slate-900">10 referidos activos</p>
                </div>
                <div class="text-right">
                  <p class="text-3xl font-bold text-emerald-600">$250</p>
                  <p class="text-sm text-slate-500">/mes</p>
                </div>
              </div>
            </div>

            <!-- Tier 2 -->
            <div class="group bg-white p-6 rounded-xl border-2 border-blue-200 hover:border-blue-400 hover:shadow-lg transition-all">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide mb-1">Nivel Intermedio</p>
                  <p class="text-lg font-bold text-slate-900">50 referidos activos</p>
                </div>
                <div class="text-right">
                  <p class="text-3xl font-bold text-emerald-600">$1,250</p>
                  <p class="text-sm text-slate-500">/mes</p>
                </div>
              </div>
            </div>

            <!-- Tier 3 -->
            <div class="group bg-gradient-to-r from-blue-600 to-purple-600 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-blue-100 uppercase tracking-wide mb-1">Nivel Pro</p>
                  <p class="text-lg font-bold text-white">100 referidos activos</p>
                </div>
                <div class="text-right">
                  <p class="text-3xl font-bold text-white">$2,500</p>
                  <p class="text-sm text-blue-100">/mes</p>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-8 p-5 bg-blue-50 border border-blue-200 rounded-xl">
            <p class="text-sm text-blue-900 flex items-center">
              <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              <strong>Tip:</strong>&nbsp;Los afiliados top ganan más de $5,000/mes promoviendo activamente en sus comunidades.
            </p>
          </div>
        </div>

        <!-- Right Column - Visual -->
        <div class="flex justify-center lg:justify-end">
          <div class="relative w-64 h-64 lg:w-80 lg:h-80">
            <!-- Outer circle -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full animate-pulse"></div>
            <!-- Middle circle -->
            <div class="absolute inset-8 bg-gradient-to-br from-blue-200 to-purple-200 rounded-full"></div>
            <!-- Inner circle -->
            <div class="absolute inset-16 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full flex items-center justify-center shadow-2xl">
              <div class="text-center text-white">
                <div class="mb-4">
                  <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <p class="text-sm font-semibold">Tu Potencial</p>
                <p class="text-xs opacity-90">Sin Límites</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ====================================== -->
  <!-- PROCESS -->
  <!-- ====================================== -->
  <section id="how-it-works" class="py-24 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-16">
        <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">Onboarding <span class="text-slate-400">simplificado.</span></h2>
        <p class="text-lg text-slate-500 max-w-xl">En menos de 24 horas estarás listo para referir y monetizar tu audiencia, con acceso total a nuestras herramientas.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-12">
        <!-- Step 1 -->
        <div class="border-t border-slate-200 pt-6">
          <div class="text-sm font-bold text-slate-900 mb-2">01. Solicitud</div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Aplica al programa</h3>
          <p class="text-slate-500 text-sm leading-relaxed">Revisamos tu perfil para asegurar la integración perfecta. Garantizamos aprobación rápida para perfiles verificados de agencias y creadores.</p>
        </div>
        <!-- Step 2 -->
        <div class="border-t border-slate-200 pt-6">
          <div class="text-sm font-bold text-slate-900 mb-2">02. Configuración</div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Obtén tu dashboard</h3>
          <p class="text-slate-500 text-sm leading-relaxed">Accede a tus enlaces únicos, material promocional y a nuestro panel de métricas con analíticas en tiempo real.</p>
        </div>
        <!-- Step 3 -->
        <div class="border-t border-slate-200 pt-6">
          <div class="text-sm font-bold text-slate-900 mb-2">03. Monetización</div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Genera comisiones</h3>
          <p class="text-slate-500 text-sm leading-relaxed">Recibe pagos puntuales sin demoras. Tus conversiones se reflejan y se atribuyen de forma 100% transparente.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================================== -->
  <!-- CTA BANNER -->
  <!-- ====================================== -->
  <section class="py-24 bg-slate-900">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-8 tracking-tight">Listo para <span class="italic text-slate-400">escalar</span>.</h2>
      <a href="register" class="inline-block bg-[#D9FF00] text-slate-900 font-bold px-8 py-4 rounded-full hover:bg-white transition-colors">
        Solicitar Acceso al Programa
      </a>
    </div>
  </section>

  <!-- ====================================== -->
  <!-- FAQ SECTION -->
  <!-- ====================================== -->
  <section id="faq" class="py-24 bg-white border-t border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12">
        <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">Preguntas frecuentes</h2>
        <p class="text-lg text-slate-500">Todo lo que necesitas saber sobre el programa.</p>
      </div>
      
      <div class="border-t border-slate-200 divide-y divide-slate-200">
        <!-- Item 1 -->
        <div class="faq-item py-6">
          <button class="faq-question w-full flex items-center justify-between text-left focus:outline-none">
            <span class="font-semibold text-lg text-slate-900 pr-4">¿Cómo funcionan los pagos y qué métodos soportan?</span>
            <svg class="faq-icon w-5 h-5 text-slate-900 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>
          <div class="faq-answer hidden pt-4 text-slate-500 leading-relaxed pr-8">
            Emitimos los pagos el primer día hábil de cada mes. Soportamos transferencias bancarias directas, PayPal y Stripe. El monto mínimo de retiro para evitar recargos operativos es de $50 USD.
          </div>
        </div>
        <!-- Item 2 -->
        <div class="faq-item py-6">
          <button class="faq-question w-full flex items-center justify-between text-left focus:outline-none">
            <span class="font-semibold text-lg text-slate-900 pr-4">¿Qué tipo de perfiles suelen ser aprobados?</span>
            <svg class="faq-icon w-5 h-5 text-slate-900 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>
          <div class="faq-answer hidden pt-4 text-slate-500 leading-relaxed pr-8">
            Buscamos agencias B2B, consultores de software, creadores de contenido enfocados en tecnología y negocios, así como profesionales con una audiencia establecida en el ecosistema SaaS.
          </div>
        </div>
        <!-- Item 3 -->
        <div class="faq-item py-6">
          <button class="faq-question w-full flex items-center justify-between text-left focus:outline-none">
            <span class="font-semibold text-lg text-slate-900 pr-4">¿Por cuánto tiempo recibo las comisiones?</span>
            <svg class="faq-icon w-5 h-5 text-slate-900 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>
          <div class="faq-answer hidden pt-4 text-slate-500 leading-relaxed pr-8">
            Nuestras comisiones son garantizadas de por vida (lifetime). Seguirás cobrando tu porcentaje mensual mientras el cliente referido mantenga activa su suscripción.
          </div>
        </div>
        <!-- Item 4 -->
        <div class="faq-item py-6">
          <button class="faq-question w-full flex items-center justify-between text-left focus:outline-none">
            <span class="font-semibold text-lg text-slate-900 pr-4">¿Cómo rastrean las conversiones de mis referidos?</span>
            <svg class="faq-icon w-5 h-5 text-slate-900 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
          </button>
          <div class="faq-answer hidden pt-4 text-slate-500 leading-relaxed pr-8">
            Utilizamos enlaces únicos de tracking apoyados con cookies de larga duración (90 días). Podrás visualizar todas las métricas, clics y registros en tiempo real desde tu panel de afiliado.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================================== -->
  <!-- FOOTER -->
  <!-- ====================================== -->
  <footer class="bg-slate-50 py-12 border-t border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
      <div>
        <div class="text-xl font-black text-slate-900 mb-2 tracking-tight">Refl.</div>
        <p class="text-sm text-slate-500">Programa de Afiliados Premium.</p>
        <p class="text-xs text-slate-400 mt-2">&copy; 2024 Refl. Todos los derechos reservados.</p>
      </div>
      <div class="flex flex-wrap gap-8 text-sm font-semibold text-slate-600">
        <a href="login" class="hover:text-slate-900 transition-colors">Login Afiliados</a>
        <a href="#" class="hover:text-slate-900 transition-colors">Términos</a>
        <a href="#" class="hover:text-slate-900 transition-colors">Privacidad</a>
        <a href="#" class="hover:text-slate-900 transition-colors">Soporte</a>
      </div>
    </div>
  </footer>

  <!-- ====================================== -->
  <!-- MINIMAL JAVASCRIPT -->
  <!-- ====================================== -->
  <script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuBtn?.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    // FAQ accordion
    document.querySelectorAll('.faq-question').forEach(button => {
      button.addEventListener('click', () => {
        const faqItem = button.closest('.faq-item');
        const answer = faqItem.querySelector('.faq-answer');
        const icon = button.querySelector('.faq-icon');

        // Toggle current item
        answer.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
      });
    });
  </script>

   <script src="https://cdn.jsdelivr.net/npm/@pulsetrackme/sdk@0.1.5/dist/pulsetrack.umd.min.js" defer ></script>
   <script type="module">
    const pt = window.PulseTrack?.PulseTrack;
    console.log('pt',pt)
      pt.init({
              token: 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJidXNpbmVzc19pZCI6IjQxMDg2YmViLTJhOTItNGQ5OC04MDY2LWRiNDllMTdhMTQ0YyIsInVzZXJfaWQiOiI4NmRjOTYzNy0zZDlhLTQyNGUtOTcxOC1hMjExMTliYTM2MzAiLCJpYXQiOjE3NzA2Nzc2MTh9.zV1Wg6MY5Aa71A-GiYs07sx4P89WjGGgHvOZbH5-nPo',
        remote: true
     });
     pt.Feedback();
     pt.Announcement()

    </script>

</body>
</html>
