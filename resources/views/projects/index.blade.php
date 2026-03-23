<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('All Projects') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Search & Create Project -->
            <div class="flex flex-col sm:flex-row sm:justify-between mb-4 gap-2">
                <form method="GET" action="{{ route('projects.index') }}" class="flex gap-2 flex-1">
                    <input type="text" name="search" placeholder="Search project..."
                        class="border rounded px-3 py-2 w-full sm:w-auto">
                    <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Search
                    </button>
                </form>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('projects.create') }}"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 self-start">
                            + Create New Project
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Projects Table -->
            <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Project Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">End</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($projects as $project)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $project->project_name }}</td>
                                <td class="px-6 py-4">{{ $project->description }}</td>
                                <td class="px-6 py-4">{{ $project->start_date }}</td>
                                <td class="px-6 py-4">{{ $project->end_date }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded 
                                        {{ $project->status == 'Pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $project->status == 'Ongoing' ? 'bg-blue-200 text-blue-800' : '' }}
                                        {{ $project->status == 'Completed' ? 'bg-green-200 text-green-800' : '' }}">
                                        {{ $project->status ?? 'Pending' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $project->creator?->name ?? 'N/A' }}</td>

                                <!-- Progress Bar -->
                                <td class="px-6 py-4">
                                    <div class="w-32 h-5 bg-gray-200 rounded overflow-hidden">
                                        <div class="h-5 rounded text-white text-xs text-center"
                                            style="width: {{ $project->progress }}%; background-color: #16a34a;">
                                            {{ $project->progress }}%
                                        </div>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 flex flex-col sm:flex-row gap-2">
                                    <a href="{{ route('projects.edit', $project->id) }}"
                                        class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-center">Edit</a>
                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 w-full sm:w-auto"
                                            onclick="return confirm('Are you sure you want to delete this project?')">
                                            Delete
                                        </button>
                                    </form>
                                    <a href="{{ route('tasks.create', $project->id) }}"
                                        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-center">Tasks</a>
                                </td>
                            </tr>

                            <!-- Project Tasks as Interactive Cards -->
                            <tr class="bg-gray-50 dark:bg-gray-900">
                                <td colspan="9" class="px-6 py-3">
                                    @if($project->tasks->count())
                                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                            @foreach($project->tasks as $task)
                                                <div
                                                    class="bg-white dark:bg-gray-800 shadow rounded p-3 flex flex-col justify-between">
                                                    <div>
                                                        <h3 class="font-semibold">{{ $task->task_name }}</h3>

                                                        <!-- Status Dropdown -->
                                                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1">
        <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="Ongoing" {{ $task->status == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
        <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>
</form>
                                                        <!-- Assigned-to Dropdown -->
                                                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="mt-2">
                                                            @csrf
                                                            @method('PUT')
                                                            <select name="assigned_to" onchange="this.form.submit()"
                                                                class="border rounded px-2 py-1 w-full text-sm">
                                                                <option value="">-- Assign User --</option>
                                                                @foreach(\App\Models\User::all() as $user)
                                                                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                                                                        {{ $user->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </form>

                                                    </div>

                                                    <!-- Task Actions -->
                                                    <div class="flex mt-2 gap-2">
                                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                                            class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm w-full text-center">Edit</a>

                                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline w-full">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm w-full"
                                                                onclick="return confirm('Delete this task?')">Delete</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-500">No tasks yet. 
                                            <a href="{{ route('tasks.create', $project->id) }}" class="text-blue-600 underline">Add Task</a>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                    No projects found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>