@extends('layouts.app')
@section('content')
<x-static-page-layout
    :title="__('messages.privacy')"
    :page="$page ?? null"
    :sections="$sections ?? collect()"
    :breadcrumbs="$seo->getBreadcrumbs()"
    :fallback-text="__('messages.privacy_default_text')"
/>
@endsection
