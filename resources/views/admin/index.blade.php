@extends('layout')
@section('content')
<p><a class="btn pri" href="/admin/projects/create">Add project</a>
<form method="post" action="/admin/logout" style="display:inline">@csrf<button type="submit">Log out</button></form></p>
<table><tr><th>Name</th><th>Type</th><th>Downloads</th><th>Status</th><th></th></tr>
@foreach($projects as $p)
<tr><td>{{ $p->name }}</td><td>{{ \App\Models\Project::TYPES[$p->type] }}</td><td>{{ $p->downloads }}</td>
<td>{{ $p->published ? 'Live' : 'Hidden' }}</td>
<td><a class="btn" href="/admin/projects/{{ $p->id }}/edit">Edit</a>
<form method="post" action="/admin/projects/{{ $p->id }}" style="display:inline" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button type="submit">Delete</button></form></td></tr>
@endforeach</table>
@endsection
