<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Create Task for Project: {{ $project->project_name }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4 bg-white dark:bg-gray-800 p-6 rounded shadow">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Task Name</label>
                <input type="text" name="task_name" value="{{ old('task_name') }}" class="border rounded w-full px-3 py-2">
                @error('task_name') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Status</label>
                <select name="status" class="border rounded w-full px-3 py-2">
                    <option value="Pending" {{ old('status')=='Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Ongoing" {{ old('status')=='Ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="Completed" {{ old('status')=='Completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @error('status') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">Assigned To</label>
                <select name="assigned_to" class="border rounded w-full px-3 py-2">
                    <option value="">-- Select User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('assigned_to') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Create Task</button>
        </form>
    </div>
</x-app-layout>