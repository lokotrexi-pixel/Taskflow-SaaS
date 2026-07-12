@props([
'disabled'=>false
])

<input

@disabled($disabled)

{!!
$attributes->merge([

'class'=>'

w-full
rounded-2xl

bg-white/5

border
border-white/10

text-white

placeholder-slate-500

px-5
py-3

focus:border-indigo-500

focus:ring-2
focus:ring-indigo-500/30

transition

'

])

!!}>