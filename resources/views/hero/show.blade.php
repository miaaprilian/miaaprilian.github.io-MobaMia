<x-main-layout>
  <h1 style="text-align:center; margin-top:40px;font-size:3rem;background:linear-gradient(90deg,#cfa939,#ffd700,#3ea3ff,#1e90ff,hsl(300,61%,52%));
  background-size:250% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;text-shadow:0 0 14px rgba(255,215,0,.6);animation:shimmer 4s linear infinite;">
  Detail Hero
</h1>

<style>
@keyframes shimmer {
  0%{background-position:0% center}
  100%{background-position:250% center}
}
</style>

    <div class="card shadow">
        <div class="card-body">
            <p>
               <strong>Nama Hero :</strong>  <strong>{{ $hero->nama_hero }}</strong>
            </p>
            <p>
               <strong>Role :</strong> {{ $hero->role }}
            </p>
            <p>
                <strong>Type:</strong>  {{ $hero->tipe_damage }}
            </p>
            <p>
                <strong>Tingkat Kesulitan:</strong> {{ $hero->kesulitan }}
            </p>
            <p>
                <strong>Skill Utama :</strong> {{ $hero->skill_utama }}
            </p>
            <p>
                <a href="{{ route('hero.edit', $hero->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i>
                    Edit Hero
                </a>
                <a href="{{ route('hero.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </p>
        </div>
    </div>
</x-main-layout>
