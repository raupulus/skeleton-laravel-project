@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="503" :message="__('messages.error_503_title')" color-class="text-gray-700" />
@endsection
