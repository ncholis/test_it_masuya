<div class="mb-3">
    <label class="form-label">Customer Code</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', $customer->code ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Customer Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Full Address</label>
    <textarea name="address_full" class="form-control" rows="3" required>{{ old('address_full', $customer->address_full ?? '') }}</textarea>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Province</label>
        <input type="text" name="province" class="form-control" value="{{ old('province', $customer->province ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city ?? '') }}" required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">District</label>
        <input type="text" name="district" class="form-control" value="{{ old('district', $customer->district ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Subdistrict</label>
        <input type="text" name="subdistrict" class="form-control" value="{{ old('subdistrict', $customer->subdistrict ?? '') }}" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Postal Code</label>
    <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $customer->postal_code ?? '') }}" required>
</div>
