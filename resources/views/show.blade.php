@extends('layout')
@section('title', $p->name)
@section('content')
<div class="box"><h1>{{ $p->name }}</h1>
<p class="mut"><span class="tag">{{ \App\Models\Project::TYPES[$p->type] }}</span> {{ $p->version ? 'v'.$p->version : '' }} {{ $p->file_size }} · {{ $p->downloads }} downloads</p>
<p style="white-space:pre-line">{{ $p->description }}</p>
<h3>How to install</h3><p>{{ \App\Models\Project::HELP[$p->type] }}</p>
<a class="btn pri" href="/p/{{ $p->slug }}/download">{{ $p->type=='web' ? 'Open web app' : 'Download' }}</a>
@if($p->source_url)<a class="btn" href="{{ $p->source_url }}" target="_blank" rel="noopener">Source code</a>@endif</div>
@endsection
