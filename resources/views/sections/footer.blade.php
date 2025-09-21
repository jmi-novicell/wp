  <footer class="bg-gray-800 text-white">
      {!! dynamic_sidebar('sidebar-footer') !!}

      {{-- @php
          echo '<pre>';
          print_r($footerFields);
          echo '</pre>';
          exit();
      @endphp
     --}}
    
     {{-- Logo + texto --}}
      @if (!empty($footerFields['logo']) && is_array($footerFields['logo']))
        <div class="mb-4">
          <img src="{{ esc_url($footerFields['logo']['url'] ?? '') }}"
              alt="{{ esc_attr($footerFields['logo']['alt'] ?? '') }}"
              class="h-12 w-auto">
        </div>
      @endif
    
      @if (!empty($footerFields['texto_descriptivo']))
        <p class="mb-6 text-sm max-w-sm">
          {{ $footerFields['texto_descriptivo'] }}
        </p>
      @endif
    
      {{-- Menú columnas --}}
      @if (has_nav_menu('footer_navigation'))
        <nav class="mt-12" aria-label="Footer">
          {!! wp_nav_menu($footerMenuArgs) !!}
        </nav>
      @endif
    
      @if (!empty($footerFields['redes_sociales']))
        <div class="mt-8 flex gap-4">
          @foreach ($footerFields['redes_sociales'] as $red)
            <a href="{{ esc_url($red['url']) }}" target="_blank" rel="noopener" class="hover:opacity-75">
              @if (!empty($red['icon']['url']))
                <img src="{{ esc_url($red['icon']['url']) }}" alt="{{ esc_attr($red['icon']['alt'] ?? $red['label']) }}" class="h-6 w-6">
              @else
                <span class="sr-only">{{ $red['label'] ?? 'Social' }}</span>
              @endif
            </a>
          @endforeach
        </div>
      @endif
    
      @if (!empty($footerFields['enlaces_legales']))
        <ul class="mt-6 flex flex-wrap gap-4 text-xs">
          @foreach ($footerFields['enlaces_legales'] as $item)
            <li>
              <a href="{{ esc_url($item['url']) }}" class="hover:underline text-white">
                {{ $item['title'] }}
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    
      {{-- Copyright (permite HTML) --}}
      @if (!empty($footerFields['copyright']))
        <div class="mt-6 text-xs text-white">
          {!! $footerFields['copyright'] !!}
        </div>
      @endif
  </footer>
    