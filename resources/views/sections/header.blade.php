<header class="shadow-md banner">
  <div class="top-header"></div>
  <nav class="bg-gray-100 border-gray-200">
      <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl px-4 md:px-6 py-2.5">
        @include('sections.first-level.logo-search-input')
        @if (has_nav_menu('pre_navigation'))
          <div class="prev-nav flex items-center">
            @include('sections.first-level.no-login-links-items')
          </div>
        @endif
      </div>
  </nav>
  @include('sections.second-level.primary-navigation')
</header>

{{-- <x-megamenus.mega :menu="$megaCompania ?? []" />
<x-megamenus.mega :menu="$megaVacuno ?? []" />
<x-megamenus.mega :menu="$megaPorcino ?? []" />
<x-megamenus.mega :menu="$megaEquino ?? []" /> --}}