@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="500" :message="__('messages.error_500_title')" color-class="text-red-600" />
@endsection
