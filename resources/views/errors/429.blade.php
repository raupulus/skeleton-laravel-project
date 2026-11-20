@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="429" :message="__('messages.error_429_title')" color-class="text-amber-600" />
@endsection
