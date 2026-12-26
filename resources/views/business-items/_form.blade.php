<div class="row">

    {{-- Business Unit --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Business Unit <span class="text-danger">*</span></label>
        <select name="business_unit_id" id="business-item-business-unit" class="form-select" required>
            <option value="">Select Business Unit</option>
            @foreach ($businessUnits as $businessUnit)
                <option value="{{ $businessUnit->id }}">
                    {{ $businessUnit->code }} - {{ $businessUnit->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Branch --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Branch</label>
        <select name="branch_id" id="business-item-branch" class="form-select">
            <option value="">Select Branch (Optional)</option>
        </select>
    </div>

    {{-- Item Code --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Item Code</label>
        <input type="text" id="business-item-code" class="form-control" readonly>
        <small class="text-muted">Automatically generated when saved.</small>
    </div>

    {{-- Item Type --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Item Type <span class="text-danger">*</span></label>
        <select name="item_type" id="business-item-type" class="form-select" required>
            <option value="">Select Item Type</option>
            <option value="course">Course</option>
            <option value="treatment">Treatment</option>
            <option value="service">Service</option>
        </select>
    </div>

    {{-- Name --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Business Item Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" maxlength="255" required>
    </div>

    {{-- Category --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" maxlength="255">
    </div>

    {{-- Description --}}
    <div class="col-12 mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    {{-- Dates --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">End Date</label>
        <input type="date" name="end_date" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Registration Close Date</label>
        <input type="date" name="registration_close_date" class="form-control">
    </div>

    {{-- Eligibility --}}
    <div class="col-12 mb-3">
        <label class="form-label">Eligibility</label>
        <textarea name="eligibility" class="form-control" rows="2"></textarea>
    </div>

    {{-- Languages --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Languages</label>
        <select name="languages[]" class="form-select" multiple>
            <option value="English">English</option>
            <option value="Tamil">Tamil</option>
            <option value="Sinhala">Sinhala</option>
        </select>
        <small class="text-muted">Hold Ctrl to select multiple languages.</small>
    </div>

    {{-- Locations --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Locations</label>
        <textarea name="locations" class="form-control" rows="2"></textarea>
    </div>

    {{-- Course Details --}}
    <div class="col-12" id="course-details" style="display: none;">
        <hr>
        <h5 class="mb-3">Course Details</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Qualification Type</label>
                <input type="text" name="course[qualification_type]" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Duration</label>
                <input type="text" name="course[duration]" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Delivery Method</label>
                <input type="text" name="course[delivery_method]" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Registration Open Date</label>
                <input type="date" name="course[registration_open_date]" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Maximum Seats</label>
                <input type="number" name="course[max_seats]" class="form-control" min="0">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Minimum Students</label>
                <input type="number" name="course[min_students]" class="form-control" min="0">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Benefits</label>
                <textarea name="course[benefits]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Certification</label>
                <textarea name="course[certification]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Trainers</label>
                <textarea name="course[trainers]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Career Outcomes</label>
                <textarea name="course[career_outcomes]" class="form-control" rows="2"></textarea>
            </div>
        </div>
    </div>

    {{-- Treatment Details --}}
    <div class="col-12" id="treatment-details" style="display: none;">
        <hr>
        <h5 class="mb-3">Treatment Details</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Duration</label>
                <input type="text" name="treatment[duration]" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Daily Capacity</label>
                <input type="number" name="treatment[daily_capacity]" class="form-control" min="0">
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-check mt-4">
                    <input type="hidden" name="treatment[consultation_required]" value="0">
                    <input type="checkbox" name="treatment[consultation_required]" value="1"
                        class="form-check-input" id="treatment-consultation-required">
                    <label class="form-check-label" for="treatment-consultation-required">
                        Consultation Required
                    </label>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="form-check mt-4">
                    <input type="hidden" name="treatment[is_multi_session]" value="0">
                    <input type="checkbox" name="treatment[is_multi_session]" value="1"
                        class="form-check-input" id="treatment-multi-session">
                    <label class="form-check-label" for="treatment-multi-session">
                        Multiple Sessions
                    </label>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Suitable Patient Profile</label>
                <textarea name="treatment[suitable_patient_profile]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Treatment Concern</label>
                <textarea name="treatment[treatment_concern]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Operational Requirements</label>
                <textarea name="treatment[operational_requirements]" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Responsible Team</label>
                <textarea name="treatment[responsible_team]" class="form-control" rows="2"></textarea>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="draft" selected>Draft</option>
            <option value="active">Active</option>
        </select>
    </div>

</div>
