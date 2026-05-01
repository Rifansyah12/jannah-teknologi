<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @php 
                    $profile = auth()->user()->profile;
                @endphp

                <div class="p-6 text-gray-900 dark:text-gray-100 flex items-center gap-4">

                    {{-- FOTO PROFILE --}}
                    @if($profile && $profile->photo)
                        <img src="{{ Storage::url($profile->photo) }}"
                            class="w-16 h-16 rounded-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}"
                            class="w-16 h-16 rounded-full">
                    @endif

                    {{-- INFO USER --}}
                    <div>
                        <h3 class="text-lg font-bold">
                            {{ auth()->user()->name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $profile->position ?? 'No position yet' }}
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
