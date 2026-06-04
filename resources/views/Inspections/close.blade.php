<x-app-layout>
    <x-slot name="header">
        <h2>Close Out Temuan</h2>
    </x-slot>

    <div class="p-6">

        <h3>{{ $inspection->nomor }}</h3>

        <br>

        <strong>Temuan:</strong>

        <p>
            {{ $inspection->temuan }}
        </p>

        <br>

        @if($inspection->foto)
            <strong>Foto Temuan:</strong>
            <br><br>

            <img
                src="{{ asset('storage/inspections/'.$inspection->foto) }}"
                width="300">

            <br><br>
        @endif

        <form method="POST"
              action="{{ route('inspections.close.store', $inspection->id) }}"
              enctype="multipart/form-data">

            @csrf

            <p>
                Corrective Action
            </p>

            <textarea
                name="corrective_action"
                rows="5"
                cols="60"
                required></textarea>

            <br><br>

            <p>
                Foto Perbaikan (After)
            </p>

            <input
                type="file"
                name="closeout_photo"
                required>

            <br><br>

            <button type="submit">
                Simpan Close Out
            </button>

        </form>

    </div>
</x-app-layout>
