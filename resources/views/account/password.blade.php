@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page_title', 'Ganti Password Akun')
@section('page_subtitle', 'Perbarui kata sandi akun Anda untuk menjaga keamanan akses sistem.')

@section('content')
    <div class="max-w-lg">
        <section class="airbnb-card p-6 sm:p-7">
            <div class="pb-4 mb-5 border-b border-border-soft flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-near-black heading-feature">Keamanan Akun</h2>
                    <p class="text-xs text-secondary-gray mt-0.5">
                        Username aktif: <strong class="text-near-black">{{ auth()->user()->username }}</strong>
                    </p>
                </div>
            </div>

            <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-near-black mb-1.5">Password Saat Ini</label>
                    <div class="relative">
                        <input id="current_password"
                               name="current_password"
                               type="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan password saat ini"
                               class="input-airbnb pr-12">
                        <button type="button"
                                data-password-toggle="current_password"
                                aria-label="Lihat password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-secondary-gray hover:text-near-black">
                            <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="change_new_password" class="block text-sm font-semibold text-near-black mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input id="change_new_password"
                               name="password"
                               type="password"
                               required
                               minlength="4"
                               autocomplete="new-password"
                               placeholder="Minimal 4 karakter"
                               class="input-airbnb pr-12">
                        <button type="button"
                                data-password-toggle="change_new_password"
                                aria-label="Lihat password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-secondary-gray hover:text-near-black">
                            <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="change_new_password_confirmation" class="block text-sm font-semibold text-near-black mb-1.5">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input id="change_new_password_confirmation"
                               name="password_confirmation"
                               type="password"
                               required
                               minlength="4"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="input-airbnb pr-12">
                        <button type="button"
                                data-password-toggle="change_new_password_confirmation"
                                aria-label="Lihat password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-secondary-gray hover:text-near-black">
                            <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary-dark motion-press min-h-[44px] px-6 py-2.5 text-sm">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/password-toggle.js') }}"></script>
@endpush
