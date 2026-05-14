@extends('layouts.app')

@section('title', $page->title)
@section('meta_description', strip_tags(substr($page->content, 0, 160)))

@section('content')

<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :links="[['label' => $page->title]]"/>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">{{ $page->title }}</h1>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed
                [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-gray-900 [&_h2]:mt-8 [&_h2]:mb-4
                [&_h3]:text-xl [&_h3]:font-semibold [&_h3]:text-gray-900 [&_h3]:mt-6 [&_h3]:mb-3
                [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_ul]:my-4
                [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-2 [&_ol]:my-4
                [&_p]:mb-5 [&_strong]:font-semibold
                [&_a]:text-brand-600 [&_a]:underline [&_a:hover]:text-brand-700">
        {!! $page->content !!}
    </div>
</div>

@endsection
