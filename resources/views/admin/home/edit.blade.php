@extends('admin.app')
@section('title','Home Update')
@section('content')
@if ($errors->any())
@foreach ($errors->all() as $error )
<h1>{{$error}}</h1>

@endforeach

@endif
<form action="{{ route('homeadmin.update',$home->id) }}" method="post" enctype="multipart/form-data">
    {{-- get = utk nampilin nya
    store = utk input datanya --}}
@csrf
@method('PUT')
<div class="mb-2">
    <label for="" class="form-label">Image</label>
    <div>
        <img src="{{ asset('storage/'.$home->image) }}" width="120" alt="">
    </div>
    <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
</div>
<div class="mb-2">
    <label class="form-label">Subtitle</label>
    <input type="text" class="form-control" value = "{{$home->subtitle}}" name="subtitle">
</div>
<div class="mb-2">
    <label class="form-label">Title</label>
    <input type="text" class="form-control" value = "{{$home->title}}" name="title">
</div>
<div class="mb-2">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" cols="30" rows="5">{{$home->description}}"</textarea>
</div>
<button type="submit" class="btn btn-info">UPDATE</button>
<a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
{{-- <a href="{{ url(homeadmin) }}" -- bisa milih backny yg mana --}}
</form>
@endsection
