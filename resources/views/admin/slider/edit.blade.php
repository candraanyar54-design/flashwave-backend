@extends('layouts.app', ['title' => 'Edit Slider'])

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-edit"></i> EDIT SLIDER</h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>GAMBAR <small class="text-muted">(jpg, png, webp, svg | max: 5000KB)</small></label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>

                            @error('image')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror

                            <div class="mt-3 text-center">
                                <img src="{{ $slider->image }}" class="rounded" style="width:250px">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>JUDUL</label>
                            <input type="text" name="title" value="{{ old('title', $slider->title) }}"
                                class="form-control @error('title') is-invalid @enderror">
                            @error('title')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>DESKRIPSI</label>
                            <textarea name="description" rows="3"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $slider->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>LINK</label>
                            <input type="text" name="link" value="{{ old('link', $slider->link) }}"
                                class="form-control @error('link') is-invalid @enderror">
                            @error('link')
                            <div class="invalid-feedback" style="display: block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <button class="btn btn-primary mr-1" type="submit"><i class="fa fa-save"></i> UPDATE</button>
                        <a href="{{ route('admin.slider.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> KEMBALI</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
