<x-app-layout>
    @section('title', 'Tambah Job Order')
    @section('content')
        <x-page-container>
            <x-page-header title="Tambah Job Order" :breadcrumb="[
                'Job Orders' => route('job-orders.index'),
                'Tambah Job Order' => '',
            ]" />

            <x-form.card title="Form Tambah Job Order">
                <form action="{{ route('job-orders.store') }}" method="POST">
                    @csrf

                    <x-form.input name="name" label="Name" />

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="spk_number" label="SPK Number" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input name="spk_date" label="SPK Date" type="date" />
                        </div>
                    </div>

                    <x-form.input name="contract_value" label="Contract Value" type="number" step="0.01" />

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-select">
                                <option value="">-- Pilih Client --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quotation</label>
                            <select name="quotation_id" class="form-select">
                                <option value="">-- Pilih Quotation --</option>
                                @foreach($quotations as $q)
                                    <option value="{{ $q->id }}">{{ $q->attention_name }} ({{ $q->number }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-form.input name="payment_method" label="Payment Method" />
                    <x-form.input name="tax_status" label="Tax Status" />
                    <x-form.input name="contract_type" label="Contract Type" />

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="start_date" label="Start Date" type="date" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input name="end_date" label="End Date" type="date" />
                        </div>
                    </div>

                    <x-form.textarea name="description" label="Description" />
                    <x-form.input name="project_status" label="Project Status" />

                    <x-form.actions cancel="{{ route('job-orders.index') }}" />
                </form>
            </x-form.card>
        </x-page-container>
    @endsection
</x-app-layout>
