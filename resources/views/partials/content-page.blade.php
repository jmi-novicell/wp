@php(the_content())

@if (!empty($pagination))
  <nav class="page-nav" aria-label="Page">
    {!! $pagination !!}
  </nav>
@endif
