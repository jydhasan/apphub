@extends('layout')
@section('content')
<form class="row" method="get" action="/">
  <input name="q" value="{{ request('q') }}" placeholder="Search apps and projects">
  <select name="type"><option value="">All types</option>
  @foreach(\App\Models\Project::TYPES as $k=>$l)<option value="{{ $k }}" @selected(request('type')==$k)>{{ $l }}</option>@endforeach</select>
  <button class="pri" type="submit">Search</button>
</form>
<div class="grid">
@forelse($projects as $p)
  <div class="card"><h2><a href="/p/{{ $p->slug }}">{{ $p->name }}</a></h2>
  <div class="mut"><span class="tag">{{ \App\Models\Project::TYPES[$p->type] }}</span> {{ $p->version ? 'v'.$p->version : '' }} {{ $p->file_size }}</div>
  <p>{{ Str::limit($p->description, 120) }}</p>
  <div><a class="btn pri" href="/p/{{ $p->slug }}/download">{{ $p->type=='web' ? 'Open' : 'Download' }}</a>
  <a class="btn" href="/p/{{ $p->slug }}">Details</a></div></div>
@empty <p>Nothing found.</p> @endforelse
</div>{{ $projects->links() }}
@endsection
