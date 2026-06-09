@extends('layouts.admin')

@section('title', __('settings_page'))
@section('header-title', __('system_settings_page'))

@section('content')
<form method="POST" action="{{ route('dashboard.settings.save') }}" id="settingsForm">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- __('left_column_main_settings') --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- __('general_section') --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa fa-cog text-primary"></i> {{ __('general_settings') }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('system_name') }}</label>
                        <input type="text" name="app_name" value="{{ \App\Models\Setting::get('app_name', 'Pro Booking') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('system_description') }}</label>
                        <input type="text" name="app_description" value="{{ \App\Models\Setting::get('app_description', 'نظام حجز المكاتب والموظفين المؤقتين') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('contact_phone') }}</label>
                        <input type="text" name="contact_phone" value="{{ \App\Models\Setting::get('contact_phone', '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="05xxxxxxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('contact_email') }}</label>
                        <input type="email" name="contact_email" value="{{ \App\Models\Setting::get('contact_email', '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="info@example.com">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('contact_address') }}</label>
                        <input type="text" name="contact_address" value="{{ \App\Models\Setting::get('contact_address', '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="المملكة العربية السعودية">
                    </div>
                </div>
            </div>

            {{-- __('appearance_theme') --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa fa-palette text-primary"></i> {{ __('appearance_theme') }}
                </h3>

                {{-- الوضع (داكن/فاتح) --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('display_mode') }}</label>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="theme_mode" value="light" {{ \App\Models\Setting::get('theme_mode', 'light') == 'light' ? 'checked' : '' }} class="hidden peer" onchange="applyThemeMode('light')">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-4 text-center transition hover:border-gray-300">
                                <i class="fa fa-sun text-2xl text-amber-500 mb-2 block"></i>
                                <p class="text-sm font-medium">{{ __('light_mode') }}</p>
                                <p class="text-xs text-gray-400">{{ __('light_mode_desc') }}</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="theme_mode" value="dark" {{ \App\Models\Setting::get('theme_mode', 'light') == 'dark' ? 'checked' : '' }} class="hidden peer" onchange="applyThemeMode('dark')">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-4 text-center transition hover:border-gray-300">
                                <i class="fa fa-moon text-2xl text-indigo-500 mb-2 block"></i>
                                <p class="text-sm font-medium">{{ __('dark_mode') }}</p>
                                <p class="text-xs text-gray-400">{{ __('dark_mode_desc') }}</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="theme_mode" value="auto" {{ \App\Models\Setting::get('theme_mode', 'light') == 'auto' ? 'checked' : '' }} class="hidden peer" onchange="applyThemeMode('auto')">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-4 text-center transition hover:border-gray-300">
                                <i class="fa fa-adjust text-2xl text-gray-500 mb-2 block"></i>
                                <p class="text-sm font-medium">{{ __('auto_mode') }}</p>
                                <p class="text-xs text-gray-400">{{ __('auto_mode_desc') }}</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- اللون الأساسي --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('primary_color_site') }}</label>
                    <div class="flex flex-wrap gap-3">
                        @php
                        $colors = [
                            'indigo' => ['#6366f1', 'Indigo'],
                            'blue' => ['#3b82f6', 'Blue'],
                            'purple' => ['#8b5cf6', 'Purple'],
                            'pink' => ['#ec4899', 'Pink'],
                            'red' => ['#ef4444', 'Red'],
                            'orange' => ['#f97316', 'Orange'],
                            'green' => ['#22c55e', 'Green'],
                            'teal' => ['#14b8a6', 'Teal'],
                            'cyan' => ['#06b6d4', 'Cyan'],
                            'slate' => ['#475569', 'Slate'],
                        ];
                        $currentColor = \App\Models\Setting::get('primary_color', 'indigo');
                        @endphp
                        @foreach($colors as $key => $hex)
                        <label class="cursor-pointer">
                            <input type="radio" name="primary_color" value="{{ $key }}" {{ $currentColor == $key ? 'checked' : '' }} class="hidden peer" onchange="applyPrimaryColor('{{ $key }}')">
                            <div class="peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-primary w-10 h-10 rounded-full transition-all border-2 border-white shadow-md" style="background: {{ $hex[0] }}"></div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- شفافية الـ Sidebar --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('sidebar_style') }}</label>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="sidebar_style" value="solid" {{ \App\Models\Setting::get('sidebar_style', 'solid') == 'solid' ? 'checked' : '' }} class="hidden peer">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-3 text-center transition">
                                <div class="w-8 h-6 bg-slate-800 rounded mx-auto mb-1"></div>
                                <p class="text-xs font-medium">{{ __('solid_sidebar') }}</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="sidebar_style" value="glass" {{ \App\Models\Setting::get('sidebar_style', 'solid') == 'glass' ? 'checked' : '' }} class="hidden peer">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-3 text-center transition">
                                <div class="w-8 h-6 bg-slate-800/70 rounded mx-auto mb-1 backdrop-blur"></div>
                                <p class="text-xs font-medium">{{ __('glass_sidebar') }}</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- حجم الخط --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('font_size') }}</label>
                    <div class="flex gap-3">
                        @foreach(['small' => __('small_font'), 'normal' => __('normal_font'), 'large' => __('large_font')] as $val => $label)
                        <label class="cursor-pointer flex-1">
                            <input type="radio" name="font_size" value="{{ $val }}" {{ \App\Models\Setting::get('font_size', 'normal') == $val ? 'checked' : '' }} class="hidden peer">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 rounded-xl p-3 text-center transition">
                                <p class="text-{{ $val == 'small' ? 'xs' : ($val == 'large' ? 'lg' : 'sm') }} font-medium">{{ $label }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- نصف الزوايا --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('border_style') }}</label>
                    <div class="flex gap-3">
                        @foreach(['none' => __('no_border'), 'rounded' => __('rounded_border'), 'sharp' => __('sharp_border')] as $val => $label)
                        <label class="cursor-pointer flex-1">
                            <input type="radio" name="border_radius" value="{{ $val }}" {{ \App\Models\Setting::get('border_radius', 'rounded') == $val ? 'checked' : '' }} class="hidden peer">
                            <div class="peer-checked:border-primary peer-checked:bg-primary/5 border-2 border-gray-200 p-3 text-center transition
                                {{ $val == 'rounded' ? 'rounded-xl' : ($val == 'sharp' ? 'rounded-none' : 'rounded-sm') }}">
                                <p class="text-sm font-medium">{{ $label }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

{{-- __('email_settings_smtp') --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa fa-envelope text-primary"></i> {{ __('email_settings_smtp') }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Host</label>
                        <input type="text" name="smtp_host" value="{{ \App\Models\Setting::get('smtp_host', '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="smtp.gmail.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Port</label>
                        <input type="text" name="smtp_port" value="{{ \App\Models\Setting::get('smtp_port', '587') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="587">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('smtp_username') }}</label>
                        <input type="text" name="smtp_username" value="{{ \App\Models\Setting::get('smtp_username', '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('smtp_password') }}</label>
                        <input type="password" name="smtp_password" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="{{ __('leave_empty_no_change') }}">
                    </div>
                </div>
            </div>

{{-- __('booking_settings') --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa fa-calendar text-primary"></i> {{ __('booking_settings') }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('service_fee_percent') }}</label>
                        <input type="number" name="service_fee_percent" value="{{ \App\Models\Setting::get('service_fee_percent', '5') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" min="0" max="50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('tax_percent') }}</label>
                        <input type="number" name="tax_percent" value="{{ \App\Models\Setting::get('tax_percent', '15') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" min="0" max="30">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('min_hours') }}</label>
                        <input type="number" name="min_hours" value="{{ \App\Models\Setting::get('min_hours', '1') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" min="1" max="24">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('max_hours') }}</label>
                        <input type="number" name="max_hours" value="{{ \App\Models\Setting::get('max_hours', '12') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" min="1" max="24">
                    </div>
                </div>
            </div>
        </div>

{{-- __('right_column_preview') --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa fa-eye text-primary"></i> {{ __('live_preview') }}
                </h3>
                <div id="previewBox" class="rounded-xl border border-gray-200 p-4 transition-all">
                    <div class="w-full h-8 rounded-lg bg-primary mb-3"></div>
                    <div class="w-3/4 h-4 rounded bg-gray-200 mb-2"></div>
                    <div class="w-1/2 h-4 rounded bg-gray-200 mb-4"></div>
                    <div class="flex gap-2">
                        <div class="w-16 h-6 rounded bg-primary"></div>
                        <div class="w-16 h-6 rounded bg-gray-200"></div>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm text-gray-500">
                    <div class="flex justify-between">
                        <span>{{ __('theme_preview') }}:</span>
                        <span id="previewMode" class="font-medium text-gray-800">{{ __('light_mode') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>{{ __('primary_color_preview') }}:</span>
                        <span id="previewColor" class="font-medium text-gray-800">Indigo</span>
                    </div>
                    <div class="flex justify-between">
                        <span>{{ __('font_size_preview') }}:</span>
                        <span id="previewFont" class="font-medium text-gray-800">{{ __('normal_font') }}</span>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white py-3 rounded-xl font-bold text-sm transition shadow-lg shadow-primary/25">
                <i class="fa fa-save ml-2"></i> {{ __('save_all_settings') }}
            </button>

            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                <p class="text-blue-600 text-sm"><i class="fa fa-info-circle ml-1"></i> {{ __('settings_applied_notice') }}</p>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
const colorNames = {
    indigo: 'Indigo', blue: 'Blue', purple: 'Purple', pink: 'Pink',
    red: 'Red', orange: 'Orange', green: 'Green', teal: 'Teal', cyan: 'Cyan', slate: 'Slate'
};
const colorHex = {
    indigo: '#6366f1', blue: '#3b82f6', purple: '#8b5cf6', pink: '#ec4899',
    red: '#ef4444', orange: '#f97316', green: '#22c55e', teal: '#14b8a6', cyan: '#06b6d4', slate: '#475569'
};
const fontSizes = { small: '{{ __('small_font_js') }}', normal: '{{ __('normal_font_js') }}', large: '{{ __('large_font_js') }}' };

function applyThemeMode(mode) {
    document.getElementById('previewMode').textContent = mode == 'dark' ? '{{ __('dark_mode_js') }}' : (mode == 'auto' ? '{{ __('auto_mode_js') }}' : '{{ __('light_mode_js') }}');
    const box = document.getElementById('previewBox');
    box.classList.toggle('bg-gray-900', mode === 'dark');
    box.classList.toggle('text-white', mode === 'dark');
}

function applyPrimaryColor(color) {
    document.getElementById('previewColor').textContent = colorNames[color] || color;
    document.querySelectorAll('#previewBox .bg-primary').forEach(el => {
        el.style.background = colorHex[color];
    });
}

document.querySelectorAll('input[name="font_size"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('previewFont').textContent = fontSizes[r.value];
    });
});
</script>
@endpush
@endsection