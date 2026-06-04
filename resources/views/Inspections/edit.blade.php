<x-app-layout>
    <x-slot name="header">
        <h2>Edit Inspeksi Safety</h2>
    </x-slot>

    <div class="p-6">

        <form method="POST"
              action="{{ route('inspections.update', $inspection->id) }}">
            @csrf
            @method('PUT')

            <p>Tanggal</p>
            <input type="date"
                   name="tanggal"
                   value="{{ $inspection->tanggal }}"
                   required>

            <br><br>

            <p>Lokasi</p>
            <input type="text"
                   name="lokasi"
                   value="{{ $inspection->lokasi }}"
                   required>

            <br><br>

            <p>Kategori</p>
            <select name="kategori">
                <option value="Unsafe Action"
                    {{ $inspection->kategori == 'Unsafe Action' ? 'selected' : '' }}>
                    Unsafe Action
                </option>

                <option value="Unsafe Condition"
                    {{ $inspection->kategori == 'Unsafe Condition' ? 'selected' : '' }}>
                    Unsafe Condition
                </option>
            </select>

            <br><br>

            <p>Temuan</p>
            <textarea name="temuan"
                      rows="4"
                      cols="50">{{ $inspection->temuan }}</textarea>

            <br><br>

            <p>PIC</p>
            <input type="text"
                   name="pic"
                   value="{{ $inspection->pic }}">

            <br><br>

            <p>Due Date</p>
            <input type="date"
                   name="due_date"
                   value="{{ $inspection->due_date }}">

            <br><br>

            <button type="submit">
                Update
            </button>

            <a href="{{ route('inspections.index') }}">
                Kembali
            </a>

        </form>

    </div>
</x-app-layout>