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
    class=""
>
    @php
        $types = ['status' => session('status'), 'success' => session('success'), 'error' => session('error'), 'warning' => session('warning'), 'info' => session('info')];
    @endphp

    @foreach($types as $key => $message)
        @if($message || ($key === 'error' && $errors->any()))
            @php
                $variant = match($key) {
                    'success' => 'success',
                    'error' => 'danger',
                    'warning' => 'warning',
                    'info' => 'info',
                    default => 'info'
                };
            @endphp

            <div x-show="show" x-transition class="alert alert-{{ $variant }} d-flex align-items-start justify-content-between mb-3" role="alert">
                <div>
                    @if($key === 'error' && $errors->any())
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    @else
                        <div>{{ $message }}</div>
                    @endif
                </div>

                @if($dismissible)
                    <button @click="show = false" type="button" class="btn-close ms-3" aria-label="Close"></button>
                @endif
            </div>
        @endif
    @endforeach
</div>