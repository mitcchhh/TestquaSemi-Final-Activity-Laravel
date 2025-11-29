@php
$color = match($type) {
    'success' => 'green',
    'error' => 'red',
    'warning' => 'orange',
    default => 'blue',
};
@endphp

<div style="border: 1px solid {{ $color }}; padding: 10px; margin: 10px 0;">
    <strong>{{ ucfirst($type) }}:</strong> {{ $message }}
    <div>{{ $slot }}</div>
</div>
