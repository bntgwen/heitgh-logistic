@extends('layouts.app')

@section('title', 'Track Shipment')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            {{-- Header --}}
            <div class="text-center mb-5">
                <h1 class="text-white fw-bold mb-3">Track Your Shipment 📦</h1>
                <p class="text-white-50">Enter your tracking number to get real-time updates</p>
            </div>

            {{-- Alert Section --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show text-center mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center mb-4" role="alert">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form Card --}}
            <div class="track-card mb-5">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h4 class="text-white mb-3">Track Shipment</h4>
                        <p class="text-white-50 mb-0">Enter your tracking number to check the status</p>
                    </div>

                    <form action="{{ route('track.show') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary">
                                    <i class="bi bi-upc-scan text-white"></i>
                                </span>
                                <input
                                    type="text"
                                    name="tracking_number"
                                    class="form-control form-control-lg bg-dark text-white border-secondary"
                                    placeholder="Enter tracking number (e.g., HTG-123456)"
                                    value="{{ old('tracking_number') }}"
                                    required
                                    autofocus
                                >
                            </div>
                            @error('tracking_number')
                                <small class="text-danger mt-2">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn-track w-100">
                            <span class="btn-track-text">Track Shipment</span>
                            <i class="bi bi-search ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Result Section --}}
            @isset($shipment)
                <div class="result-card">
                    <div class="card-header py-3" style="padding-left: 2rem;">
                        <h4 class="text-white mb-0">
                            <i class="bi bi-truck me-2"></i>
                            Shipment Details
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        {{-- Grid Layout for Basic Info (from page 2) --}}
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-upc"></i>
                                        <span>Tracking Number</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="tracking-number">{{ $shipment->tracking_number }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-gear"></i>
                                        <span>Service</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="service-type">
                                            {{ strtoupper($shipment->service_type) }}
                                            @if($shipment->service_type === 'airborne')
                                                <i class="bi bi-airplane ms-1"></i>
                                            @elseif($shipment->service_type === 'truck')
                                                <i class="bi bi-truck ms-1"></i>
                                            @elseif($shipment->service_type === 'ocean')
                                                <i class="bi bi-ship ms-1"></i>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-geo-alt"></i>
                                        <span>Origin</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="origin">{{ $shipment->origin }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        <span>Destination</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="destination">{{ $shipment->destination }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Status</span>
                                    </div>
                                    <div class="info-value">
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'in_transit' => 'primary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$shipment->status] ?? 'secondary';
                                        @endphp
                                        <span class="status-badge status-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-calendar-check"></i>
                                        <span>Estimated Arrival</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="eta-date">
                                            {{ \Carbon\Carbon::parse($shipment->eta)->format('d F Y') }}
                                        </span>
                                        <small class="text-white-50 ms-2">
                                            ({{ \Carbon\Carbon::parse($shipment->eta)->diffForHumans() }})
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Route Display (from page 1) --}}
                        <div class="info-item mb-4">
                            <div class="info-label">
                                <i class="bi bi-signpost"></i>
                                <span>Full Route</span>
                            </div>
                            <div class="info-value">
                                <div class="route-display">
                                    <span class="origin">{{ $shipment->origin }}</span>
                                    <i class="bi bi-arrow-right mx-2"></i>
                                    <span class="destination">{{ $shipment->destination }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Progress Bar with Animation (from page 2) --}}
                        @php
                            // Use etaProgress from page 2 if available, otherwise calculate from status
                            if (method_exists($shipment, 'etaProgress')) {
                                $currentProgress = $shipment->etaProgress();
                            } else {
                                $progress = [
                                    'pending' => 25,
                                    'in_transit' => 60,
                                    'delivered' => 100,
                                    'cancelled' => 0
                                ];
                                $currentProgress = $progress[$shipment->status] ?? 0;
                            }
                        @endphp

                        <div class="mt-4 pt-4 border-top border-secondary">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-white-50">Shipment Progress</small>
                                <small class="text-white">
                                    <span id="progress-text">0</span>%
                                </small>
                            </div>
                            
                            <div class="progress progress-shell">
                                <div 
                                    id="progress-bar" 
                                    class="progress-bar progress-fill"
                                    data-target="{{ $currentProgress }}"
                                    style="width:0%"
                                >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            {{-- Help Section --}}
            <div class="text-center mt-4">
                <p class="text-white-50 mb-2">
                    <i class="bi bi-question-circle me-1"></i>
                    Can't find your tracking number?
                </p>
                <a href="{{ route('order.index') }}" class="text-primary text-decoration-none">
                    Check your order history
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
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

    /* Card Styles */
    .track-card, .result-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        margin-bottom: 24px;
    }

    .track-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .result-card {
        animation: slideUp 0.5s ease;
    }

    .result-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        border-color: rgba(255, 255, 255, 0.18);
    }

    .card-header {
        background: rgba(255, 255, 255, 0.08);
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    /* Button Styles */
    .btn-track {
        background: linear-gradient(135deg, #ffffff 0%, #e0e0e0 100%);
        color: black;
        border: none;
        border-radius: 12px;
        padding: 14px 24px;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
    }

    .btn-track:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.8);
    }

    .btn-track:active {
        transform: translateY(0);
    }

    .btn-track-text {
        position: relative;
        z-index: 1;
    }

    /* Input Styles */
    .form-control {
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(102, 126, 234, 0.8);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        color: white;
    }

    .input-group-text {
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .form-control:focus + .input-group-text {
        border-color: rgba(102, 126, 234, 0.8);
    }

    /* Info Item Styles */
    .info-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        height: 100%;
    }

    .info-item:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    .info-label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
    }

    .info-label i {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.6);
    }

    .info-value {
        font-weight: 600;
        color: white;
        text-align: right;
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

    /* Tracking Number */
    .tracking-number {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        letter-spacing: 1px;
        color: #fbbf24;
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

    /* Progress Bar from page 2 */
    .progress-shell {
        height: 10px;
        border-radius: 10px;
        background: rgba(255,255,255,.08);
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #e5e7eb, #9ca3af);
        box-shadow: inset 0 0 6px rgba(0,0,0,.35);
        transition: width .25s ease;
    }

    /* Animations */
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
        
        .track-card, .result-card {
            border-radius: 12px;
        }
        
        .card-body {
            padding: 24px !important;
        }
        
        .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        
        .info-value {
            width: 100%;
            text-align: left;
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

{{-- JavaScript for Progress Bar Animation (from page 2) --}}
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    const bar = document.getElementById("progress-bar");
    const text = document.getElementById("progress-text");

    if (!bar || !text) return;

    const target = Number(bar.dataset.target);
    let current = 0;
    const speed = 12;

    const timer = setInterval(() => {
        current++;
        bar.style.width = current + "%";
        text.innerText = current;

        if (current >= target) {
            clearInterval(timer);
        }
    }, speed);
});
</script>
@endpush
@endsection