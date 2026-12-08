@extends('layouts.app')

@section('full_title', $page->meta_title ?: $page->title . ' | ' . setting('site_name', config('app.name')))
@section('meta_description', $page->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $page->content)), 155, ''))
@section('meta_keywords', $page->meta_keywords)
@section('canonical', $page->canonical_url ?: url()->current())

@section('content')

<div class="breadcrumb-kkt">
    <div class="container">
        <nav>
            <ol class="breadcrumb mb-0" style="font-size:.84rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active">
                    {{ $page->title }}
                </li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10">
                <div class="page-content">
                    {!! $page->content !!}
                </div>

            </div>

        </div>

    </div>
</section>

@endsection