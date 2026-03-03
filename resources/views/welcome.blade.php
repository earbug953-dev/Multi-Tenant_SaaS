<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>NetSphere - Multi-Tenant Network SaaS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-950 text-gray-200 font-sans">

<!-- Navbar -->
<header class="bg-gray-900 border-b border-gray-800">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-white">NetSphere</h1>
    <nav class="space-x-6 hidden md:block">
      <a href="#" class="hover:text-blue-400">Features</a>
      <a href="{{ url('/') }}" class="hover:text-blue-400">Pricing</a>
      <a href="#" class="hover:text-blue-400">Docs</a>
      <a href="{{ route('login') }}" class="hover:text-blue-400">Login</a>
    </nav>
    <button onclick="window.location.href='{{ route('register') }}'" class="bg-blue-600 px-5 py-2 rounded-lg hover:bg-blue-500">
      Get Started
    </button>
  </div>
</header>

<!-- Hero -->
<section class="py-24 text-center">
  <div class="max-w-4xl mx-auto px-6">
    <h2 class="text-5xl font-extrabold text-white leading-tight">
      Powerful Multi-Tenant <span class="text-blue-500">Network Infrastructure</span>
    </h2>
    <p class="mt-6 text-lg text-gray-400">
      Deploy, manage, and scale network services for multiple clients from a single unified platform.
    </p>
    <div class="mt-8 space-x-4">
      <button class="bg-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-blue-500">
        Start Free Trial
      </button>
      <button class="border border-gray-700 px-6 py-3 rounded-xl hover:bg-gray-800">
        View Demo
      </button>
    </div>
  </div>
</section>

<!-- Services -->
<section class="py-20 bg-gray-900">
  <div class="max-w-7xl mx-auto px-6">
    <h3 class="text-3xl font-bold text-center text-white mb-14">
      Network Services We Provide
    </h3>

    <div class="grid md:grid-cols-3 gap-10">

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">Cloud VPN</h4>
        <p class="mt-4 text-gray-400">
          Secure and encrypted VPN services for businesses and remote teams.
        </p>
      </div>

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">Dedicated Hosting</h4>
        <p class="mt-4 text-gray-400">
          High-performance hosting environments for tenant-based applications.
        </p>
      </div>

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">API Gateway</h4>
        <p class="mt-4 text-gray-400">
          Manage and distribute API traffic securely across tenants.
        </p>
      </div>

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">Load Balancing</h4>
        <p class="mt-4 text-gray-400">
          Distribute network traffic efficiently across servers.
        </p>
      </div>

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">Firewall & Security</h4>
        <p class="mt-4 text-gray-400">
          Advanced network protection and intrusion detection systems.
        </p>
      </div>

      <div class="bg-gray-800 p-8 rounded-2xl shadow-lg hover:scale-105 transition">
        <h4 class="text-xl font-semibold text-blue-400">Tenant Analytics</h4>
        <p class="mt-4 text-gray-400">
          Real-time network monitoring and traffic insights.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Dashboard Preview -->
<section class="py-24 text-center">
  <div class="max-w-5xl mx-auto px-6">
    <h3 class="text-3xl font-bold text-white mb-8">
      Centralized Multi-Tenant Dashboard
    </h3>

    <div class="bg-gray-800 rounded-3xl shadow-2xl p-10">
      <p class="text-gray-400">
        Manage clients, monitor traffic, configure services, and automate billing — all in one place.
      </p>
      <div class="mt-6 bg-gray-900 p-6 rounded-xl text-left text-sm text-gray-500">
        Tenant A - Active | Bandwidth: 120GB
        <br>Tenant B - Active | Bandwidth: 89GB
        <br>Tenant C - Suspended
      </div>
    </div>
  </div>
</section>

<!-- Pricing -->
<section class="py-20 bg-gray-900">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h3 class="text-3xl font-bold text-white mb-14">
      Simple & Transparent Pricing
    </h3>

    <div class="grid md:grid-cols-3 gap-10">

      <div class="bg-gray-800 p-10 rounded-2xl">
        <h4 class="text-xl font-semibold text-white">Starter</h4>
        <p class="mt-4 text-4xl font-bold text-blue-500">$29<span class="text-lg">/mo</span></p>
        <ul class="mt-6 space-y-3 text-gray-400">
          <li>Up to 5 Tenants</li>
          <li>Basic Monitoring</li>
          <li>Email Support</li>
        </ul>
        <button class="mt-8 bg-blue-600 w-full py-3 rounded-xl hover:bg-blue-500">
          Choose Plan
        </button>
      </div>

      <div class="bg-blue-600 p-10 rounded-2xl scale-105 shadow-2xl">
        <h4 class="text-xl font-semibold text-white">Professional</h4>
        <p class="mt-4 text-4xl font-bold">$99<span class="text-lg">/mo</span></p>
        <ul class="mt-6 space-y-3">
          <li>Unlimited Tenants</li>
          <li>Advanced Analytics</li>
          <li>Priority Support</li>
        </ul>
        <button class="mt-8 bg-white text-blue-600 w-full py-3 rounded-xl font-semibold">
          Choose Plan
        </button>
      </div>

      <div class="bg-gray-800 p-10 rounded-2xl">
        <h4 class="text-xl font-semibold text-white">Enterprise</h4>
        <p class="mt-4 text-4xl font-bold text-blue-500">Custom</p>
        <ul class="mt-6 space-y-3 text-gray-400">
          <li>Dedicated Infrastructure</li>
          <li>Custom Integrations</li>
          <li>24/7 Dedicated Support</li>
        </ul>
        <button class="mt-8 bg-blue-600 w-full py-3 rounded-xl hover:bg-blue-500">
          Contact Sales
        </button>
      </div>

    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20 text-center">
  <h3 class="text-4xl font-bold text-white">
    Ready to Scale Your Network Services?
  </h3>
  <p class="mt-4 text-gray-400">
    Start managing multiple clients from a single powerful SaaS platform.
  </p>
  <button class="mt-8 bg-blue-600 px-8 py-4 rounded-2xl text-lg font-semibold hover:bg-blue-500">
    Launch Your Platform
  </button>
</section>

<!-- Footer -->
<footer class="bg-gray-900 border-t border-gray-800 py-8 text-center text-gray-500">
  © 2026 NetSphere SaaS Platform. All rights reserved.
</footer>

</body>
</html>
