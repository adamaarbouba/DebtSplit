<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-white leading-tight tracking-tighter">
            {{ __('Join a Colocation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="bg-white dark:bg-[#161615] overflow-hidden shadow-sm border border-gray-200 dark:border-[#3E3E3A] rounded-2xl">
                <div class="p-8 sm:p-12">

                    <div class="mb-8">
                        <h3 class="text-3xl font-black tracking-tighter text-gray-900 dark:text-white mb-2">
                            Enter Invite Token
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 font-medium">
                            Ask your roommate for the house invite token and paste it below to join their workspace.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('colocation.processJoin') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="token" class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                                {{ __('Invite Token') }}
                            </label>
                            <input id="token" type="text" name="token" value="{{ old('token') }}" required
                                autofocus placeholder="e.g. uxJxFi"
                                class="block w-full bg-gray-50 dark:bg-[#0a0a0a] border border-gray-200 dark:border-[#3E3E3A] text-gray-900 dark:text-white rounded-xl focus:ring-[#f53003] focus:border-[#f53003] transition-colors py-3 px-4 font-mono tracking-widest text-center uppercase">

                            @error('token')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-2 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div
                            class="flex flex-col-reverse sm:flex-row items-center justify-end gap-4 mt-8 pt-8 border-t border-gray-100 dark:border-[#3E3E3A]">
                            <a href="{{ route('dashboard') }}"
                                class="w-full sm:w-auto text-center px-6 py-3 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-bold transition-colors">
                                {{ __('Cancel') }}
                            </a>

                            <button type="submit"
                                class="w-full sm:w-auto text-center bg-[#f53003] hover:bg-[#d42a02] text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-red-500/20 transition-all hover:scale-105">
                                {{ __('Join House') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
