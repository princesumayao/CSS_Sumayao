@extends('layouts.app')

@section('title', 'Contact Page')

@section('content')
    <div>
        <h1 class="text-8xl font-bold tracking-wider mb-10">
            Contact Us
        </h1>

        <ul role="list" class="grid gap-x-8 gap-y-12 sm:gap-y-16 xl:col-span-2">
            <li>
                <div class="flex items-center gap-x-6">
                    <a href="https://www.facebook.com/cspc.ccs" target="_blank">
                        <img
                            src="https://1.bp.blogspot.com/-S8HTBQqmfcs/XN0ACIRD9PI/AAAAAAAAAlo/FLhccuLdMfIFLhocRjWqsr9cVGdTN_8sgCPcBGAYYCw/s1600/f_logo_RGB-Blue_1024.png"
                            alt=""
                            class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5 hover:scale-110 transition-all duration-300"/>
                    </a>
                    <div>
                        <h3 class="text-2xl font-semibold tracking-tight text-gray-900">Facebook</h3>
                    </div>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-x-6">
                    <a href="https://mail.google.com/mail/u/0/#inbox/FMfcgzQcpdjrBVVwZBhdJdcdxRGkjHhV?compose=GTvVlcRzCbjhgfjGRlNgLszqWZSpwRRPNBChqjfSTwDscPRQDlvCxFzptbXBjDpcmpWQmzRZJsHpj" target="_blank">
                        <img
                            src="https://static.vecteezy.com/system/resources/previews/022/484/516/original/google-mail-gmail-icon-logo-symbol-free-png.png"
                            alt=""
                            class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5 hover:scale-110 transition-all duration-300"/>
                    </a>
                    <div>
                        <h3 class="text-2xl font-semibold tracking-tight text-gray-900">Gmail</h3>
                    </div>
                </div>
            </li>
            <li>
                <div class="flex items-center gap-x-6">
                    <a href="https://ccs.cspc.edu.ph/" target="_blank">
                        <img src="{{ asset('images/logoshi.svg') }}"
                             alt=""
                             class="size-16 rounded-full hover:scale-110 transition-all duration-300"/>
                    </a>

                    <div>
                        <h3 class="text-2xl font-semibold  text-gray-900">College of Computer Studies</h3>
                    </div>
                </div>
            </li>
        </ul>

    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact Page Loaded");
        });
    </script>
@endsection
