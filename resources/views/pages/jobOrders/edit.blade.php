<x-app-layout>
    @section('title', 'Edit Job Order')
    @section('content')
        <x-page-container>
            <x-page-header title="Edit Job Order" :breadcrumb="[
                'Job Orders' => route('job-orders.index'),
                'Edit Job Order' => '',
            ]" />

            <x-form.card title="Form Edit Job Order">
                <form action="{{ route('job-orders.update', $jobOrder->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <x-form.input name="name" label="Name" :value="$jobOrder->name" />

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="spk_number" label="SPK Number" :value="$jobOrder->spk_number" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input name="spk_date" label="SPK Date" type="date" :value="$jobOrder->spk_date" />
                        </div>
                    </div>

                    <x-form.input name="contract_value" label="Contract Value" type="number" step="0.01" :value="$jobOrder->contract_value" />

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-select">
                                <option value="">-- Pilih Client --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $jobOrder->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quotation</label>
                            <select name="quotation_id" class="form-select">
                                <option value="">-- Pilih Quotation --</option>
                                @foreach($quotations as $q)
                                    <option value="{{ $q->id }}" {{ $jobOrder->quotation_id == $q->id ? 'selected' : '' }}>{{ $q->attention_name }} ({{ $q->number }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-form.input name="payment_method" label="Payment Method" :value="$jobOrder->payment_method" />
                    <x-form.input name="tax_status" label="Tax Status" :value="$jobOrder->tax_status" />
                    <x-form.input name="contract_type" label="Contract Type" :value="$jobOrder->contract_type" />

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="start_date" label="Start Date" type="date" :value="$jobOrder->start_date" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input name="end_date" label="End Date" type="date" :value="$jobOrder->end_date" />
                        </div>
                    </div>

                    <x-form.textarea name="description" label="Description">{{ $jobOrder->description }}</x-form.textarea>
                    <x-form.input name="project_status" label="Project Status" :value="$jobOrder->project_status" />

                    <x-form.actions cancel="{{ route('job-orders.index') }}" submitLabel="Update" />
                </form>
            </x-form.card>
        </x-page-container>
    @endsection
</x-app-layout>
