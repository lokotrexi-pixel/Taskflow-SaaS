
<section>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>


    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">

        @csrf
        @method('patch')


        {{-- Name --}}
        <div>

            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                Name
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full rounded-xl
                       bg-white/5
                       border border-white/10
                       text-white
                       placeholder-gray-500
                       px-4 py-3
                       focus:ring-2
                       focus:ring-indigo-500
                       focus:border-transparent
                       outline-none
                       transition"
            >

            @if($errors->get('name'))
                <p class="text-sm text-red-400 mt-2">
                    {{ $errors->first('name') }}
                </p>
            @endif

        </div>



        {{-- Email --}}
        <div>

            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                Email
            </label>


            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full rounded-xl
                       bg-white/5
                       border border-white/10
                       text-white
                       placeholder-gray-500
                       px-4 py-3
                       focus:ring-2
                       focus:ring-indigo-500
                       focus:border-transparent
                       outline-none
                       transition"
            >


            @if($errors->get('email'))
                <p class="text-sm text-red-400 mt-2">
                    {{ $errors->first('email') }}
                </p>
            @endif



            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                <div class="mt-4 rounded-xl bg-yellow-500/10 border border-yellow-500/20 p-4">

                    <p class="text-sm text-yellow-300">

                        Your email address is unverified.

                        <button
                            form="send-verification"
                            class="ml-2 underline hover:text-white transition"
                        >
                            Resend verification email
                        </button>

                    </p>


                    @if (session('status') === 'verification-link-sent')

                        <p class="mt-2 text-sm text-green-400">
                            A new verification link has been sent.
                        </p>

                    @endif


                </div>

            @endif


        </div>



        {{-- Button --}}
        <div class="flex items-center gap-4">


            <button
                type="submit"
                class="px-6 py-3
                       rounded-xl
                       bg-indigo-600
                       hover:bg-indigo-500
                       text-white
                       font-semibold
                       shadow-lg
                       shadow-indigo-600/30
                       transition"
            >
                Save Changes
            </button>



            @if (session('status') === 'profile-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400"
                >
                    Saved successfully ✓
                </p>

            @endif


        </div>


    </form>


</section>

