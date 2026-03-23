<h1>Tasks</h1>

<a href="/tasks/create">Create Task</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Status</th>
</tr>

@foreach($tasks as $task)
<tr>
    <td>{{ $task->id }}</td>
    <td>{{ $task->title }}</td>
    <td>{{ $task->status }}</td>
</tr>
@endforeach

</table>