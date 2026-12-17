@extends('admin.layouts.app')

@section('title', 'Edit Artwork — LUMEN ATELIER Admin')
@section('page-kicker', 'Photo Gallery')
@section('page-title', 'Edit Artwork')

@section('content')
<form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.screens.gallery._form', [
        'heading' => $gallery->title,
        'submitLabel' => 'Save Artwork',
    ])
</form>
@endsection
