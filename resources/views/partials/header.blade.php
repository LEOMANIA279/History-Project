<!-- Topbar Start -->
<div class="container-fluid bg-dark px-5 d-none d-lg-block">
    <div class="row gx-0">
        <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>123 Street, New York, USA</small>
                <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>+012 345 6789</small>
                <small class="text-light"><i class="fa fa-envelope-open me-2"></i>info@example.com</small>
            </div>
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-instagram fw-normal"></i></a>
                <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
        <a href="{{route('home')}}" class="navbar-brand p-0">
            <h1 class="m-0"><i class="fa fa-user-tie me-2"></i>Startup</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="{{route('home')}}" class="nav-item nav-link {{request()->routeIs('home')? 'active' : ''}}">Home</a>
                <a href="{{route('about')}}" class="nav-item nav-link {{request()->routeIs('about')? 'active' : ''}}">About</a>
                <a href="{{route('service')}}" class="nav-item nav-link {{request()->routeIs('service')? 'active' : ''}}">Services</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="{{ route('building.show', 'building-0') }}" class="dropdown-item">building-0</a>
                        <a href="{{ route('building.show', 'building-1') }}" class="dropdown-item">building-1</a>
                        <a href="{{ route('building.show', 'building-2') }}" class="dropdown-item">building-2</a>
                        <a href="{{ route('building.show', 'building-3') }}" class="dropdown-item">building-3</a>
                        <a href="{{ route('building.show', 'building-4') }}" class="dropdown-item">building-4</a>
                        <a href="{{ route('building.show', 'building-5') }}" class="dropdown-item">building-5</a>
                        <a href="{{ route('building.show', 'building-6') }}" class="dropdown-item">building-6</a>
                        <a href="{{ route('building.show', 'building-7') }}" class="dropdown-item">building-7</a>
                        <a href="{{ route('building.show', 'building-8') }}" class="dropdown-item">building-8</a>
                        <a href="{{ route('building.show', 'building-D') }}" class="dropdown-item">building-D</a>
                        <a href="{{ route('building.show', 'building-9') }}" class="dropdown-item">building-9</a>
                        <a href="{{ route('building.show', 'building-C') }}" class="dropdown-item">building-C</a>
                        <a href="{{ route('building.show', 'building-tp') }}" class="dropdown-item">building-tp</a>
                        <a href="{{ route('building.show', 'building-p') }}" class="dropdown-item">building-p</a>



                    </div>
                </div>
                <a href="{{route('contact')}}" class="nav-item nav-link {{request()->routeIs('contact')?'active':''}}">Contact</a>
            </div>
            <button type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></button>
            <a href="https://htmlcodex.com/startup-company-website-template" class="btn btn-primary py-2 px-4 ms-3">Download Pro Version</a>
        </div>
    </nav>
</div>
<!-- Navbar End -->