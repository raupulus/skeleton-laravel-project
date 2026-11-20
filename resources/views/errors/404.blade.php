@extends('layouts.app')
@section('robots', 'noindex,nofollow')
@section('content')
<x-error-page code="404" :message="__('messages.error_404_title')" />
@endsection
