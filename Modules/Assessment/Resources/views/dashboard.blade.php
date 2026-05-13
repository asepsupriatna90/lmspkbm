<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assessment Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Assessment Module</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Manage student assessments, grades, and evaluations.
                    </p>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <span class="text-blue-800 font-medium">Sedang Dikembangkan</span>
                        <p class="text-blue-600 text-sm mt-1">
                            Assessment features will be implemented in future phases.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
