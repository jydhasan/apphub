@extends('layout')
@section('content')
<div class="box"><h2>{{ $p->exists ? 'Edit' : 'Add' }} project</h2>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<form method="post" enctype="multipart/form-data" action="{{ $p->exists ? '/admin/projects/'.$p->id : '/admin/projects' }}">
@csrf @if($p->exists) @method('PUT') @endif
<label>Name<input name="name" value="{{ old('name',$p->name) }}" required></label>
<label>Type<select name="type">@foreach(\App\Models\Project::TYPES as $k=>$l)<option value="{{ $k }}" @selected(old('type',$p->type)==$k)>{{ $l }}</option>@endforeach</select></label>
<label>Description<textarea name="description" rows="5" required>{{ old('description',$p->description) }}</textarea></label>
<label>Version<input name="version" value="{{ old('version',$p->version) }}"></label>
<label>Upload file (APK, EXE, MSI, ZIP, XLSM, INO...){{ $p->file_path ? ' - current: '.basename($p->file_path) : '' }}<input type="file" name="file"></label>
<label>Or external link (live web app or file URL)<input name="external_url" value="{{ old('external_url',$p->external_url) }}"></label>
<label>Source code link<input name="source_url" value="{{ old('source_url',$p->source_url) }}"></label>
<label><input type="checkbox" name="published" value="1" style="width:auto" @checked(old('published',$p->exists ? $p->published : true))> Show on website</label><br><br>
<button class="pri" type="submit">Save</button> <a class="btn" href="/admin/projects">Cancel</a></form></div>
@endsection
