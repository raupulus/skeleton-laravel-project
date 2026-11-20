@extends('layouts.app')
@section('content')
<x-static-page-layout
    :title="__('messages.about')"
    :page="$page ?? null"
    :sections="$sections ?? collect()"
    :breadcrumbs="$seo->getBreadcrumbs()"
    max-width="max-w-7xl"
/>
@endsection
