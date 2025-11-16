<x-main-layout>
  <h1 style="text-align:center; margin-top:40px;font-size:3rem;background:linear-gradient(90deg,#cfa939,#ffd700,#3ea3ff,#1e90ff,hsl(300,61%,52%));
  background-size:250% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;text-shadow:0 0 14px rgba(255,215,0,.6);animation:shimmer 4s linear infinite;">
  Tambah Hero
</h1>

<style>
@keyframes shimmer {
  0%{background-position:0% center}
  100%{background-position:250% center}
}
</style>

    <div class="card shadow">
        <form class="card-body" method="POST" action="{{ route('hero.store') }}">
            @include('hero.partials._form')
        </form>
    </div>
</x-main-layout>