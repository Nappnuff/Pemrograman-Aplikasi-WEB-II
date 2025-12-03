<div class="mb-3">
    <label>Nama Lengkap</label>
    <input type="text" name="full_name" class="form-control"
           value="{{ $registration->full_name ?? old('full_name') }}" required>
</div>

<div class="mb-3">
    <label>Tempat Lahir</label>
    <input type="text" name="birth_place" class="form-control"
           value="{{ $registration->birth_place ?? old('birth_place') }}" required>
</div>

<div class="mb-3">
    <label>Tanggal Lahir</label>
    <input type="date" name="birth_date" class="form-control"
           value="{{ isset($registration) ? $registration->birth_date->format('Y-m-d') : old('birth_date') }}" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ $registration->email ?? old('email') }}" required>
</div>

<div class="mb-3">
    <label>Telepon</label>
    <input type="text" name="phone" class="form-control"
           value="{{ $registration->phone ?? old('phone') }}" required>
</div>

<div class="mb-3">
    <label>Asal Sekolah</label>
    <input type="text" name="school_origin" class="form-control"
           value="{{ $registration->school_origin ?? old('school_origin') }}" required>
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea name="address" class="form-control" required>{{ $registration->address ?? old('address') }}</textarea>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control" required>
        <option value="pending" {{ (isset($registration) && $registration->status == 'pending') ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ (isset($registration) && $registration->status == 'approved') ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ (isset($registration) && $registration->status == 'rejected') ? 'selected' : '' }}>Rejected</option>
    </select>
</div>

<div class="mb-3">
    <label>Lampiran (bisa banyak)</label>
    <input type="file" name="attachments[]" class="form-control" multiple>
</div>

@if(isset($registration) && $registration->attachments)
    <div class="mb-3">
        <label>File Lama:</label><br>
        @foreach($registration->attachments as $file)
            <a href="{{ asset('storage/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
        @endforeach
    </div>
@endif
