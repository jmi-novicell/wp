@props(['menu'])

@if (!empty($menu['tree']))
  @php
    $globals = $menu['term']['fields'] ?? [];
    $defaultCount = (int)($globals['numero_de_items_a_mostrar'] ?? 3);
  @endphp

  <hr class="my-4" />
  <div class="mega">
    {{-- Título opcional --}}
    @if (!empty($menu['term']['name']))
      <h2 class="text-lg font-bold mb-4">{{ $menu['term']['name'] }}</h2>
    @endif

    <div class="grid gap-6 md:grid-cols-4">
      @foreach ($menu['tree'] as $root)
          
      @php
        $isRoot = ($root->menu_item_parent === 0);
        if (!$isRoot) continue;
        $useDynamic = !empty($root->config['contenido_fecha_publicacion'])
                      && !empty($root->config['objeto_de_publicacion']);
      @endphp
        <div class="space-y-3">
          <a href="{{ esc_url($root->url) }}" class="font-medium hover:underline">{{ $root->title }}</a>

          @if ($useDynamic && !empty($root->dynamic))
            <ul class="space-y-1 text-sm">
              @foreach ($root->dynamic as $link)
                <li><a class="hover:underline" href="{{ esc_url($link['url']) }}">{{ $link['title'] }}</a></li>
              @endforeach
            </ul>
          @elseif (!empty($root->children))
            <ul class="space-y-1 text-sm">
              @foreach ($root->children as $child)
                <li><a class="hover:underline" href="{{ esc_url($child->url) }}">{{ $child->title }}</a></li>
              @endforeach
            </ul>
          @endif
        </div>
      @endforeach
    </div>

    {{-- Contenido caliente (global del menú) --}}
    @if (!empty($menu['hot']))
      <div class="mt-6">
        <h3 class="text-base font-semibold mb-2">Destacados</h3>
        <ul class="grid gap-3 sm:grid-cols-2">
          @foreach ($menu['hot'] as $card)
            <li class="rounded-lg p-3 bg-white/5">
              <a href="{{ esc_url($card['url']) }}" class="block hover:underline">
                <div class="font-medium">{{ $card['title'] }}</div>
                @if(!empty($card['subtitle']))
                  <div class="text-sm opacity-80">{{ $card['subtitle'] }}</div>
                @endif
              </a>
              @if(!empty($card['button_url']))
                <div class="mt-2">
                  <a href="{{ esc_url($card['button_url']) }}" class="text-sm underline">
                    {{ $card['button_text'] ?? 'Ver más' }}
                  </a>
                </div>
              @endif
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Footer del megamenú --}}
    @if (!empty($globals['footer_megamenu']))
      <div class="mt-6 text-sm opacity-80">{!! $globals['footer_megamenu'] !!}</div>
    @endif
  </div>
@endif
