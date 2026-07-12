<button

{{ $attributes->merge([

'type'=>'submit',

'class'=>'

w-full

rounded-2xl

py-3

font-bold

bg-gradient-to-r
from-indigo-600
to-blue-500

hover:scale-[1.02]

hover:shadow-xl

hover:shadow-blue-500/30

transition-all

duration-300

'

]) }}

>

{{ $slot }}

</button>