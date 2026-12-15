<x-layouts.admin
    title="Tambah Gedung - Admin CampusMap"
    heading="Tambah Gedung"
    description="Masukkan data gedung baru. Field bertanda * wajib diisi.">

    <div class="flex flex-col gap-gutter-md">
        <a href="{{ route('admin.buildings.index') }}"
           class="inline-flex w-fit items-center gap-gutter-xs rounded-md border border-border bg-surface px-gutter-md py-gutter-xs font-label text-label-md text-primary hover:bg-background">
            <span aria-hidden="true">&larr;</span>
            Kembali ke daftar gedung
        </a>

        <form method="POST" action="{{ route('admin.buildings.store') }}" enctype="multipart/form-data"
              class="rounded-lg border border-border bg-surface shadow-sm">
            @csrf

            <div class="border-b border-border p-gutter-lg">
                <h2 class="font-title text-title-md text-on-surface">Informasi Gedung</h2>
                <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                    Kampus yang dipilih tidak dapat diubah melalui fitur edit nanti.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-gutter-md p-gutter-lg md:grid-cols-2">
                {{-- Nama --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="name" class="font-label text-label-md text-on-surface">
                        Nama Gedung <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <input id="name" name="name" type="text" required maxlength="100"
                           value="{{ old('name') }}"
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('name') border-error @else border-border @enderror">
                    @error('name')
                        <p id="name-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kampus --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="campus_id" class="font-label text-label-md text-on-surface">
                        Kampus <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <select id="campus_id" name="campus_id" required
                            @error('campus_id') aria-invalid="true" aria-describedby="campus-id-error" @enderror
                            class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('campus_id') border-error @else border-border @enderror">
                        <option value="">Pilih kampus</option>
                        @foreach ($campuses as $campus)
                            <option value="{{ $campus->id }}" @selected((string) old('campus_id') === (string) $campus->id)>
                                {{ $campus->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('campus_id')
                        <p id="campus-id-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="address" class="font-label text-label-md text-on-surface">
                        Alamat <span class="text-body-sm font-normal text-on-surface-muted">(opsional)</span>
                    </label>
                    <input id="address" name="address" type="text" maxlength="255"
                           value="{{ old('address') }}"
                           @error('address') aria-invalid="true" aria-describedby="address-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('address') border-error @else border-border @enderror">
                    @error('address')
                        <p id="address-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="description" class="font-label text-label-md text-on-surface">
                        Deskripsi <span class="text-body-sm font-normal text-on-surface-muted">(opsional)</span>
                    </label>
                    <textarea id="description" name="description" rows="4" maxlength="500"
                              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                              class="w-full rounded-md border bg-surface px-gutter-md py-gutter-sm text-body-md text-on-surface focus:border-accent focus:ring-accent @error('description') border-error @else border-border @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p id="description-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Latitude --}}
                <div class="flex flex-col gap-gutter-xs">
                    <label for="latitude" class="font-label text-label-md text-on-surface">
                        Latitude <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <input id="latitude" name="latitude" type="number" step="any" required
                           min="-90" max="90" value="{{ old('latitude') }}"
                           @error('latitude') aria-invalid="true" aria-describedby="latitude-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('latitude') border-error @else border-border @enderror">
                    <p class="text-body-sm text-on-surface-muted">Rentang -90 sampai 90.</p>
                    @error('latitude')
                        <p id="latitude-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Longitude --}}
                <div class="flex flex-col gap-gutter-xs">
                    <label for="longitude" class="font-label text-label-md text-on-surface">
                        Longitude <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <input id="longitude" name="longitude" type="number" step="any" required
                           min="-180" max="180" value="{{ old('longitude') }}"
                           @error('longitude') aria-invalid="true" aria-describedby="longitude-error" @enderror
                           class="h-11 w-full rounded-md border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent @error('longitude') border-error @else border-border @enderror">
                    <p class="text-body-sm text-on-surface-muted">Rentang -180 sampai 180.</p>
                    @error('longitude')
                        <p id="longitude-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="flex flex-col gap-gutter-xs md:col-span-2">
                    <label for="photo" class="font-label text-label-md text-on-surface">
                        Foto Gedung <span class="text-body-sm font-normal text-on-surface-muted">(opsional)</span>
                    </label>
                    <input id="photo" name="photo" type="file" accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                           @error('photo') aria-invalid="true" aria-describedby="photo-error" @enderror
                           class="block w-full text-body-sm text-on-surface file:mr-gutter-md file:rounded-md file:border-0 file:bg-primary file:px-gutter-md file:py-gutter-sm file:font-label file:text-label-md file:text-on-primary hover:file:bg-primary/90">
                    <p class="text-body-sm text-on-surface-muted">PNG, JPG, atau JPEG, maksimal 5 MB. Pilih ulang foto jika validasi gagal.</p>
                    @error('photo')
                        <p id="photo-error" class="text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col-reverse gap-gutter-sm border-t border-border p-gutter-lg sm:flex-row sm:justify-end">
                <a href="{{ route('admin.buildings.index') }}"
                   class="inline-flex h-11 items-center justify-center rounded-md border border-border bg-surface px-gutter-lg font-label text-label-md text-on-surface hover:bg-background">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center justify-center rounded-md bg-primary px-gutter-lg font-label text-label-md text-on-primary hover:bg-primary/90">
                    Simpan Gedung
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
