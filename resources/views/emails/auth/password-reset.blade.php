<x-mail::layout>
    <x-slot:header>
        <x-mail::header :url="$homeUrl">
            Supervisi Apps
        </x-mail::header>
    </x-slot:header>

# Halo, {{ $userName }}!

Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda di **Supervisi Apps**.

<x-mail::button :url="$resetUrl">
Atur Ulang Kata Sandi
</x-mail::button>

Tautan ini berlaku selama {{ $expiresIn }} menit. Jika Anda tidak meminta reset kata sandi, abaikan email ini.

<x-slot:subcopy>
    <x-mail::subcopy>
        Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
        <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
    </x-mail::subcopy>
</x-slot:subcopy>

<x-slot:footer>
    <x-mail::footer>
        © {{ date('Y') }} Supervisi Apps · RSUD Kepahiang
    </x-mail::footer>
</x-slot:footer>
</x-mail::layout>
