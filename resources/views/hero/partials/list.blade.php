<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Hero</th>
            <th>Role</th>
            <th>Damage Type</th>
            <th>Tingkat Kesulitan</th>
            <th>Skill Utama</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($heroes as $index => $hero)
            <tr>
                <td>{{ $heroes->firstItem() + $index }}</td>
                <td>{{ $hero->nama_hero }}</td>
                <td>{{ $hero->role }}</td>
                <td>{{ $hero->tipe_damage }}</td>
                <td>{{ $hero->kesulitan }}</td>
                <td>{{ $hero->skill_utama }}</td>
                <td class="text-end">
                    <a href="{{ route('hero.show', $hero->id) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-card-text"></i>
                    </a>
                    <a href="{{ route('hero.edit', $hero->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="{{ route('hero.destroy', $hero->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin nihh mau dihapus?')">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
