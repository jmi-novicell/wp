{{-- Navegación principal (ya la tenías, pero con args del composer) --}}
@if (has_nav_menu('primary_navigation'))
<nav class="nav-primary bg-white border-gray-200 border-y relative" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
  <div class="grid py-4 px-4 mx-auto max-w-screen-xl md:px-6">
    <div class="flex items-center lg:order-1 w-full">
      {!! wp_nav_menu($primaryNavArgs) !!}
    </div>
  </div>
</nav>
@endif