@extends('settings::layouts.admin')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-indigo-900 to-indigo-800 rounded-3xl p-8 text-white">
        <h1 class="text-3xl font-bold">{{ $title }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <p class="text-sm text-green-700">✓ {{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('settings.integration.update') }}" method="POST" class="space-y-8">
            @csrf
            
            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">SMTP Email</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="text" name="smtp_host" placeholder="SMTP Host" value="{{ $settings['smtp_host'] ?? '' }}" class="px-4 py-2 border border-slate-200 rounded-lg">
                    <input type="number" name="smtp_port" placeholder="Port" value="{{ $settings['smtp_port'] ?? 587 }}" class="px-4 py-2 border border-slate-200 rounded-lg">
                    <input type="text" name="smtp_username" placeholder="Username" value="{{ $settings['smtp_username'] ?? '' }}" class="px-4 py-2 border border-slate-200 rounded-lg">
                    <input type="password" name="smtp_password" placeholder="Password" value="{{ $settings['smtp_password'] ?? '' }}" class="px-4 py-2 border border-slate-200 rounded-lg">
                    <input type="email" name="smtp_from_address" placeholder="From Address" value="{{ $settings['smtp_from_address'] ?? '' }}" class="px-4 py-2 border border-slate-200 rounded-lg col-span-2">
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">WhatsApp Gateway</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3">
                        <input type="checkbox" name="whatsapp_gateway_enabled" value="1" {{ ($settings['whatsapp_gateway_enabled'] ?? false) ? 'checked' : '' }} class="w-4 h-4">
                        <span class="text-sm text-slate-700">Aktifkan WhatsApp Gateway</span>
                    </label>
                    <input type="text" name="whatsapp_api_key" placeholder="WhatsApp API Key" value="{{ $settings['whatsapp_api_key'] ?? '' }}" class="w-full px-4 py-2 border border-slate-200 rounded-lg">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan</button>
                <a href="{{ route('settings.index') }}" class="px-6 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection