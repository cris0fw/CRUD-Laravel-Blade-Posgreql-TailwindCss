<nav class="bg-gray-800 border-b border-gray-700">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <!-- Logo / Título -->
      <div class="flex items-center">
        <a href="{{ route('notes') }}" class="text-white font-semibold text-lg hover:text-indigo-400 transition-colors">
          📝 Mis Notas
        </a>
      </div>

      <!-- Enlaces desktop -->
      <div class="hidden sm:flex sm:space-x-6 items-center">
        <a href="{{ route('notes') }}" class="text-gray-300 hover:text-white transition-colors">
          Home
        </a>
        <a href="{{ route('postNotes') }}" class="text-gray-300 hover:text-white transition-colors">
          Crear Nota
        </a>
      </div>

      <!-- Botón menú móvil -->
      <div class="sm:hidden flex items-center">
        <button id="menu-btn" class="text-gray-300 hover:text-white focus:outline-none">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Menú móvil -->
  <div id="mobile-menu" class="hidden sm:hidden bg-gray-700">
    <a href="{{ route('notes') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-600 hover:text-white">
      Home
    </a>
    <a href="{{ route('postNotes') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-600 hover:text-white">
      Crear Nota
    </a>
  </div>
</nav>

<script>
  // Toggle para menú móvil
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");

  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });
</script>