@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <div class="relative isolate px-6 pt-14 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl font-semibold tracking-tight text-balance text-gray-900 sm:text-7xl">Welcome to the College of Computer Studies</h1>
                <p class="mt-8 text-lg font-medium text-pretty text-gray-500 sm:text-xl/8">The BS Information Technology program includes the study of the utilization of both hardware and software technologies involving planning, installing, customizing, operating, managing and administering, and maintaining information technology infrastructure that provides computing solutions to address the needs of an organization.</p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a href="/about" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Get Started</a>
                    <a href="/contact" class="text-sm/6 font-semibold text-gray-900">Learn More</a>
                </div>
            </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Home Page Loaded");
        });
    </script>
@endsection
