@php
    $successMsg = session('success') ?? session('success_password') ?? session('success_domain');
    $errorMsg   = session('error');
    $hasMsg     = $successMsg || $errorMsg;
@endphp

@if ($hasMsg)
<div x-data="{ show: true }"
     x-show="show"
     x-init="setTimeout(() => show = false, 3500)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-x-6"
     x-transition:enter-end="opacity-100 translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-x-0"
     x-transition:leave-end="opacity-0 translate-x-6"
     class="fixed top-4 right-4 z-[60] max-w-sm space-y-2"
     style="pointer-events: none;">

    @if ($successMsg)
    <div class="flex items-center gap-3 bg-white border border-green-200 text-green-800 text-sm font-medium
                rounded-xl px-4 py-3 shadow-lg"
         style="pointer-events: auto;">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-600" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </span>
        <span class="flex-1">{{ $successMsg }}</span>
        <button @click="show = false"
                class="text-green-400 hover:text-green-600 transition shrink-0 ml-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    @if ($errorMsg)
    <div class="flex items-center gap-3 bg-white border border-red-200 text-red-800 text-sm font-medium
                rounded-xl px-4 py-3 shadow-lg"
         style="pointer-events: auto;">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-600" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </span>
        <span class="flex-1">{{ $errorMsg }}</span>
        <button @click="show = false"
                class="text-red-400 hover:text-red-600 transition shrink-0 ml-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

</div>
@endif
