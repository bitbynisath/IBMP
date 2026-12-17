@php
    $businessItem = $businessItem ?? null;

    $selectedLanguages = old('languages', $businessItem?->languages ?? []);

    $selectedLanguages = is_array($selectedLanguages) ? $selectedLanguages : [];
@endphp

<div class="row">

    {{-- Item Type --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Item Type <span class="text-danger">*</span></label>

        <select name="item_type_id" class="form-select" required>
            <option value="">Select Item Type</option>

            @foreach ($itemTypes as $itemType)
                <option value="{{ $itemType->id }}" @selected(old('item_type_id', $businessItem?->item_type_id) == $itemType->id)>
                    {{ $itemType->name }}
                </option>
            @endforeach
        </select>

        @error('item_type_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Business Unit --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Business Unit <span class="text-danger">*</span></label>

        <select name="business_unit_id" class="form-select" required>
            <option value="">Select Business Unit</option>

            @foreach ($businessUnits as $businessUnit)
                <option value="{{ $businessUnit->id }}" @selected(old('business_unit_id', $businessItem?->business_unit_id) == $businessUnit->id)>
                    {{ $businessUnit->name }}
                </option>
            @endforeach
        </select>

        @error('business_unit_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Branch --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Branch</label>

        <select name="branch_id" class="form-select">
            <option value="">Select Branch (Optional)</option>

            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $businessItem?->branch_id) == $branch->id)>
                    {{ $branch->name }}
                </option>
            @endforeach
        </select>

        @error('branch_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Name --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Business Item Name <span class="text-danger">*</span></label>

        <input type="text" name="name" class="form-control" value="{{ old('name', $businessItem?->name) }}"
            maxlength="255" required>

        @error('name')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Category --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>

        <input type="text" name="category" class="form-control"
            value="{{ old('category', $businessItem?->category) }}">

        @error('category')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="col-12 mb-3">
        <label class="form-label">Description</label>

        <textarea name="description" class="form-control" rows="3">{{ old('description', $businessItem?->description) }}</textarea>
    </div>

    {{-- Regular Price --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Regular Price <span class="text-danger">*</span></label>

        <input type="number" name="regular_price" class="form-control" min="0" step="0.01"
            value="{{ old('regular_price', $businessItem?->regular_price ?? 0) }}" required>
    </div>

    {{-- Offer Price --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Offer Price</label>

        <input type="number" name="offer_price" class="form-control" min="0" step="0.01"
            value="{{ old('offer_price', $businessItem?->offer_price) }}">
    </div>

    {{-- Currency --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Currency</label>

        <select name="currency" class="form-select" required>
            @foreach (['LKR', 'USD', 'GBP', 'EUR'] as $currency)
                <option value="{{ $currency }}" @selected(old('currency', $businessItem?->currency ?? 'LKR') == $currency)>
                    {{ $currency }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Dates --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Start Date</label>

        <input type="date" name="start_date" class="form-control"
            value="{{ old('start_date', $businessItem?->start_date?->format('Y-m-d')) }}">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">End Date</label>

        <input type="date" name="end_date" class="form-control"
            value="{{ old('end_date', $businessItem?->end_date?->format('Y-m-d')) }}">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Registration Close Date</label>

        <input type="date" name="registration_close_date" class="form-control"
            value="{{ old('registration_close_date', $businessItem?->registration_close_date?->format('Y-m-d')) }}">
    </div>

    {{-- Capacity --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Capacity</label>

        <input type="number" name="capacity" class="form-control" min="0"
            value="{{ old('capacity', $businessItem?->capacity) }}">
    </div>

    {{-- Target Sales --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Target Sales</label>

        <input type="number" name="target_sales" class="form-control" min="0"
            value="{{ old('target_sales', $businessItem?->target_sales) }}">
    </div>

    {{-- Target Revenue --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Target Revenue</label>

        <input type="number" name="target_revenue" class="form-control" min="0" step="0.01"
            value="{{ old('target_revenue', $businessItem?->target_revenue) }}">
    </div>

    {{-- Eligibility --}}
    <div class="col-12 mb-3">
        <label class="form-label">Eligibility</label>

        <textarea name="eligibility" class="form-control" rows="2">{{ old('eligibility', $businessItem?->eligibility) }}</textarea>
    </div>

    {{-- Languages --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Languages</label>

        <select name="languages[]" class="form-select" multiple>
            @foreach (['English', 'Tamil', 'Sinhala'] as $language)
                <option value="{{ $language }}" @selected(in_array($language, $selectedLanguages, true))>
                    {{ $language }}
                </option>
            @endforeach
        </select>

        <small class="text-muted">Hold Ctrl to select multiple languages.</small>
    </div>

    {{-- Locations --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Locations</label>

        <textarea name="locations" class="form-control" rows="2">{{ old('locations', $businessItem?->locations) }}</textarea>
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Status <span class="text-danger">*</span></label>

        <select name="status" class="form-select" required>
            @foreach (['draft' => 'Draft', 'active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $businessItem?->status ?? 'draft') == $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        @error('status')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>
