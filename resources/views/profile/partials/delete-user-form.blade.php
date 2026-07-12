
<section class="space-y-6">


    <div>

        <h2 class="text-lg font-semibold text-red-400">
            Delete Account
        </h2>


        <p class="mt-2 text-sm text-gray-400 leading-relaxed">
            Once your account is deleted, all TaskFlow data and resources
            will be permanently removed. Make sure you have saved anything
            important before continuing.
        </p>

    </div>



    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-6 py-3
               rounded-xl
               bg-red-500/20
               border border-red-500/30
               text-red-400
               font-semibold
               hover:bg-red-500
               hover:text-white
               transition"
    >
        Delete Account
    </button>




    <x-modal 
        name="confirm-user-deletion" 
        :show="$errors->userDeletion->isNotEmpty()" 
        focusable
    >

        <form 
            method="post" 
            action="{{ route('profile.destroy') }}" 
            class="p-8 bg-slate-900"
        >

            @csrf
            @method('delete')



            <h2 class="text-xl font-semibold text-white">
                Delete your account?
            </h2>



            <p class="mt-3 text-sm text-gray-400 leading-relaxed">

                This action cannot be undone.
                All projects, tasks, and account data will be permanently deleted.

            </p>




            <div class="mt-6">


                <label 
                    for="password"
                    class="block text-sm font-medium text-gray-300 mb-2"
                >
                    Confirm Password
                </label>



                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Enter your password"
                    class="w-full rounded-xl
                           bg-white/5
                           border border-white/10
                           text-white
                           px-4 py-3
                           focus:ring-2
                           focus:ring-red-500
                           focus:border-transparent
                           outline-none
                           transition"
                >



                @if($errors->userDeletion->get('password'))

                    <p class="text-sm text-red-400 mt-2">
                        {{ $errors->userDeletion->first('password') }}
                    </p>

                @endif


            </div>





            <div class="mt-8 flex justify-end gap-3">


                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-5 py-2.5
                           rounded-xl
                           bg-white/5
                           border border-white/10
                           text-gray-300
                           hover:bg-white/10
                           transition"
                >
                    Cancel
                </button>



                <button
                    type="submit"
                    class="px-5 py-2.5
                           rounded-xl
                           bg-red-600
                           hover:bg-red-500
                           text-white
                           font-semibold
                           transition"
                >
                    Delete Permanently
                </button>


            </div>


        </form>


    </x-modal>


</section>

