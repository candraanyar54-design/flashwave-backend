@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit About Us</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $about->title }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ $about->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Visi</label>
            <textarea name="vision" class="form-control">{{ $about->vision }}</textarea>
        </div>

        <div class="mb-3">
            <label>Misi</label>
            <textarea name="mission" class="form-control">{{ $about->mission }}</textarea>
        </div>

        <div class="row">
            <div class="col">
                <label>Email</label>
                <input type="text" name="email" class="form-control" value="{{ $about->email }}">
            </div>
            <div class="col">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $about->phone }}">
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label>Foto</label>
            <input type="file" name="image" class="form-control">

            @if($about->image)
                <img src="{{ asset('storage/'.$about->image) }}" class="mt-2" width="200">
            @endif
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
