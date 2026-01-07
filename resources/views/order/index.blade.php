@extends('layouts.app')

@section('title', 'Order')

@section('content')
<style>
    .order-wrapper {
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        gap: 28px;
        padding: 40px 6%;
    }

    @media (max-width: 900px) {
        .order-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* ===== TABLE STYLE ===== */
    .table-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .table-scroll {
        max-height: 260px; /* ±4 rows */
        overflow-y: auto;
    }

    .table-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .table-scroll::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,.2);
        border-radius: 10px;
    }

    .table-min {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-min thead th {
        background: rgba(255, 255, 255, 0.04);
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 600;
        padding: 12px 16px;
        text-align: left;
    }

    .table-min tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        transition: background 0.2s;
    }

    .table-min tbody td {
        padding: 14px 16px;
        color: rgba(255, 255, 255, 0.92);
        vertical-align: middle;
    }

    .table-min tbody tr:hover {
        background: rgba(255, 255, 255, 0.035);
    }

    .muted {
        color: rgba(255, 255, 255, 0.75);
    }

    /* Form Styles */
    .form-container {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 28px;
        margin-top: 12px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .input-dark {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 10px 14px;
        color: white;
        font-size: 0.95rem;
        transition: border-color 0.2s;
    }

    .input-dark:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .select-dark {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 10px 14px;
        color: white;
        font-size: 0.95rem;
        appearance: none;
        cursor: pointer;
    }

    .select-wrap {
        position: relative;
    }

    .select-wrap::after {
        content: "▼";
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.7rem;
        pointer-events: none;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 32px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-primary {
        background: white;
        color: black;
        border: none;
        border-radius: 8px;
        padding: 10px 24px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-primary:hover {
        background: rgba(255, 255, 255, 0.9);
    }

    .btn-ghost {
        background: transparent;
        color: white;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 8px;
        padding: 10px 24px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-ghost:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .alert-danger {
        background: rgba(220, 38, 38, 0.1);
        border: 1px solid rgba(220, 38, 38, 0.3);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .alert-danger ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .alert-danger li {
        color: #fca5a5;
        font-size: 0.875rem;
        padding: 4px 0;
    }

    .error-message {
        color: #fca5a5;
        font-size: 0.75rem;
        margin-top: 4px;
    }

    /* Action Buttons Container */
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .action-buttons a,
    .action-buttons button {
        flex: 1; /* Membuat kedua tombol ukuran sama */
        text-align: center;
        padding: 10px 16px;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 40px; /* Menyamakan tinggi */
        box-sizing: border-box;
    }

    .new-order-btn {
        background: white;
        color: black;
        border: none;
    }

    .new-order-btn:hover {
        background: rgba(255, 255, 255, 0.9);
    }

    .clear-history-btn {
        background: transparent;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .clear-history-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Note text */
    .note-text {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 16px;
        padding: 0 6%;
    }

    /* Delete button in table */
    .delete-btn-small {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11px;
        cursor: pointer;
        margin-left: 8px;
        transition: all 0.2s;
    }

    .delete-btn-small:hover {
        background: rgba(220, 38, 38, 0.1);
        border-color: rgba(220, 38, 38, 0.5);
        transform: scale(1.1);
    }

    .status-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Status badges */
    .status-badge {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-block;
    }

    .status-pending {
        background: rgba(234, 179, 8, 0.1);
        color: #fde68a;
        border: 1px solid rgba(234, 179, 8, 0.3);
    }

    .status-in_transit {
        background: rgba(59, 130, 246, 0.1);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .status-delivered {
        background: rgba(16, 185, 129, 0.1);
        color: #a7f3d0;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    /* Styling untuk dropdown agar senada dengan tema gelap */
    select[name="service_type"] option {
        background: #222 !important;
        color: white !important;
    }

    select[name="service_type"] option:checked {
        background: rgba(255, 255, 255, 0.1) !important;
        color: white !important;
    }

    select[name="service_type"]:focus option:checked {
        background: rgba(255, 255, 255, 0.15) !important;
    }

    select[name="service_type"] {
        background-image: linear-gradient(45deg, transparent 50%, rgba(255, 255, 255, 0.5) 50%);
        background-position: calc(100% - 20px) center;
        background-repeat: no-repeat;
        background-size: 8px 8px;
        padding-right: 40px;
    }

    select[name="service_type"]::-webkit-scrollbar {
        width: 8px;
    }

    select[name="service_type"]::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }

    select[name="service_type"]::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 4px;
    }

    select[name="service_type"]::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>

<div class="order-wrapper">

    {{-- ================= LEFT : FORM ================= --}}
    <div>
        <h2 class="text-white mb-3">Create Shipment</h2>
        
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
                        <select name="service_type" class="select-dark"
                            onfocus="this.style.background='rgba(255, 255, 255, 0.08)';"
                            onblur="this.style.background='rgba(255, 255, 255, 0.05)';">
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
    </div>

    {{-- ================= RIGHT : HISTORY ================= --}}
    <div>
        <h2 class="text-white mb-3">Order History</h2>

        <div class="table-card">
            <div class="table-scroll">
                <table class="table-min">
                    <thead>
                        <tr>
                            <th>Resi</th>
                            <th>Route</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr onclick="window.location='{{ route('order.show', $order->id) }}'"
                                style="cursor:pointer;">

                                <td class="font-semibold">
                                    {{ $order->shipment?->tracking_number ?? '-' }}
                                </td>

                                <td class="muted">
                                    {{ $order->origin }} → {{ $order->destination }}
                                </td>

                                <td class="muted">
                                    {{ strtoupper($order->service_type) }}
                                </td>

                                <td>
                                    <div class="status-cell">
                                        @php
                                            $status = $order->shipment?->status ?? 'pending';
                                            $statusClass = 'status-' . strtolower(str_replace(' ', '_', $status));
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                        <form action="{{ route('order.destroy', $order->id) }}" method="POST"
                                            onclick="event.stopPropagation()"
                                            onsubmit="return confirm('Delete this order?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn-small">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted px-4 py-6 text-center">
                                    No orders yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="action-buttons">
            <a href="{{ route('track.index') }}" class="new-order-btn">
                View Track
            </a>

            <form action="{{ route('order.clear') }}" method="POST" onsubmit="return confirm('Clear ALL order history?')" style="display:contents;">
                @csrf
                @method('DELETE')
                <button type="submit" class="clear-history-btn">
                    Clear History
                </button>
            </form>
        </div>
    </div>

</div>

<p class="note-text">
    Note: Maximum weight limits: Airborne (30kg), Truck (1000kg), Ocean (5000kg).
</p>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceTypeSelect = document.querySelector('select[name="service_type"]');
        
        if (serviceTypeSelect) {
            serviceTypeSelect.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(255, 255, 255, 0.08)';
            });
            
            serviceTypeSelect.addEventListener('mouseleave', function() {
                if (document.activeElement !== this) {
                    this.style.background = 'rgba(255, 255, 255, 0.05)';
                }
            });
            
            serviceTypeSelect.addEventListener('focus', function() {
                this.style.background = 'rgba(255, 255, 255, 0.08)';
                this.style.borderColor = 'rgba(255, 255, 255, 0.3)';
            });
            
            serviceTypeSelect.addEventListener('blur', function() {
                this.style.background = 'rgba(255, 255, 255, 0.05)';
                this.style.borderColor = 'rgba(255, 255, 255, 0.15)';
            });
        }
    });
</script>
@endsection