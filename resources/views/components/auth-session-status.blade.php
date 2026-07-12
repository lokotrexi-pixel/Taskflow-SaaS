@props(['status'])

@if($status)

<div
class="mb-5

rounded-xl

border border-green-500/30

bg-green-500/10

text-green-300

px-4

py-3">

{{ $status }}

</div>

@endif