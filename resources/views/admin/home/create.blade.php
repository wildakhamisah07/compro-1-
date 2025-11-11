@extends('admin.app')
@section('title','Home Create')
@section('content')
@if ($errors->any())
@foreach ($errors->all() as $error )
<h1>{{$error}}</h1>

@endforeach

@endif
<form action="{{ route('homeadmin.store') }}" method="post" enctype="multipart/form-data">
    {{-- get = utk nampilin nya
    store = utk input datanya --}}
@csrf
<div class="mb-2">
    <label for="" class="form-label">Image</label>
    <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
</div>
<div class="mb-2">
    <label class="form-label">Subtitle</label>
    <input type="text" class="form-control" name="subtitle">
</div>
<div class="mb-2">
    <label class="form-label">Title</label>
    <input type="text" class="form-control" name="title">
</div>
<div class="mb-2">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" cols="30" rows="5"></textarea>
</div>
<button type="submit" class="btn btn-info">ADD</button>
<a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
{{-- <a href="{{ url(homeadmin) }}" -- bisa milih backny yg mana --}}
</form>
@endsection
