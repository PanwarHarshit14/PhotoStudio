@extends('admin.layouts.app')

@section('title', 'Edit Service — LUMEN ATELIER Admin')
@section('page-kicker', 'Studio Services')
@section('page-title', 'Edit Service')

@section('content')
<form action="{{ route('admin.service.update', $service) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.screens.service._form', [
        'heading' => $service->title,
        'submitLabel' => 'Save Service',
    ])
</form>
@endsection
