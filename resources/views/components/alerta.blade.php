@props(['area' => 'info'])

<div {{ $attributes->merge(['class' => 'alerta alerta-' . $area]) }} role="status">
    {{ $slot }}
</div>