<x-app-layout>
    @section('title', 'Tambah Delivery Receipt')

    @section('content')
    <x-page-container>
        <x-page-header title="Tambah Delivery Receipt" :breadcrumb="[
            'Tanda Terima' => route('delivery-receipts.index'),
            'Tambah Delivery Receipt' => '',
        ]" />

        <x-form.card title="Form Tambah Delivery Receipt">
            <form action="{{ route('delivery-receipts.store') }}" method="POST">
                @csrf
                <x-form.select name="company_id" label="Perusahaan"
                    :options="$companies"
                    :selected="old('company_id')" />
                <x-form.input name="receiver_name" label="Penerima" :value="old('receiver_name')" maxlength="100" />
                <x-form.input name="sender_name" label="Pengirim" :value="old('sender_name')" maxlength="100" />
                <x-form.tinymce name="description" label="Description" :value="old('description')" id="description-create" rows="6" />
                <x-form.input name="received_date" label="Tanggal" type="date" :value="old('received_date')" />
                <x-form.select name="status" label="Status" :options="[1=>'Open',2=>'In Transit',3=>'Completed',9=>'Cancelled']" :selected="old('status',1)" />
                <x-form.actions cancel="{{ route('delivery-receipts.index') }}" submitLabel="Simpan" />
            </form>
        </x-form.card>
    </x-page-container>
    @endsection
</x-app-layout>
