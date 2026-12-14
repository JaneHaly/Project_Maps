<x-layouts.admin
    title="Tambah Denah Lantai - Admin CampusMap"
    heading="Tambah Denah Lantai"
    description="Unggah denah untuk satu lantai gedung. Field bertanda * wajib diisi.">

    <div class="flex flex-col gap-gutter-md">
        <a href="{{ route('admin.floor-plans.index') }}"
           class="inline-flex w-fit items-center gap-gutter-xs rounded-md border border-border bg-surface px-gutter-md py-gutter-xs font-label text-label-md text-primary hover:bg-background">
            <span aria-hidden="true">&larr;</span>
            Kembali ke daftar denah
        </a>

        <form method="POST" action="{{ route('admin.floor-plans.store') }}" enctype="multipart/form-data"
              class="rounded-lg border border-border bg-surface shadow-sm">
            @csrf

            <div class="border-b border-border p-gutter-lg">
                <h2 class="font-title text-title-md text-on-surface">Informasi Denah</h2>
                <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                    Nomor lantai dimulai dari 1 dan tidak boleh sama dalam satu gedung.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-gutter-md p-gutter-lg md:grid-cols-2">
                {{-- Gedung --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="building_id" class="font-label text-label-md text-on-surface">
                        Gedung <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <select id="building_id" name="building_id" required
                            @error('building_id') aria-invalid="true" aria-describedby="building-id-error" @enderror
                            class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('building_id') border-error @else border-border @enderror">
                        <option value="">Pilih gedung</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((string) old('building_id') === (string) $building->id)>
                                {{ $building->name }}{{ $building->campus ? ' · ' . $building->campus->name : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('building_id')
                        <p id="building-id-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor lantai --}}
                <div class="flex flex-col gap-gutter-xs">
                    <label for="floor_number" class="font-label text-label-md text-on-surface">
                        Nomor Lantai <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <input id="floor_number" name="floor_number" type="number" required min="1" max="255"
                           value="{{ old('floor_number') }}"
                           @error('floor_number') aria-invalid="true" aria-describedby="floor-number-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('floor_number') border-error @else border-border @enderror">
                    <p class="text-body-sm text-on-surface-muted">Minimal 1, tanpa basement.</p>
                    @error('floor_number')
                        <p id="floor-number-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama lantai --}}
                <div class="flex flex-col gap-gutter-xs">
                    <label for="name" class="font-label text-label-md text-on-surface">
                        Nama Lantai <span class="text-body-sm font-normal text-on-surface-muted">(opsional)</span>
                    </label>
                    <input id="name" name="name" type="text" maxlength="100"
                           value="{{ old('name') }}" placeholder="Contoh: Lantai Laboratorium"
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('name') border-error @else border-border @enderror">
                    @error('name')
                        <p id="name-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="image" class="font-label text-label-md text-on-surface">
                        Gambar Denah <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <input id="image" name="image" type="file" required accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                           @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
                           class="block w-full text-body-sm text-on-surface file:mr-gutter-md file:rounded-md file:border-0 file:bg-primary file:px-gutter-md file:py-gutter-sm file:font-label file:text-label-md file:text-on-primary hover:file:bg-primary/90">
                    <p class="text-body-sm text-on-surface-muted">PNG, JPG, atau JPEG, maksimal 5 MB. Pilih ulang gambar jika validasi gagal.</p>
                    @error('image')
                        <p id="image-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col-reverse gap-gutter-sm border-t border-border p-gutter-lg sm:flex-row sm:justify-end">
                <a href="{{ route('admin.floor-plans.index') }}"
                   class="inline-flex h-11 items-center justify-center rounded-md border border-border bg-surface px-gutter-lg font-label text-label-md text-on-surface hover:bg-background">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center justify-center rounded-md bg-primary px-gutter-lg font-label text-label-md text-on-primary hover:bg-primary/90">
                    Simpan Denah
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
