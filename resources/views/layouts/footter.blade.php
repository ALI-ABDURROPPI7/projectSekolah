<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="container mx-auto px-4 py-8 grid md:grid-cols-3 gap-8">
        {{-- Kolom 1 --}}
        <div>
            <h4 class="text-lg font-bold text-white mb-3">Tentang Kami</h4>
            <p class="text-sm leading-relaxed">
                SMP Integral Luqman Al Hakim <br>
                Pesantren Hidayatullah Surabaya. <br>
                Melahirkan generasi Qur’ani yang berkarakter integral.
            </p>
        </div>

        {{-- Kolom 2 --}}
        <div>
            <h4 class="text-lg font-bold text-white mb-3">Menu</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ url('/') }}" class="hover:text-white">Home</a></li>
                <li><a href="{{ url('/tentang') }}" class="hover:text-white">Tentang Kami</a></li>
                <li><a href="{{ url('/program') }}" class="hover:text-white">Program</a></li>
                <li><a href="{{ url('/informasi') }}" class="hover:text-white">Informasi</a></li>
                <li><a href="{{ url('/kontak') }}" class="hover:text-white">Kontak</a></li>
            </ul>
        </div>

        {{-- Kolom 3 --}}
        <div>
            <h4 class="text-lg font-bold text-white mb-3">Kontak</h4>
            <p class="text-sm">
                📍 Jl. Contoh No. 123, Surabaya <br>
                📞 +62 812-1234-5678 <br>
                ✉️ info@sekolah.com
            </p>
            <div class="flex space-x-4 mt-3">
                <a href="#" class="hover:text-white">🌐</a>
                <a href="#" class="hover:text-white">📘</a>
                <a href="#" class="hover:text-white">🐦</a>
            </div>
        </div>
    </div>

    <div class="bg-gray-800 text-center py-3 text-sm text-gray-400">
        © {{ date('Y') }} SMP Integral Luqman Al Hakim - All rights reserved.
    </div>
</footer>
