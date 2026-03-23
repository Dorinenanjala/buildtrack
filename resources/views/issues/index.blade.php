<x-app-layout>

<div class="max-w-6xl mx-auto p-6">

<h2 class="text-2xl font-bold mb-6">Issues</h2>

<a href="{{ route('issues.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
+ Create Issue
</a>

<table class="w-full border mt-4">

<thead class="bg-gray-200">
<tr>
<th class="p-2 border">Project</th>
<th class="p-2 border">Title</th>
<th class="p-2 border">Task</th>
<th class="p-2 border">Priority</th>
<th class="p-2 border">Status</th>
<th class="p-2 border">Action</th>
</tr>
</thead>

<tbody>

@foreach($issues as $issue)

<tr>
<td class="p-2 border">{{ $issue->project->project_name }}</td>

<td class="p-2 border">{{ $issue->title }}</td>

<td class="p-2 border">
{{ $issue->task->title ?? 'None' }}
</td>

<td class="p-2 border">{{ $issue->priority }}</td>

<td class="p-2 border">{{ $issue->status }}</td>

<td class="p-2 border">

<a href="{{ route('issues.status',[$issue->id,'In Progress']) }}"
class="bg-yellow-500 text-white px-2 py-1 rounded mr-2">
Start
</a>

<a href="{{ route('issues.status',[$issue->id,'Resolved']) }}"
class="bg-green-600 text-white px-2 py-1 rounded">
Resolve
</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</x-app-layout>