<x-app-layout>

<h2 class="text-xl font-bold mb-4">Create Issue</h2>

<form method="POST" action="{{ route('issues.store') }}">
@csrf

<div class="mb-3">
<label>Project</label>
<select name="project_id" class="border p-2">
@foreach($projects as $project)
<option value="{{ $project->id }}">{{ $project->project_name }}</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="border p-2 w-full">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="border p-2 w-full"></textarea>
</div>

<div class="mb-3">
<label>Priority</label>
<select name="priority" class="border p-2">
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>
</div>

<button class="bg-blue-500 text-white px-4 py-2 rounded">
Create Issue
</button>
<div class="mb-4">
<label class="block">Linked Task</label>

<select name="task_id" class="border p-2 w-full">

<option value="">None</option>

@foreach($tasks as $task)
<option value="{{ $task->id }}">
{{ $task->title }}
</option>
@endforeach

</select>
</div>

</form>

</x-app-layout>