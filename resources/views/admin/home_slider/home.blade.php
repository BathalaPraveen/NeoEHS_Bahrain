@extends('admin.layouts.layout')
@section('title', 'Home')
@section('pageurl', url('Home'))
@section('content')

<!-- Start::app-content -->
<div class="main-content app-content" style="background-color: #e3e3fd;">
    <div class="container ">
        <div class="text-center mt-3">
            <h1 id="line1" class="animated-text"></h1>
            <h1 id="line2" class="animated-text"></h1>
            <h1 id="line3" class="animated-text"></h1>
        </div>
        <div class="carousel-container mt-4 ps-4">
            @php
            $slider_imgs = getAllhomeSliderImg();
            @endphp

            @if (count($slider_imgs) > 0)
            <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner col-md-6 col-12">
                    @if (count($slider_imgs) === 1)
                    {{-- Single Image Slide --}}
                    <div class="carousel-item active" data-bs-interval="5000">
                        <div class="row justify-content-center p-3 col-md-6 col-12">
                            <img src="{{ asset($slider_imgs[0]->file_path) }}"
                                class="slider-image w-50"
                                alt="Slider Image">
                        </div>
                    </div>
                    @else
                    {{-- Show image pairs (overlapping) --}}
                    @for ($i = 0; $i < count($slider_imgs) - 1; $i++)
                        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}" data-bs-interval="5000">
                        <div class="row justify-content-center gx-0">
                            <div class="col-md-6 col-12 mb-3">
                                <img src="{{ asset($slider_imgs[$i]->file_path) }}"
                                    class="img-fluid w-100 h-100 object-fit-cover slider-image"
                                    alt="Image {{ $i + 1 }}">
                            </div>
                            <div class="col-md-6 col-12 mb-3">
                                <img src="{{ asset($slider_imgs[$i + 1]->file_path) }}"
                                    class="img-fluid w-100 h-100 object-fit-cover slider-image"
                                    alt="Image {{ $i + 2 }}">
                            </div>
                        </div>
                </div>
                @endfor

                @endif
            </div>

            @if (count($slider_imgs) > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-pill" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
                data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-pill" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            @endif
        </div>
        @endif
    </div>
</div>
</div>
<!-- End::app-content -->

<style>
    .animated-text {
        font-size: 2.0rem;
        font-weight: bold;
        color: #007bff;
        white-space: nowrap;
        overflow: hidden;
        border-right: 3px solid #007bff;
        display: inline-block;
        animation: blinkCursor 0.8s infinite;
    }

    @keyframes blinkCursor {
        50% {
            border-color: transparent;
        }
    }

    .carousel-container {
        max-width: 100%;
        /* margin: 0 auto; */
    }

    .slider-image {
        border-radius: 8px;
        /* max-height: 80vh; */
        height: 600px;
        max-width: 530px;
        object-fit: fill;
    }

    .text-center {
        text-align: start !important;
    }

    .carousel-control-prev {
        justify-content: flex-start;
        left: 0;
    }

    .carousel-control-next {
        justify-content: flex-end;
        margin-right: 38px;
        margin-bottom: 5px;
        right: 0;
    }
</style>
@endsection
