@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="419" :message="__('messages.error_419_title')" color-class="text-amber-600" />
@endsection
