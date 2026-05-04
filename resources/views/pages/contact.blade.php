@extends('layouts.app')
@section ('title', 'LETI - Contact')
@section ('content')


    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->


    <!-- Contact Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">КОНТАКТЫ</h5>
                <h1 class="mb-0">По всем вопросам экскурсии и тура обращайтесь к нам</h1>
            </div>
           
            <!-- Thêm thông báo alert -->
            <div id="messageAlert" style="display:none;" class="alert alert-dismissible fade show" role="alert">
                <span id="alertMessage"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
           
            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.1s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Телефон для справок</h5>
                            <h4 class="text-primary mb-0">+7 (812) 234-35-53</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.4s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Email для записи</h5>
                            <h4 class="text-primary mb-0">museum@etu.ru</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.8s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Наш адрес</h5>
                            <h4 class="text-primary mb-0">Санкт-Петербург, ул. Профессора Попова, д. 5</h4>
                        </div>
                    </div>
                </div>
            </div>
           
            <div class="row g-5">
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.3s">
                    <!-- Sửa form: thêm action, method và các name attributes -->
                    <form id="contactForm" action="{{ route('send.message') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control border-0 bg-light px-4"
                                       name="name" id="name"
                                       placeholder="Your Name" style="height: 55px;" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control border-0 bg-light px-4"
                                       name="email" id="email"
                                       placeholder="Your Email" style="height: 55px;" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control border-0 bg-light px-4"
                                       name="subject" id="subject"
                                       placeholder="Subject" style="height: 55px;">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control border-0 bg-light px-4 py-3"
                                          name="content" id="content"
                                          rows="4" placeholder="Message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit" id="submitBtn">
                                    Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.6s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1998.6348896482766!2d30.31937797707599!3d59.96788341069773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4696315308aee6ad%3A0xbc4ea93f1eae83c5!2z0KHQv9Cx0K3QotCjICLQm9Ck0KLQmCI!5e0!3m2!1sru!2sru!4v1712212345678!5m2!1sru!2sru"
                        frameborder="0" style="min-height: 350px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
       
        var submitBtn = $('#submitBtn');
        var originalText = submitBtn.html();
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...');
        submitBtn.prop('disabled', true);
       
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(), // Dùng serialize thay vì object
            success: function(response) {
                console.log('Response:', response);
               
                // Reset button ngay lập tức
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
               
                // Hiển thị thông báo
                if(response.success) {
                    alert('✓ ' + response.message);
                    $('#contactForm')[0].reset();
                } else {
                    alert('✗ ' + response.message);
                }
            },
            error: function(xhr) {
                console.log('Error:', xhr);
               
                // Reset button
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
               
                // Hiển thị lỗi
                var errorMsg = xhr.responseJSON?.message || 'Có lỗi xảy ra!';
                alert('✗ ' + errorMsg);
            }
        });
    });
});
</script>




<style>
    #messageAlert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        max-width: 500px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInRight 0.5s ease;
    }
   
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
   
    .spinner-border {
        width: 1rem;
        height: 1rem;
        border-width: 0.15em;
    }
   
    /* Style cho form khi có lỗi */
    .is-invalid {
        border-color: #dc3545 !important;
    }
   
    .invalid-feedback {
        display: block;
        font-size: 0.875rem;
        color: #dc3545;
        margin-top: 0.25rem;
    }
</style>
@endpush
