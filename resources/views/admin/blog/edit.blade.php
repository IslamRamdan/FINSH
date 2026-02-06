@extends('adminlte::page')

@section('title', 'تعديل المقال')

@section('content_header')
    <h1>تعديل المقال</h1>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- عنوان عربي --}}
                <div class="form-group">
                    <label>عنوان المقال (عربي)</label>
                    <input type="text" name="title_er" class="form-control" value="{{ old('title_er', $blog->title_er) }}"
                        required>
                </div>

                {{-- عنوان إنجليزي --}}
                <div class="form-group mt-3">
                    <label>عنوان المقال (English)</label>
                    <input type="text" name="title_en" class="form-control"
                        value="{{ old('title_en', $blog->title_en) }}" required>
                </div>

                {{-- محتوى عربي --}}
                <div class="form-group mt-3">
                    <label>المحتوى (عربي)</label>
                    <textarea id="content_er" name="content_er" required>
                        {{ old('content_er', $blog->content_er) }}
                    </textarea>
                </div>

                {{-- محتوى إنجليزي --}}
                <div class="form-group mt-3">
                    <label>المحتوى (English)</label>
                    <textarea id="content_en" name="content_en" required>
                        {{ old('content_en', $blog->content_en) }}
                    </textarea>
                </div>

                {{-- الصورة الحالية --}}
                <div class="form-group mt-3">
                    <label>الصورة الحالية</label><br>
                    @if ($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" width="150" class="mb-2">
                    @else
                        <p class="text-muted">لا توجد صورة</p>
                    @endif
                </div>

                {{-- تغيير الصورة --}}
                <div class="form-group mt-3">
                    <label>تغيير الصورة</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button class="btn btn-success mt-4" type="submit">
                    تحديث المقال
                </button>

            </form>

        </div>
    </div>

@stop

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#content_er').summernote({
                height: 250,
                lang: 'ar-AR',
                placeholder: 'اكتب محتوى المقال بالعربي'
            });

            $('#content_en').summernote({
                height: 250,
                placeholder: 'Write article content in English'
            });

        });
    </script>
@stop
