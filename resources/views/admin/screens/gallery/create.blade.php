@extends('admin.layouts.app')

@section('title', 'Upload Artwork — LUMEN ATELIER Admin')
@section('page-kicker', 'Photo Gallery')
@section('page-title', 'Upload Artwork')

@section('content')
<form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.screens.gallery._form', [
        'heading' => 'New Gallery Artwork',
        'submitLabel' => 'Publish Artwork',
    ])
</form>
@endsection
