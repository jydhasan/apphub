@extends('layout')
@section('content')
<div class="box" style="max-width:380px"><h2>Admin login</h2>
<form method="post" action="/admin/login">@csrf
<input type="password" name="password" placeholder="Password" autofocus>
@error('password')<p class="err">{{ $message }}</p>@enderror
<button class="pri" type="submit">Log in</button></form></div>
@endsection
