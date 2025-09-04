@extends('layouts.app')

@section('title', 'About Page')

@section('content')
    <div>
        <h1 class="text-8xl font-bold tracking-wider">
            About Page
        </h1>

        <div class="text-left mt-10 space-y-6">
            <h1 class="text-2xl font-bold tracking-wider">
                CCS General Objectives
            </h1>
            <p>
                Produce globally skilled, ethically upright and socially responsible computing professionals adaptable to technological and social changes, responsive to sustainable development of the region and beyond.
            </p>
        </div>

        <div class="text-left mt-10 space-y-6">
            <h1 class="text-2xl font-bold tracking-wider">
                Specific Objectives:
            </h1>
            <ol class="list-decimal pl-6 space-y-4">
                <li> Provide quality education in computing concepts and theories, hardware and software technologies responsive to industry demand.</li>
                <li> Integrate professional, ethical and legal practices in the utilization of computer technology.</li>
                <li> Cultivate the desire to continually engage in relevant research and development as a computing professional.</li>
                <li> Generate responsive computing solutions that bring transformative impact to society.</li>
            </ol>
        </div>

    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("About Page Loaded");
        });
    </script>
@endsection
