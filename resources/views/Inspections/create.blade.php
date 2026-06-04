<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Inspeksi Safety</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST"
              action="{{ route('inspections.store') }}"
              enctype="multipart/form-data">
            @csrf

            <p>Tanggal</p>
            <input type="date" name="tanggal" required>

            <br><br>

            <p>Lokasi</p>
            <input type="text" name="lokasi" required>

            <br><br>

            <p>Kategori</p>
            <select name="kategori">
                <option value="Unsafe Action">Unsafe Action</option>
                <option value="Unsafe Condition">Unsafe Condition</option>
            </select>

            <br><br>

            <p>Temuan</p>
            <textarea name="temuan" rows="4" cols="50"></textarea>

            <br><br>

            <p>PIC</p>
            <input type="text" name="pic">

            <br><br>

            <p>Due Date</p>
            <input type="date" name="due_date">

            <br><br>

            <p>Foto Temuan</p>
            <input type="file" name="foto">

            <br><br>

            <button type="submit">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>