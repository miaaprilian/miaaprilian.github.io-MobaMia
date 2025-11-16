@csrf
<div class="col-md-12">

    <!-- Nama Hero -->
    <x-input name="nama_hero" :value="$hero->nama_hero">
        Nama Hero
    </x-input>

    <!-- Role -->
    <x-input name="role" :value="$hero->role">
        Role
    </x-input>
    <!-- Damage Type -->
    <div class="mb-3">
        <label for="tipe_damage" class="form-label fw-semibold">Damage Type</label>
        <select name="tipe_damage" id="tipe_damage" class="form-select @error('tipe_damage') is-invalid @enderror">
            <option hidden>Pilih Damage Type</option>
            <option value="Physical" {{ old('tipe_damage', $hero->tipe_damage) == 'Physical' ? 'selected' : '' }}>
                Physical</option>
            <option value="Magical" {{ old('tipe_damage', $hero->tipe_damage) == 'Magical' ? 'selected' : '' }}>Magical
            </option>
        </select>
    </div>

    <!-- Tingkat Kesulitan -->
    <div class="mb-3">
        <label for="kesulitan" class="form-label fw-semibold">Tingkat Kesulitan</label>
        <select name="kesulitan" id="kesulitan" class="form-select @error('kesulitan') is-invalid @enderror">
            <option hidden>Pilih Tingkat Kesulitan</option>
            <option value="Mudah" {{ old('kesulitan', $hero->kesulitan) == 'Mudah' ? 'selected' : '' }}>Mudah</option>
            <option value="Sedang" {{ old('kesulitan', $hero->kesulitan) == 'Sedang' ? 'selected' : '' }}>Sedang
            </option>
            <option value="Sulit" {{ old('kesulitan', $hero->kesulitan) == 'Sulit' ? 'selected' : '' }}>Sulit</option>
        </select>
    </div>


    <!-- Skill Utama -->
    <x-input name="skill_utama" :value="$hero->skill_utama">
        Skill Utama
    </x-input>

</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-database"></i>
    {{ isset($update) ? 'Update' : 'Simpan' }}
</button>

<a href="{{ route('hero.index') }}" class="btn btn-outline-secondary">
    Kembali
</a>
