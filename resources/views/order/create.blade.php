@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<style>
/* ===== FORM STYLE (FROM REFERENCE) ===== */
.input-dark {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #fff;
    border-radius: 10px;
    padding: 10px 12px;
    width: 100%;
    height: 40px;
    box-sizing: border-box;
    font-size: 14px;
}

.input-dark::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.input-dark:focus {
    outline: none;
    border-color: rgba(255, 255, 255, 0.3);
    background: rgba(255, 255, 255, 0.08);
}

.select-wrap {
    position: relative;
}

.select-dark {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #fff;
    padding: 11px 14px;
    padding-right: 32px;
    border-radius: 10px;
    height: 40px;
    width: 100%;
    appearance: none;
    font-size: 14px;
}

.select-wrap::after {
    content: '▼';
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 10px;
    color: rgba(255,255,255,.7);
    pointer-events: none;
}

.select-dark option {
    background: #111;
}

.form-container {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 24px;
    max-width: 620px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 18px;
}

.form-label {
    font-size: .85rem;
    margin-bottom: 6px;
    display: block;
    color: rgba(255,255,255,.9);
}

.error-message {
    font-size: .75rem;
    color: #fca5a5;
    margin-top: 4px;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #fca5a5;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.btn-ghost {
    border: 1px solid rgba(255,255,255,.35);
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    height: 40px;
    background: transparent;
    text-decoration: none;
}

.btn-ghost:hover {
    background: rgba(255,255,255,.06);
}

.btn-primary {
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.15);
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    height: 40px;
}

.btn-primary:hover {
    background: rgba(255,255,255,.12);
}

.btn-ghost, .btn-primary {
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 22px;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,.1);
}
</style>

<h1 class="mb-4 text-white" style="max-width:620px;margin:auto;">
    Create Shipment Order
</h1>

<div class="form-container">

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('order.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Sender Name</label>
            <input type="text" name="sender_name" class="input-dark"
                   value="{{ old('sender_name') }}" placeholder="Sender full name">
            @error('sender_name') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="input-dark"
                   value="{{ old('phone') }}" placeholder="Contact number">
            @error('phone') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Service Type</label>
            <div class="select-wrap">
                <select name="service_type" class="select-dark">
                    <option value="" disabled selected>Select service</option>
                    <option value="airborne" @selected(old('service_type')=='airborne')>Airborne (max 30kg)</option>
                    <option value="truck" @selected(old('service_type')=='truck')>Truck (max 1000kg)</option>
                    <option value="ocean" @selected(old('service_type')=='ocean')>Ocean (max 5000kg)</option>
                </select>
            </div>
            @error('service_type') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Item Type</label>
            <input type="text" name="item_type" class="input-dark"
                   value="{{ old('item_type') }}" placeholder="Electronics, Furniture, etc">
            @error('item_type') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Weight (kg)</label>
            <input type="number" step="0.1" name="weight" class="input-dark"
                   value="{{ old('weight') }}" placeholder="Shipment weight">
            @error('weight') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Origin</label>
            <input type="text" name="origin" class="input-dark"
                   value="{{ old('origin') }}" placeholder="Origin city">
            @error('origin') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Destination</label>
            <input type="text" name="destination" class="input-dark"
                   value="{{ old('destination') }}" placeholder="Destination city">
            @error('destination') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Note (optional)</label>
            <input type="text" name="note" class="input-dark"
                   value="{{ old('note') }}" placeholder="Additional notes">
        </div>

        <div class="form-actions">
            <a href="{{ route('home') }}" class="btn-ghost">Cancel</a>
            <button type="submit" class="btn-primary">Submit Order</button>
        </div>

    </form>
</div>
@endsection
