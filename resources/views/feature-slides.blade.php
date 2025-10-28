<style>
    .featured-vehicles {
        padding: 0px 20px;
        max-width: 100%;
        margin-top: 40px;
    }

    .featuredHeading {
        text-align: center;
        margin-bottom: 30px;
        font-size: 32px;
        color: #333;
    }


    .featured-slide {
        position: relative;

    }

    .custom-card {
        height: 380px;
        width: 360px !important;
        border-radius: 10px;
        box-shadow: 0 4px 5px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        background-color: white;
        transition: transform 0.3s ease;
        display: flex !important;
        flex-direction: column;

    }


    .featured-slide .slick-track {
        margin-bottom: 20px;
        margin-left: 20px;
        margin-right: 20px;
        margin-top: 20px;
    }

    .image-slider .slick-track {
        margin-left: 0 !important;
        margin-top: 0 !important;
    }


    .custom-card:hover {
        transform: translateY(-10px);
    }


    .image-wrapper {
        padding: 4px;
        height: 250px;
        position: relative;
    }

    .image-slider,
    .image-container,
    .image-inner {
        height: 100%;
        margin: 0;
        padding: 0;
    }


    .image-slider-wrapper {
        position: relative;
    }

    .custom-prev,
    .custom-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(255, 255, 255, 0.38) !important;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .custom-prev {
        left: 20px;
    }

    .custom-next {
        right: 20px;
    }

    .image-slider-wrapper:hover .custom-prev,
    .image-slider-wrapper:hover .custom-next {
        opacity: 1;
    }

    .custom-prev,
    .custom-next {
        z-index: 10;
    }

    .image-inner {
        border-radius: 4px;
        overflow: hidden;
    }

    .image-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
        image-rendering: auto;
        backface-visibility: hidden;
        transform-style: preserve-3d;
        will-change: transform;
    }

    .image-inner:hover img {
        transform: scale(1.05);
    }


    .custom-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 120px;
    }


    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: transparent;
        border: none;
    }

    .card-title {
        font-size: 18px;
        color: #181818;
    }

    .car-year {
        padding: 2px 10px;
        /* border: 2px dotted #666; */
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
    }


    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: transparent;
        border: none;
    }

    .car-info {
        display: flex;
        align-items: center;
    }

    .info-icon {
        width: 25px;
        margin-right: 8px;
    }

    .info-text {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 10px;
    }

    .info-value {
        font-size: 12px;
        font-weight: 700;
    }


    .action-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .whatsapp-box {
        background-color: rgba(213, 172, 109, 0.1) !important;
        padding: 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }

    .whatsapp-box:hover {
        background-color: rgb(0, 0, 0) !important;
    }

    .whatsapp-icon {
        width: 18px;
        height: 18px;
    }

    .more-detail-btn {
        background-color: #d5ac6d;
        border: none;
        color: #000;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 700;
    }

    .more-detail-btn:hover {
        background-color: #000;
        color: #fff;
    }

    @media screen and (min-width: 320px) and (max-width: 480px) {
        .custom-card {
            height: 300px;
            width: 100% !important;
            margin: 10px auto !important;
        }

        .image-wrapper {
            height: 180px;
        }

        .featured-slide .slick-track {
            margin: 10px !important;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }
    }

    @media screen and (min-width: 481px) and (max-width: 767px) {
        .custom-card {
            height: 320px;
            width: 260px !important;
            margin: 10px auto !important;
        }

        .image-wrapper {
            height: 200px;
        }

        .featured-slide .slick-track {
            margin: 15px !important;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }
    }

    @media screen and (min-width: 768px) and (max-width: 1023px) {
        .custom-card {
            height: 330px;
            width: 280px !important;
            margin: 10px !important;
        }

        .image-wrapper {
            height: 210px;
        }

        .featured-slide .slick-track {
            margin: 15px 20px !important;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }
    }

    @media screen and (min-width: 1024px) and (max-width: 1200px) {
        .custom-card {
            height: 300px;
            width: 250px !important;
            margin-left: 0px !important;
        }

        .featured-slide .slick-track {
            margin-bottom: 20px;
            margin-left: 10px;
            margin-right: 10px;
            margin-top: 20px;
        }

        .image-wrapper {
            height: 210px;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }
    }

    @media screen and (min-width: 1360px) and (max-width: 1370px) {
        .custom-card {
            height: 370px;
            width: 355px !important;
            margin-left: 0px !important;
            margin: 0 37px;
        }

        .featured-slide .slick-track {
            margin-bottom: 20px;
            margin-left: 10px !important;
            margin-right: 10px !important;
            margin-top: 20px;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }

        .image-wrapper {
            height: 250px;
        }

        .image-slider .slick-track {
            margin-left: 0 !important;
            margin-top: 0 !important;
        }

        .custom-card-body {
            height: 110px;
        }
    }
</style>

<section class="featured-vehicles">
    <div class="container" style="max-width: 90%;">
        <div class="d-flex justify-content-center">
            <img class="logo-light-2 logoImg" src="https://exoticcars.ae/img/logo-light%203.svg" alt="image" height="200px" width="200px">
        </div>
        <p class="title text-center featuredHeading">FEATURED VEHICLES</p>

        <div class="featured-slide">

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper"> 
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper"> 
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper">
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper"> 
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper"> 
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="image-wrapper">
                    <div class="image-slider-wrapper"> 
                        <div class="image-slider">
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/main995634.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-1203891.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-2133645.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-3685983.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-5861640.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-6832107.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-8703334.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                            <div class="image-container">
                                <div class="image-inner">
                                    <img src="https://exoticcars.ae/uploads/cars/ferrari-f12-tdf/image-10955913.jpg" alt="Ferrari F12 TDF">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-card-body">
                    <div class="card-header">
                        <h5 class="card-title">Ferrari F12 TDF</h5>
                        <div class="car-year">2018</div>
                    </div>
                    <div class="card-footer">
                        <div class="car-info">
                            <img src="https://exoticcars.ae/img/dashboard%201.png" alt="Km Icon" class="info-icon">
                            <div class="info-text">
                                <span class="info-label">Kilometers</span>
                                <span class="info-value">5000 KM</span>
                            </div>
                        </div>
                        <div class="action-group">
                            <a href="https://api.whatsapp.com/send?phone=971559020734&text=I%27m%20interested%20in%20this%20car%3A%20https%3A%2F%2Fexoticcars.ae%2FFerrari-F12-TDF%2F5254" target="_blank" class="whatsapp-box">
                                <img src="{{ asset('brownsap.png') }}" alt="WhatsApp" class="whatsapp-icon">
                            </a>
                            <button class="more-detail-btn">More Detail</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        $('.featured-slide').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            infinite: true,
            dots: true,
            arrows: true,
            centerMode: false,
            variableWidth: true,
            responsive: [{
                    breakpoint: 1366,
                    settings: {
                        slidesToShow: 1,
                        variableWidth: true
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 1,
                        variableWidth: true
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        variableWidth: true
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        variableWidth: false,
                        centerMode: true,
                        centerPadding: '40px'
                    }
                }
            ]
        });
        $('.image-slider-wrapper').each(function() {
            const $slider = $(this).find('.image-slider');
            $slider.slick({
                dots: false,
                arrows: true,
                infinite: true,
                slidesToShow: 1,
                adaptiveHeight: true,
                appendArrows: $(this),
                prevArrow: `
                <button type="button" class="custom-prev">
                    <img src="/2.png" alt="Previous" style="width:12px;height:12px" />
                </button>`,
                nextArrow: `
                <button type="button" class="custom-next">
                    <img src="/1.png" alt="Next" style="width:12px;height:12px" />
                </button>`
            });
        });
    });
</script>