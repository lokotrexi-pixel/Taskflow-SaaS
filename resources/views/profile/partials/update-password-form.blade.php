
<section>


    <form method="post" action="{{ route('password.update') }}" class="space-y-6">

        @csrf
        @method('put')



        {{-- Current Password --}}
        <div>

            <label 
                for="update_password_current_password"
                class="block text-sm font-medium text-gray-300 mb-2"
            >
                Current Password
            </label>


            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full rounded-xl
                       bg-white/5
                       border border-white/10
                       text-white
                       px-4 py-3
                       focus:ring-2
                       focus:ring-indigo-500
                       focus:border-transparent
                       outline-none
                       transition"
            >


            @if($errors->updatePassword->get('current_password'))

                <p class="text-sm text-red-400 mt-2">
                    {{ $errors->updatePassword->first('current_password') }}
                </p>

            @endif


        </div>




        {{-- New Password --}}
        <div>

            <label 
                for="update_password_password"
                class="block text-sm font-medium text-gray-300 mb-2"
            >
                New Password
            </label>


            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-xl
                       bg-white/5
                       border border-white/10
                       text-white
                       px-4 py-3
                       focus:ring-2
                       focus:ring-indigo-500
                       focus:border-transparent
                       outline-none
                       transition"
            >


            @if($errors->updatePassword->get('password'))

                <p class="text-sm text-red-400 mt-2">
                    {{ $errors->updatePassword->first('password') }}
                </p>

            @endif


        </div>





        {{-- Confirm Password --}}
        <div>

            <label 
                for="update_password_password_confirmation"
                class="block text-sm font-medium text-gray-300 mb-2"
            >
                Confirm Password
            </label>


            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-xl
                       bg-white/5
                       border border-white/10
                       text-white
                       px-4 py-3
                       focus:ring-2
                       focus:ring-indigo-500
                       focus:border-transparent
                       outline-none
                       transition"
            >


            @if($errors->updatePassword->get('password_confirmation'))

                <p class="text-sm text-red-400 mt-2">
                    {{ $errors->updatePassword->first('password_confirmation') }}
                </p>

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
                Update Password
            </button>



            @if (session('status') === 'password-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400"
                >
                    Password updated ✓
                </p>

            @endif


        </div>


    </form>


</section>

