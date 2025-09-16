<div style="max-width:600px;margin:20px auto;font-family:system-ui, sans-serif;">
    <h2>Student Registration</h2>

    @if (session('status'))
        <div style="padding:8px 12px;background:#ecfdf5;color:#065f46;border:1px solid #10b981;margin-bottom:10px;">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save">
        <div style="display:flex;flex-direction:column;gap:12px;">
            <label>
                <div>Name</div>
                <input type="text" wire:model.blur="name" placeholder="Full name" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                @error('name') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
            </label>

            <label>
                <div>Email</div>
                <input type="email" wire:model.blur="email" placeholder="email@example.com" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                @error('email') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
            </label>

            <label>
                <div>Phone</div>
                <input type="text" wire:model.lazy="phone" placeholder="Optional" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                @error('phone') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
            </label>

            <label>
                <div>Address</div>
                <input type="text" wire:model.lazy="address" placeholder="Optional" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                @error('address') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
            </label>

            <label>
                <div>Date of Birth</div>
                <input type="date" wire:model.lazy="dob" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                @error('dob') <div style="color:#b91c1c;">{{ $message }}</div> @enderror
            </label>

            <div>
                <button type="submit" style="padding:10px 14px;background:#2563eb;color:#fff;border:none;border-radius:6px;">Save Student</button>
            </div>
        </div>
    </form>
</div>
