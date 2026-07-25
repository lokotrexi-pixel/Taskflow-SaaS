
<x-app-layout>

    <div class="max-w-5xl mx-auto py-10 px-6 page-enter" x-data="{ loaded: true }" x-init="setTimeout(() => loaded = true, 30)">

        {{-- Header --}}
        <div class="mb-10 animate-fade-in-up stagger-1">

            <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                <span class="text-4xl">👤</span>
                My Profile
            </h1>

            <p class="text-gray-400 mt-2">
                Manage your TaskFlow account information, security, and preferences.
            </p>

        </div>


        <div class="space-y-8">


            {{-- Profile Information --}}
            <section class="bg-slate-900/70 backdrop-blur-xl 
                            border border-white/10 
                            rounded-3xl 
                            shadow-xl 
                            p-8 animate-fade-in-up stagger-2">

                <div class="mb-6">

                    <h2 class="text-xl font-semibold text-white">
                        Profile Information
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        Update your name and email address.
                    </p>

                </div>


                @include('profile.partials.update-profile-information-form')

            </section>



            {{-- Password --}}
            <section class="bg-slate-900/70 backdrop-blur-xl 
                            border border-white/10 
                            rounded-3xl 
                            shadow-xl 
                            p-8 animate-fade-in-up stagger-3">


                <div class="mb-6">

                    <h2 class="text-xl font-semibold text-white">
                        Security
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        Change your password to keep your account secure.
                    </p>

                </div>


                @include('profile.partials.update-password-form')


            </section>




            {{-- Delete --}}
            <section class="bg-red-500/10 
                            border border-red-500/20 
                            rounded-3xl 
                            shadow-xl 
                            p-8 animate-fade-in-up stagger-4">


                <div class="mb-6">

                    <h2 class="text-xl font-semibold text-red-400">
                        Danger Zone
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        Permanently delete your TaskFlow account.
                    </p>

                </div>


                @include('profile.partials.delete-user-form')


            </section>



        </div>


    </div>


</x-app-layout>

