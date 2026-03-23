<!-- resources/views/dashboard.blade.php -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <p class="text-lg font-semibold">
                        {{ __("You're logged in!") }}
                    </p>

                    <!-- Quick Actions -->
                    <div class="mt-4 space-x-2">
                        <a href="{{ route('projects.create') }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            + Create Project
                        </a>

                        <a href="{{ route('projects.index') }}"
                           class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                            View Projects
                        </a>
                    </div>

                    <!-- Dashboard Statistics -->
                    <div class="grid grid-cols-4 gap-4 mt-6">

<div class="p-4 bg-blue-500 text-white rounded shadow">
<h3 class="text-lg font-bold">Total Projects</h3>
<p class="text-2xl">{{ $totalProjects }}</p>
</div>

<div class="p-4 bg-yellow-500 text-white rounded shadow">
<h3 class="text-lg font-bold">Pending</h3>
<p class="text-2xl">{{ $pendingProjects }}</p>
</div>

<div class="p-4 bg-green-500 text-white rounded shadow">
<h3 class="text-lg font-bold">Ongoing</h3>
<p class="text-2xl">{{ $ongoingProjects }}</p>
</div>

<div class="p-4 bg-purple-500 text-white rounded shadow">
<h3 class="text-lg font-bold">Completed</h3>
<p class="text-2xl">{{ $completedProjects }}</p>
</div>

</div>



                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>