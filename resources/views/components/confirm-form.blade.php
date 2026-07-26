@props([
    'action',
    'method' => 'DELETE',
    'confirm' => 'Are you sure?',
])

<form
    method="POST"
    action="{{ $action }}"
    {{ $attributes->merge(['class' => 'inline']) }}
    onsubmit="return confirm(@js($confirm));"
>
    @csrf
    @method($method)
    {{ $slot }}
</form>
