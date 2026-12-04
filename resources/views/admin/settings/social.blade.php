@extends('layouts.admin')

@section('title', 'Pengaturan Media Sosial')
@section('page_title', 'Pengaturan Media Sosial')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.settings.social.update') }}" method="POST" data-loading-form class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="instagram_url" class="block text-sm font-semibold text-slate-800 mb-1.5">Link Instagram</label>
                <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}"
                       placeholder="https://instagram.com/tokogenz.id"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            </div>

            <div>
                <label for="tiktok_url" class="block text-sm font-semibold text-slate-800 mb-1.5">Link TikTok</label>
                <input id="tiktok_url" type="url" name="tiktok_url" value="{{ old('tiktok_url', $setting->tiktok_url) }}"
                       placeholder="https://tiktok.com/@tokogenz.id"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Media Sosial
                </button>
            </div>
        </form>
    </div>
@endsection
