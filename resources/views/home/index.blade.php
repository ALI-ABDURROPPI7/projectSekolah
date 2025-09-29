@extends('layouts.app')

@section('title','beranda')

@section('content')
<div class="hero">
    <h1>Selamat Datang di <span>SMP AL-Madinah</span></h1>
    <p>Membangun generasi Qur’ani yang <strong>cerdas</strong>, <strong>berkarakter</strong>, dan <strong>berprestasi</strong>.</p>
</div>

{{-- Section Profil Singkat --}}
<div id="profil" class="mt-5 d-flex gap-4 justify-content-center">
    <div class="card-box" style="width: 18rem;">
        <h3>Visi</h3>
        <p>Menjadi sekolah unggul yang membentuk generasi Islami, cerdas, berakhlak mulia, dan peduli lingkungan.</p>
    </div>
    <div class="card-box" style="width: 18rem;">
        <h3>Misi</h3>
        <p>Menyelenggarakan pendidikan berkualitas berbasis Al-Qur’an, teknologi, dan kearifan lokal.</p>
    </div>
    <div class="card-box" style="width: 18rem;">
        <h3>Prestasi</h3>
        <p>Siswa kami berhasil meraih juara dalam berbagai kompetisi akademik maupun non-akademik.</p>
    </div>
</div>

{{-- Berita Terbaru --}}
<div class="mt-5">
    <h2 class="text-center mb-4">Berita Terbaru</h2>
    <div class="d-flex gap-4 justify-content-center flex-wrap">
        <div class="card-box" style="width: 18rem;">
            <img src="https://source.unsplash.com/400x250/?school,student" alt="Berita 1" class="img-fluid rounded">
            <h3>Kegiatan Lomba Sains</h3>
            <p>Siswa-siswi berhasil meraih juara 1 dalam lomba sains tingkat provinsi.</p>
        </div>
        <div class="card-box" style="width: 18rem;">
            <img src="https://source.unsplash.com/400x250/?education,class" alt="Berita 2" class="img-fluid rounded">
            <h3>Pelatihan Guru</h3>
            <p>Guru mengikuti pelatihan teknologi pembelajaran untuk meningkatkan kualitas mengajar.</p>
        </div>
        <div class="card-box" style="width: 18rem;">
            <img src="https://source.unsplash.com/400x250/?students,library" alt="Berita 3" class="img-fluid rounded">
            <h3>Ekstrakurikuler Futsal</h3>
            <p>Tim futsal sekolah berhasil melaju ke babak final turnamen antar sekolah.</p>
        </div>
    </div>
</div>
@endsection
