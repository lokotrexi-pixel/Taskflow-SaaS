@props(['value'])

<label {{ $attributes->merge([
'class'=>'block mb-2 text-sm font-semibold text-slate-300'
]) }}>

    {{ $value ?? $slot }}

</label>