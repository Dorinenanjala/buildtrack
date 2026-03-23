<!-- resources/views/projects/show.blade.php -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Project Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Project Info -->
                    <h3 class="text-lg font-bold">{{ $project->project_name }}</h3>
                    <p class="mb-2">{{ $project->description }}</p>
                    <p>Start Date: {{ $project->start_date }}</p>
                    <p>End Date: {{ $project->end_date }}</p>
                    <p>Status: {{ $project->status ?? 'Pending' }}</p>

                    <!-- Progress Bar -->
                    <div class="my-4">
                        <div style="background:#eee; width:200px; height:20px; border-radius:4px;">
                            <div style="
                                width: {{ $project->progress }}%;
                                background: green;
                                height:20px;
                                border-radius:4px;
                                color:white;
                                font-size:12px;
                                text-align:center;
                            ">
                                {{ $project->progress }}%
                            </div>
                        </div>
                    </div>

                    <!-- Create Task (Admin or Owner) -->
                    @auth
                        @if(auth()->user()->isAdmin() || auth()->user()->id == $project->created_by)
                            <a href="{{ route('tasks.create', $project->id) }}" class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                + Create Task
                            </a>
                        @endif
                    @endauth

                    <!-- Tasks Table -->
                    @if($project->tasks->count())
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 mt-4">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($project->tasks as $task)
                                    <tr>
                                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4">{{ $task->task_name }}</td>
                                        <td class="px-6 py-4">{{ $task->status }}</td>
                                        <td class="px-6 py-4">
                                            {{ $task->assignedUser ? $task->assignedUser->name : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 space-x-2">
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700" onclick="return confirm('Are you sure you want to delete this task?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="mt-4 text-gray-500">No tasks yet for this project.</p>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>