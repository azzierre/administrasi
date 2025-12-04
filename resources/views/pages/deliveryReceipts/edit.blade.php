<x-app-layout>
    @section('title', 'Edit Delivery Receipt')

    @section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <x-page-header title="Edit Delivery Receipt" :breadcrumb="["
            'Tanda Terima' => route('delivery-receipts.index'),
            'Edit Delivery Receipt' => '',
        ]" />

        <x-form.card title="Form Edit Delivery Receipt">
            <form action="{{ route('delivery-receipts.update', $receipt->id) }}" method="POST" id="dr-form-edit" class="mb-0">
                @csrf
                @method('PUT')

                <x-form.select name="company_id" label="Perusahaan"
                    :options="\App\Models\Company::pluck('name','id')->toArray()"
                    :selected="old('company_id', $receipt->company_id)" />

                <div class="row g-3">
                    <div class="col-md-6">
                        <x-form.input name="receiver_name" label="Penerima" :value="old('receiver_name', $receipt->receiver_name)" maxlength="100" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="sender_name" label="Pengirim" :value="old('sender_name', $receipt->sender_name)" maxlength="100" />
                    </div>
                </div>

                <x-form.tinymce name="description" label="Description" :value="old('description', $receipt->description)" id="description-edit" rows="6" />

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <x-form.input name="received_date" label="Tanggal" type="date" :value="old('received_date', optional($receipt->received_date)->format('Y-m-d'))" />
                    </div>
                    <div class="col-md-4">
                        <x-form.select name="status" label="Status" :options="[1=>'Open',2=>'In Transit',3=>'Completed',9=>'Cancelled']" :selected="old('status', $receipt->status)" />
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-success me-2" type="submit">Update</button>
                        <a href="{{ route('delivery-receipts.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </x-form.card>
    </div>
    @endsection

    {{-- init TinyMCE for this edit form (same pattern as create) --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ta = document.getElementById('description-edit');
                if (ta) {
                    ta.setAttribute('data-tinymce', '1');
                    ta.setAttribute('data-height', '220');
                    if (window.__initTiny) window.__initTiny('#' + ta.id, 220);
                }
            });
        </script>
    @endpush
</x-app-layout>