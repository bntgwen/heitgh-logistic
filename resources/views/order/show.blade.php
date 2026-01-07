@extends('layouts.app')

@section('title', 'Order Created')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            {{-- Success Card --}}
            <div class="success-card">
                <div class="success-header">
                    <div class="success-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h1 class="success-title">Order Successfully Created! 🎉</h1>
                    <p class="success-subtitle">Your shipment has been registered in our system</p>
                </div>

                <div class="success-body">
                    {{-- Tracking Number Section --}}
                    <div class="tracking-section">
                        <div class="section-label">
                            <i class="bi bi-upc-scan"></i>
                            <span>Tracking Number</span>
                        </div>
                        <div class="tracking-number-display">
                            {{ $order->shipment->tracking_number }}
                        </div>
                        <p class="tracking-hint">Use this number to track your shipment</p>
                    </div>

                    {{-- Shipment Details --}}
                    <div class="details-card">
                        <div class="details-header">
                            <h4>
                                <i class="bi bi-truck me-2"></i>
                                Shipment Details
                            </h4>
                        </div>
                        
                        <div class="details-grid">
                            {{-- Sender Info --}}
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-person-circle"></i>
                                    <span>Sender Name</span>
                                </div>
                                <div class="detail-value">
                                    {{ $order->sender_name }}
                                </div>
                            </div>

                            {{-- Route --}}
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-signpost-split"></i>
                                    <span>Route</span>
                                </div>
                                <div class="detail-value">
                                    <div class="route-display">
                                        <span class="origin">{{ $order->origin }}</span>
                                        <i class="bi bi-arrow-right mx-2"></i>
                                        <span class="destination">{{ $order->destination }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Service Type --}}
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-gear"></i>
                                    <span>Service Type</span>
                                </div>
                                <div class="detail-value">
                                    <span class="service-type">
                                        {{ strtoupper($order->service_type) }}
                                        @if($order->service_type === 'airborne')
                                            <i class="bi bi-airplane ms-1"></i>
                                        @elseif($order->service_type === 'truck')
                                            <i class="bi bi-truck ms-1"></i>
                                        @elseif($order->service_type === 'ocean')
                                            <i class="bi bi-ship ms-1"></i>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Status</span>
                                </div>
                                <div class="detail-value">
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'in_transit' => 'primary',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $status = $order->shipment->status;
                                        $statusColor = $statusColors[$status] ?? 'secondary';
                                    @endphp
                                    <span class="status-badge status-{{ $statusColor }}">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Additional Details --}}
                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-box"></i>
                                    <span>Item Type</span>
                                </div>
                                <div class="detail-value">
                                    {{ $order->item_type }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Weight</span>
                                </div>
                                <div class="detail-value">
                                    {{ $order->weight }} kg
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="action-buttons">
                        <a href="{{ route('track.index') }}" class="action-btn track-btn">
                            <i class="bi bi-search me-2"></i>
                            Track This Shipment
                        </a>
                        
                        <div class="button-group">
                            <a href="{{ route('order.index') }}" class="action-btn secondary-btn">
                                <i class="bi bi-plus-circle me-2"></i>
                                New Order
                            </a>
                            <a href="{{ route('home') }}" class="action-btn ghost-btn">
                                <i class="bi bi-house me-2"></i>
                                Back to Home
                            </a>
                        </div>
                    </div>

                    {{-- Important Notes --}}
                    <div class="notes-section">
                        <div class="notes-header">
                            <i class="bi bi-exclamation-circle"></i>
                            <span>Important Notes</span>
                        </div>
                        <ul class="notes-list">
                            <li>Keep your tracking number safe for future reference</li>
                            <li>You can track your shipment anytime using the tracking number</li>
                            <li>Contact support if you need to make changes to your order</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Main Container */
    .container {
        padding-top: 40px;
        padding-bottom: 40px;
    }

    /* Success Card */
    .success-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        margin-bottom: 24px;
    }

    .success-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .success-header {
        text-align: center;
        padding: 40px 30px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.05) 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .success-icon {
        font-size: 4rem;
        color: #10b981;
        margin-bottom: 20px;
        animation: bounce 1s ease;
    }

    .success-title {
        font-size: 2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 10px;
    }

    .success-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0;
    }

    .success-body {
        padding: 30px;
    }

    /* Tracking Section */
    .tracking-section {
        text-align: center;
        margin-bottom: 30px;
        padding: 25px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .tracking-section:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px);
    }

    .section-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        margin-bottom: 15px;
    }

    .tracking-number-display {
        font-family: 'Courier New', monospace;
        font-size: 2rem;
        font-weight: 700;
        color: #fbbf24;
        letter-spacing: 2px;
        margin: 15px 0;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        border: 2px solid rgba(251, 191, 36, 0.3);
    }

    .tracking-hint {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        margin-top: 10px;
        margin-bottom: 0;
    }

    /* Details Card */
    .details-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        margin-bottom: 30px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .details-card:hover {
        border-color: rgba(255, 255, 255, 0.15);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .details-header {
        padding: 20px;
        background: rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .details-header h4 {
        font-size: 1.3rem;
        font-weight: 600;
        color: white;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .details-grid {
        padding: 20px;
        display: grid;
        gap: 15px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .detail-item:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
    }

    .detail-label i {
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
    }

    .detail-value {
        font-weight: 600;
        color: white;
        text-align: right;
    }

    /* Route Display */
    .route-display {
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .origin, .destination {
        padding: 4px 12px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
    }

    /* Status Badges */
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-warning {
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .status-primary {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .status-success {
        background: rgba(16, 185, 129, 0.15);
        color: #a7f3d0;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .status-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-bottom: 30px;
    }

    .action-btn {
        padding: 16px 24px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .track-btn {
        background: linear-gradient(135deg, #ffffff 0%, #e0e0e0 100%);
        color: black;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
    }

    .track-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.8);
    }

    .button-group {
        display: flex;
        gap: 15px;
    }

    @media (max-width: 768px) {
        .button-group {
            flex-direction: column;
        }
    }

    .secondary-btn {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        flex: 1;
    }

    .secondary-btn:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
    }

    .ghost-btn {
        background: transparent;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        flex: 1;
    }

    .ghost-btn:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
    }

    /* Notes Section */
    .notes-section {
        padding: 25px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .notes-section:hover {
        border-color: rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.06);
    }

    .notes-header {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .notes-header i {
        color: #fbbf24;
    }

    .notes-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .notes-list li {
        color: rgba(255, 255, 255, 0.7);
        padding: 8px 0;
        padding-left: 25px;
        position: relative;
    }

    .notes-list li:before {
        content: "•";
        color: #fbbf24;
        position: absolute;
        left: 0;
        font-size: 1.2rem;
    }

    /* Animations */
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-20px);
        }
        60% {
            transform: translateY(-10px);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            padding: 20px;
        }
        
        .success-header {
            padding: 30px 20px;
        }
        
        .success-title {
            font-size: 1.8rem;
        }
        
        .tracking-number-display {
            font-size: 1.6rem;
            padding: 12px;
        }
        
        .success-body {
            padding: 20px;
        }
        
        .details-grid {
            padding: 15px;
        }
        
        .detail-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .detail-value {
            text-align: left;
            width: 100%;
        }
        
        .route-display {
            flex-direction: column;
            gap: 8px;
            align-items: flex-start;
        }
        
        .route-display i {
            display: none;
        }
    }
</style>
@endsection