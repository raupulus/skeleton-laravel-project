@extends('layouts.app')
@section('content')
<x-static-page-layout
    :title="__('messages.cookies')"
    :page="$page ?? null"
    :sections="$sections ?? collect()"
    :breadcrumbs="$seo->getBreadcrumbs()"
    :fallback-text="__('messages.cookies_default_text')"
/>
@endsection
