@extends('admin.app')
@section('title','Home Create')
@section('content')
@if ($errors->any())
@foreach ($errors->all() as $error )
<h1>{{$error}}</h1>

@endforeach

@endif
<form action="{{ route('aboutadmin.store') }}" method="post" enctype="multipart/form-data">
    {{-- get = utk nampilin nya
    store = utk input datanya --}}
@csrf
<div class="mb-2">
    <label for="" class="form-label">Image</label>
    <input type="file" class="form-control" name="image" accept=".jpg,.png,.jpeg">
</div>
<div class="mb-2">
    <label class="form-label">Title</label>
    <input type="text" class="form-control" name="subtitle">
</div>
<div class="mb-2">
    <label class="form-label">Features</label>
    <div id="featurewrap">
        <div class="feature-item d-flex w-50">
            <input type="text" class="form-control feature" placeholder="isi features">
            <br>
            <button type="button" class="removeFeature btn btn-danger">Remove</button>
            <button type="button" class="btn btn-primary" id="addFeature">ADD</button>
        </div>
    </div>
    <br>
</div>
<div class="mb-2">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" cols="30" rows="5"></textarea>
</div>
<button type="submit" class="btn btn-info">ADD</button>
<a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
{{-- <a href="{{ url(homeadmin) }}" -- bisa milih backny yg mana --}}
</form>
<script>
const wraper = document.querySelector('#featurewrap');
const addBtn = document.querySelector('#addFeature');

addBtn.addEventListener('click',function(){
const newInpt= document.createElement('div');
newInpt.classList.add('feature-item');
newInpt.innerHTML= `
<br><input type="text" class="form-control feature w-50 d-inline"
placeholder ="isi features"><button type="button" class="removeFeature btn btn-danger">Remove</button> `;
wraper.appendChild(newInpt);
});
</script>

@endsection
