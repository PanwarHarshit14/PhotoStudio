@extends('admin.layouts.app')

@section('title', 'Add Service — LUMEN ATELIER Admin')
@section('page-kicker', 'Studio Services')
@section('page-title', 'Create Service')

@section('content')
<form action="{{ route('admin.service.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.screens.service._form', [
        'heading' => 'New Studio Service',
        'submitLabel' => 'Create Service',
    ])
</form>
@endsection
