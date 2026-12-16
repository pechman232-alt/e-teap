<div class="form-grid">
    <div class="field full">
        <label>Full Name / ឈ្មោះពេញ <span>*</span></label>
        <input type="text" name="full_name"
               value="{{ old('full_name', $guest->full_name ?? '') }}"
               placeholder="Enter guest full name" required>
        @error('full_name') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label>Phone Number / លេខទូរស័ព្ទ</label>
        <input type="text" name="phone"
               value="{{ old('phone', $guest->phone ?? '') }}"
               placeholder="012 345 678">
        @error('phone') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label>Guest Side / ខាងភ្ញៀវ <span>*</span></label>
        <select name="guest_side" required>
            <option value="">Select guest side</option>
            <option value="groom" @selected(old('guest_side', $guest->guest_side ?? '') === 'groom')>Groom / ខាងកូនកំលោះ</option>
            <option value="bride" @selected(old('guest_side', $guest->guest_side ?? '') === 'bride')>Bride / ខាងកូនក្រមុំ</option>
        </select>
        @error('guest_side') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label>Guest Count / ចំនួនភ្ញៀវ <span>*</span></label>
        <input type="number" name="guest_count" min="1" max="20"
               value="{{ old('guest_count', $guest->guest_count ?? 1) }}" required>
        @error('guest_count') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label>Table Number / លេខតុ</label>
        <input type="text" name="table_number"
               value="{{ old('table_number', $guest->table_number ?? '') }}"
               placeholder="e.g. Table 01">
        @error('table_number') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label>RSVP Status / ស្ថានភាព <span>*</span></label>
        <select name="rsvp_status" required>
            <option value="pending" @selected(old('rsvp_status', $guest->rsvp_status ?? 'pending') === 'pending')>Pending</option>
            <option value="confirmed" @selected(old('rsvp_status', $guest->rsvp_status ?? '') === 'confirmed')>Confirmed</option>
            <option value="declined" @selected(old('rsvp_status', $guest->rsvp_status ?? '') === 'declined')>Declined</option>
        </select>
        @error('rsvp_status') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="field full">
        <label>Notes / កំណត់ចំណាំ</label>
        <textarea name="notes" rows="4"
                  placeholder="Additional information...">{{ old('notes', $guest->notes ?? '') }}</textarea>
        @error('notes') <small class="error">{{ $message }}</small> @enderror
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('admin.guests.index') }}" class="btn btn-light">Cancel</a>
    <button type="submit" class="btn btn-gold">{{ $submitLabel }}</button>
</div>

<style>
    .form-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:20px;
    }
    .field { display:flex; flex-direction:column; gap:8px; }
    .field.full { grid-column:1/-1; }
    .field label { font-size:13px; font-weight:700; color:#51483c; }
    .field label span { color:#c0392b; }
    .field input,.field select,.field textarea {
        width:100%; min-width:0; padding:13px 14px;
        border:1px solid #e7e0d5; border-radius:9px;
        font:inherit; font-size:13px; background:#fff;
    }
    .field input:focus,.field select:focus,.field textarea:focus {
        outline:none; border-color:#b7791f;
        box-shadow:0 0 0 3px #b7791f18;
    }
    .error { color:#c0392b; font-size:11px; }
    .form-actions {
        display:flex; justify-content:flex-end; gap:10px;
        margin-top:25px; padding-top:20px; border-top:1px solid #eee9e1;
    }
    @media(max-width:650px) {
        .form-grid { grid-template-columns:1fr; }
        .field.full { grid-column:auto; }
    }
</style>
