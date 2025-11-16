<x-main-layout>
  <style>
    body {
      background: url('{{ asset('images/bg-ml.jpg') }}') center/cover no-repeat fixed;
      margin: 0;
    }
    @keyframes shimmer {to{background-position:200% center}}
  </style>

  <div class="min-vh-100 d-flex flex-column align-items-center justify-content-start pt-5" style="background:rgba(0,0,0,.3)">
    <h1 class="d-flex align-items-center justify-content-center gap-3 fw-bold mb-5 text-center" style="line-height:1.3; padding-bottom:5px;">
      <img src="{{ asset('images/ml-logo.webp') }}" width="130" class="rounded shadow-sm"
           style="filter:drop-shadow(0 0 10px rgba(207,169,57,.7))">
      <span style="font-size:3rem;background:linear-gradient(90deg,#cfa939,#ffd700,#3ea3ff,#1e90ff,#cfa939);
        background-size:250% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;
        text-shadow:0 0 14px rgba(255,215,0,.6);animation:shimmer 4s linear infinite">
        Daftar Hero Mobile Legend
      </span>
    </h1>

    <div class="card shadow-lg bg-light text-dark w-100 mx-3"
         style="max-width:1600px;opacity:.97;border-radius:1.3rem;transform:scale(1.03)">
      <div class="card-body p-5">

        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <div class="mb-4">@include('hero.partials.toolbar')</div>
        <div class="mt-3">@include('hero.partials.list')</div>
        <div class="mt-4">{{ $heroes->links() }}</div>
      </div>
    </div>
  </div>
</x-main-layout>
