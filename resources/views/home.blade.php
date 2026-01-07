@extends('layouts.app')

@section('title', 'Home')

@section('style')
<style>
.hero {
    position: relative;
    min-height: 100vh;
    background:
        linear-gradient(to bottom, rgba(0,0,0,.35), rgba(0,0,0,.9)),
        url('{{ asset('img/header.jpg') }}');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.hero-content {
    max-width: 640px;
    text-align: center;
    padding: 20px;
    animation: fadeInUp .8s ease-out;
}

.hero h1 {
    font-size: 3.3rem;
    font-weight: 700;
    color: #fff;
    text-shadow: 0 0 24px rgba(255,255,255,.35);
}

.hero p {
    margin-top: 12px;
    font-size: 1.15rem;
    color: #ddd;
    line-height: 1.6;
}

.animated-button-thin {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 11px 30px;
    border-radius: 999px;
    font-size: .95rem;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    overflow: hidden;
    background: transparent;

    border: 1px solid rgba(255,255,255,.8);
    transition: all .4s ease;
}

.animated-button-thin svg {
    width: 18px;
    fill: #fff;
    transition: transform .4s ease, opacity .4s ease;
}

.animated-button-thin .arr {
    opacity: 0;
    transform: translateX(-6px);
}

.animated-button-thin .text {
    transition: transform .4s ease;
}

.animated-button-thin:hover {
    background: rgba(255,255,255,.95);
    color: #111;
    box-shadow: 0 0 18px rgba(255,255,255,.35);
}

.animated-button-thin:hover .text {
    transform: translateX(-6px);
}

.animated-button-thin:hover .arr {
    opacity: 1;
    transform: translateX(4px);
    fill: #111;
}

.animated-button-thin:active {
    transform: scale(.97);
}

.section {
    padding: 90px 8%;
}

.section h2 {
    color: #fff;
    font-size: 2.1rem;
    margin-bottom: 18px;
}

.section p {
    color: #bbb;
    font-size: 1.05rem;
    line-height: 1.7;
}

.service-card {
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 20px;
    padding: 32px 28px;
    transition: all .35s ease;
    backdrop-filter: blur(10px);
}

.service-card:hover {
    transform: translateY(-10px);
    background: rgba(255,255,255,.1);
    box-shadow: 0 14px 36px rgba(0,0,0,.45);
}

.service-card h5 {
    color: #fff;
    font-size: 1.3rem;
    margin-bottom: 12px;
}

.service-card p {
    color: #bbb;
    font-size: .95rem;
}

.contact-info p {
    color: #ddd;
    margin-bottom: 0.25rem;
}

.contact-social {
    justify-content: center;
    gap: 15px;
}

.contact-social .btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0;
    padding: 0;
    font-size: 1.1rem;
    transition: transform 0.2s;
}

.contact-social .btn:hover {
    transform: scale(1.15);
}

#contact {
        padding: 60px 0;
}
    
#contact h2 {
    font-size: 2rem;
    font-weight: 600;
    color: white;
    margin-bottom: 40px;
}
    
.contact-card, .social-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}
    
.contact-card:hover, .social-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    border-color: rgba(255, 255, 255, 0.2);
}
    
.card-body {
    padding: 32px;
}
    
.card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: white;
    position: relative;
    padding-bottom: 12px;
}
    
.card-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: white;
    border-radius: 2px;
}
    
.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 12px 0;
}
    
.contact-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
    flex-shrink: 0;
}
    
    .contact-details h6 {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 4px;
    }
    
    .contact-details p {
        font-size: 0.95rem;
        color: white;
        font-weight: 400;
    }
    
    .social-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .social-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-item:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        transform: translateX(5px);
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: white;
        flex-shrink: 0;
    }
    
    .social-icon.instagram {
        background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
    }
    
    .social-icon.twitter {
        background: #000000;
    }
    
    .social-icon.linkedin {
        background: #0077B5;
    }
    
    .social-icon.whatsapp {
        background: #25D366;
    }
    
    .social-details h6 {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 4px;
    }
    
    .social-details p {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 400;
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 24px;
        }
        
        .contact-item, .social-item {
            padding: 10px 0;
        }
        
        .contact-icon, .social-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
    }
    
@media (max-width: 576px) {
    .row {
        flex-direction: column;
    }
        
    .col-md-6 {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.4rem;
    }

    .hero p {
        font-size: 1rem;
    }

    .section {
        padding: 70px 6%;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection

@section('content')

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Heitgh</h1>
        <p>Logistic Company managed by KITA</p>

        <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap">

            <a href="{{ route('order.index') }}" class="animated-button-thin">
                <span class="text">Order Now</span>
                <svg class="arr" viewBox="0 0 24 24">
                    <path d="M16.17 11L10.8 5.64 12.22 4.22 20 12l-7.78 7.78-1.42-1.42L16.17 13H4v-2h12.17z"/>
                </svg>
            </a>

            <a href="{{ route('track.index') }}" class="animated-button-thin">
                <span class="text">Track Shipment</span>
                <svg class="arr" viewBox="0 0 24 24">
                    <path d="M16.17 11L10.8 5.64 12.22 4.22 20 12l-7.78 7.78-1.42-1.42L16.17 13H4v-2h12.17z"/>
                </svg>
            </a>

        </div>
    </div>
</section>

<section class="section">
    <h2>Who We Are</h2>
    <p class="col-md-8 px-0">
        Heitgh adalah perusahaan logistik yang bergerak di bidang pengiriman barang
        melalui jalur udara, darat, dan laut. Kami memberikan layanan aman,
        efisien, dan transparan dengan sistem tracking modern.
    </p>
</section>

<section class="section">
    <h2>Our Services & Advantages</h2>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="service-card">
                <h5>✈ Airborne Delivery</h5>
                <p>Pengiriman cepat via udara untuk kebutuhan mendesak.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="service-card">
                <h5>🚚 Truck Transportation</h5>
                <p>Distribusi darat fleksibel dan efisien antar kota.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="service-card">
                <h5>🚢 Ocean Freight</h5>
                <p>Pengiriman skala besar via laut untuk ekspor & logistik berat.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="contact">
    <div class="container">
        <h2 class="mb-4 text-center">Contact Us For More</h2>
        
        <div class="row g-4 justify-content-center">
            <!-- Contact Info Card -->
            <div class="col-md-6">
                <div class="contact-card h-100">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Contact Info</h3>
                        <div class="contact-info">
                            <div class="contact-item mb-3">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h6 class="mb-1">Email</h6>
                                    <p class="mb-0">support@heitgh.mail</p>
                                </div>
                            </div>
                            
                            <div class="contact-item mb-3">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="contact-details">
                                    <h6 class="mb-1">Phone</h6>
                                    <p class="mb-0">+62 812-3456-7890</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h6 class="mb-1">Address</h6>
                                    <p class="mb-0">Jakarta, Indonesia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Social Media Card -->
            <div class="col-md-6">
                <div class="social-card h-100">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Our Social Media</h3>
                        <div class="social-media">
                            <div class="social-grid">
                                <a href="https://instagram.com" class="social-item" target="_blank">
                                    <div class="social-icon instagram">
                                        <i class="bi bi-instagram"></i>
                                    </div>
                                    <div class="social-details">
                                        <h6 class="mb-1">Instagram</h6>
                                        <p class="mb-0">@heitgh_logistics</p>
                                    </div>
                                </a>
                                
                                <a href="https://x.com" class="social-item" target="_blank">
                                    <div class="social-icon twitter">
                                        <i class="bi bi-twitter-x"></i>
                                    </div>
                                    <div class="social-details">
                                        <h6 class="mb-1">Twitter/X</h6>
                                        <p class="mb-0">@heitgh_logistics</p>
                                    </div>
                                </a>
                                
                                <a href="https://linkedin.com" class="social-item" target="_blank">
                                    <div class="social-icon linkedin">
                                        <i class="bi bi-linkedin"></i>
                                    </div>
                                    <div class="social-details">
                                        <h6 class="mb-1">LinkedIn</h6>
                                        <p class="mb-0">Heitgh Logistics</p>
                                    </div>
                                </a>
                                
                                <a href="https://whatsapp.com" class="social-item" target="_blank">
                                    <div class="social-icon whatsapp">
                                        <i class="bi bi-whatsapp"></i>
                                    </div>
                                    <div class="social-details">
                                        <h6 class="mb-1">WhatsApp</h6>
                                        <p class="mb-0">+62 812-3456-7890</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Contact Section Styles */
    #contact {
        padding: 60px 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%);
    }
    
    #contact h2 {
        font-size: 2rem;
        font-weight: 600;
        color: white;
        margin-bottom: 40px;
    }
    
    /* Card Common Styles */
    .contact-card, .social-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    
    .contact-card:hover, .social-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        border-color: rgba(255, 255, 255, 0.2);
    }
    
    .card-body {
        padding: 32px;
    }
    
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: white;
        position: relative;
        padding-bottom: 12px;
    }
    
    .card-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: white;
        border-radius: 2px;
    }
    
    /* Contact Card Specific */
    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 12px 0;
    }
    
    .contact-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    
    .contact-details h6 {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 4px;
    }
    
    .contact-details p {
        font-size: 0.95rem;
        color: white;
        font-weight: 400;
    }
    
    /* Social Card Specific */
    .social-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .social-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    /* Efek hover yang diperbaiki */
    .social-item:hover {
        background: white !important;
        border-color: white !important;
        transform: translateX(5px);
    }
    
    .social-item:hover .social-details h6,
    .social-item:hover .social-details p {
        color: #000 !important;
    }
    
    /* Logo tetap berwarna saat hover */
    .social-item:hover .social-icon.instagram {
        background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D) !important;
    }
    
    .social-item:hover .social-icon.twitter {
        background: #000000 !important;
    }
    
    .social-item:hover .social-icon.linkedin {
        background: #0077B5 !important;
    }
    
    .social-item:hover .social-icon.whatsapp {
        background: #25D366 !important;
    }
    
    /* Warna icon tetap putih saat hover */
    .social-item:hover .social-icon {
        color: white !important;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: white;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    
    .social-icon.instagram {
        background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
    }
    
    .social-icon.twitter {
        background: #000000;
    }
    
    .social-icon.linkedin {
        background: #0077B5;
    }
    
    .social-icon.whatsapp {
        background: #25D366;
    }
    
    .social-details h6 {
        font-size: 0.875rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 4px;
        transition: color 0.3s ease;
    }
    
    .social-details p {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 400;
        transition: color 0.3s ease;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .card-body {
            padding: 24px;
        }
        
        .contact-item, .social-item {
            padding: 10px 0;
        }
        
        .contact-icon, .social-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .row {
            flex-direction: column;
        }
        
        .col-md-6 {
            width: 100%;
        }
    }
</style>
@endsection
