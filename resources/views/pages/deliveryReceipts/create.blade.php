<x-app-layout>
    @section('title', 'Tambah Delivery Receipt')

    @section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <x-page-header title="Tambah Delivery Receipt" :breadcrumb="[
            'Tanda Terima' => route('delivery-receipts.index'),
            'Tambah Delivery Receipt' => '',
        ]" />

        <x-form.card title="Form Tambah Delivery Receipt">
            <form action="{{ route('delivery-receipts.store') }}" method="POST" id="dr-form" class="mb-0">
                @csrf

                <x-form.select name="company_id" label="Perusahaan"
                    :options="\App\Models\Company::pluck('name','id')->toArray()"
                    :selected="old('company_id')" />

                <div class="row g-3">
                    <div class="col-md-6">
                        <x-form.input name="receiver_name" label="Penerima" :value="old('receiver_name')" maxlength="100" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="sender_name" label="Pengirim" :value="old('sender_name')" maxlength="100" />
                    </div>
                </div>

                {{-- TinyMCE component: add data-tinymce attr so component script initializes it --}}
                <x-form.tinymce name="description" label="Description" :value="old('description')" id="description-create" rows="6" />
                @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const ta = document.getElementById('description-create');
                            if (ta) {
                                ta.setAttribute('data-tinymce', '1');
                                ta.setAttribute('data-height', '220');
                                if (window.__initTiny) window.__initTiny('#' + ta.id, 220);
                            }
                        });
                    </script>
                @endpush

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <x-form.input name="received_date" label="Tanggal" type="date" :value="old('received_date')" />
                    </div>
                    <div class="col-md-4">
                        <x-form.select name="status" label="Status" :options="[1=>'Open',2=>'In Transit',3=>'Completed',9=>'Cancelled']" :selected="old('status',1)" />
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-success me-2" type="submit">Simpan</button>
                        <a href="{{ route('delivery-receipts.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </x-form.card>
    </div>
    @endsection
</x-app-layout>