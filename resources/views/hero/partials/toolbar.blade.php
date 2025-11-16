<div class="row">
    <div class="col-md-6">
        <a href="{{ route('hero.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Hero
        </a>
    </div>

    <form class="col input-group" method="get" action="?">
        <input type="text" name="search" class="form-control" placeholder="Cari Nama Hero..."
            value="{{ request()->search }}">

        <button type="submit" class="btn btn-outline-secondary">
            <i class="bi bi-search"></i>
        </button>
    </form>
</div>
