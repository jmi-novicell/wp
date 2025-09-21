<!-- resources/views/blocks/my-block.blade.php -->

<div class="my-block">
  <h1>MUESTRO EL CONTENIDO DEL BLOQUE</h1>
  <h2>{{ $title ?? 'Sin título' }}</h2>
  <div class="content">
    {!! $content !!}
  </div>  
</div>
