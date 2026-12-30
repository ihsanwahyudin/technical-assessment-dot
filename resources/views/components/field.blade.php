@props(['name', 'label', 'hint' => null, 'optional' => false])
<div {{ $attributes->class('field') }}>
    <label for="{{ $name }}">{{ $label }} @if ($optional)<span class="muted">(optional)</span>@endif</label>
    {{ $slot }}
    @if ($errors->has($name))
        <p class="field-error" id="{{ $name }}-note">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="field-hint" id="{{ $name }}-note">{{ $hint }}</p>
    @endif
</div>
