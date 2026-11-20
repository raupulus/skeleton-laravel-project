@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="403" :message="__('messages.error_403_title')" color-class="text-amber-600" />
@endsection
