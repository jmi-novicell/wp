<div class="flex flex-col md:flex-row items-center w-2xl">
    <a class="brand flex items-center gap-2" href="{{ home_url('/') }}">
        {!! $siteName !!}
        <img src="https://fatroiberica.es/wp-content/uploads/2017/04/fatro-logo-1.svg"
             class="mr-3 h-6 sm:h-9" alt="Fatro Logo" />
    </a>
    <form class="flex flex-1 mb-4 mt-4 md:mt-0 lg:mb-0 w-full">
        <button id="dropdown-button" data-dropdown-toggle="dropdown" class="inline-flex flex-shrink-0 z-10 items-center py-3 px-4 text-sm font-medium text-center text-gray-600 border-figma border-gray-200 border-r-0 rounded-l-lg cursor-pointer" type="button">
            <x-icon name="grid" class="w-4 h-4 mr-2" />
            Todas las especies
            <x-icon name="angle-down" class="w-4 h-4 ml-2" />
        </button>
        <div id="dropdown" class="hidden z-10 w-56 bg-white rounded divide-y divide-gray-100 shadow" data-popper-reference-hidden="true" data-popper-escaped="true" data-popper-placement="top">
            <ul class="text-sm text-gray-600" aria-labelledby="dropdown-button">
                <li>
                    <button type="button" class="inline-flex py-2 px-4 w-full hover:bg-gray-100">Productos</button>
                </li>
                <li>
                    <button type="button" class="inline-flex py-2 px-4 w-full hover:bg-gray-100">Veterinaria</button>
                </li>
                <li>
                    <button type="button" class="inline-flex py-2 px-4 w-full hover:bg-gray-100">Design</button>
                </li>
                <li>
                    <button type="button" class="inline-flex py-2 px-4 w-full hover:bg-gray-100">Logos</button>
                </li>
            </ul>
        </div>
        <div class="relative w-full">
            <input type="search" id="search-dropdown" class="block p-3 w-full z-20 text-sm text-gray-600 bg-gray-50 border-figma border-gray-200 rounded-r-lg outline-none focus:ring-0 !border-l-0" placeholder="Buscar por categoría o prod." required>
            <button type="submit" class="absolute top-0 right-0 p-3 text-sm font-medium text-black bg-primary-700 rounded-r-lg border-figma cursor-pointer flex items-center gap-2">
                <x-icon name="search" class="w-4 h-5 md:h-4 mr-0 md:mr-2" />
                <span class="hidden md:block">Buscar</span>
            </button>
        </div>
    </form>
</div>