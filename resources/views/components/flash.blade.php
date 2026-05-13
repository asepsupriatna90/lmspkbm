{{-- Flash Messages Component --}}
@props([
    'position' => 'top',
    'dismissible' => true,
    'autoHide' => false,
    'duration' => 5000
])

<div
    x-data="{
        show: true,
        autoHide: {{ $autoHide ? 'true' : 'false' }},
        duration: {{ $duration }},
        init() {
            if (this.autoHide) {
                setTimeout(() => this.show = false, this.duration);
            }
        }
    }"
    class="space-y-3"
>
    {{-- Status Success --}}
    @if(session('status'))
        <div
            x-show="show"
            x-transition
            class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50"
            role="alert"
        >
            <i class="fas fa-check-circle text-green-400 mr-3"></i>
            <span class="sr-only">Info</span>
            <div>{{ session('status') }}</div>
            @if($dismissible)
                <button
                    @click="show = false"
                    type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex h-8 w-8"
                >
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
    @endif

    {{-- Success --}}
    @if(session('success'))
        <div
            x-show="show"
            x-transition
            class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50"
            role="alert"
        >
            <i class="fas fa-check-circle text-green-400 mr-3"></i>
            <span class="sr-only">Success</span>
            <div>{{ session('success') }}</div>
            @if($dismissible)
                <button
                    @click="show = false"
                    type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex h-8 w-8"
                >
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
    @endif

    {{-- Error --}}
    @if(session('error') || $errors->any())
        <div
            x-show="show"
            x-transition
            class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50"
            role="alert"
        >
            <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
            <span class="sr-only">Error</span>
            <div>
                @if(session('error'))
                    {{ session('error') }}
                @else
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                @endif
            </div>
            @if($dismissible)
                <button
                    @click="show = false"
                    type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex h-8 w-8"
                >
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
    @endif

    {{-- Warning --}}
    @if(session('warning'))
        <div
            x-show="show"
            x-transition
            class="flex items-center p-4 mb-4 text-sm text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50"
            role="alert"
        >
            <i class="fas fa-exclamation-triangle text-yellow-400 mr-3"></i>
            <span class="sr-only">Warning</span>
            <div>{{ session('warning') }}</div>
            @if($dismissible)
                <button
                    @click="show = false"
                    type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-yellow-50 text-yellow-500 rounded-lg focus:ring-2 focus:ring-yellow-400 p-1.5 hover:bg-yellow-200 inline-flex h-8 w-8"
                >
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
    @endif

    {{-- Info --}}
    @if(session('info'))
        <div
            x-show="show"
            x-transition
            class="flex items-center p-4 mb-4 text-sm text-blue-800 border border-blue-300 rounded-lg bg-blue-50"
            role="alert"
        >
            <i class="fas fa-info-circle text-blue-400 mr-3"></i>
            <span class="sr-only">Info</span>
            <div>{{ session('info') }}</div>
            @if($dismissible)
                <button
                    @click="show = false"
                    type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-blue-50 text-blue-500 rounded-lg focus:ring-2 focus:ring-blue-400 p-1.5 hover:bg-blue-200 inline-flex h-8 w-8"
                >
                    <i class="fas fa-times"></i>
                </button>
            @endif
        </div>
    @endif
</div>