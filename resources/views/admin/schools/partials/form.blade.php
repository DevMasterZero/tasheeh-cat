<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('app.admin.schools.form.name') }}</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('app.admin.schools.form.short_name') }}</label>
        <input type="text" name="short_name" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('app.admin.schools.form.code') }}</label>
        <input type="text" name="code" class="form-control" maxlength="32">
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('app.admin.schools.form.city') }}</label>
        <input type="text" name="city" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('app.admin.schools.form.country') }}</label>
        <input type="text" name="country" class="form-control">
    </div>

    @php $idSuf = ($mode ?? 'form'); @endphp
    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active_s_{{ $idSuf }}" value="1" checked>
            <label class="form-check-label" for="is_active_s_{{ $idSuf }}">{{ __('app.admin.schools.form.active') }}</label>
        </div>
    </div>
</div>
