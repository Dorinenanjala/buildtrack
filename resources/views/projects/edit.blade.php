<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Project
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('projects.update', $project->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Project Name</label>
                        <input type="text" name="project_name" value="{{ $project->project_name }}" class="border rounded w-full py-2 px-3">
                    </div>

                    <div class="mb-4">
                        <label>Description</label>
                        <textarea name="description" class="border rounded w-full py-2 px-3">{{ $project->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ $project->start_date }}" class="border rounded w-full py-2 px-3">
                    </div>

                    <div class="mb-4">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ $project->end_date }}" class="border rounded w-full py-2 px-3">
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Update Project
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>