<!-- Topbar Start -->

<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
        <a href="{{route('home')}}" class="navbar-brand p-0">
            <h1 class="m-0"><i class="fa fa-user-tie me-2"></i>Виртуальный тур</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="{{route('home')}}" class="nav-item nav-link {{request()->routeIs('home')? 'active' : ''}}">Home</a>
                <a href="{{route('about')}}" class="nav-item nav-link {{request()->routeIs('about')? 'active' : ''}}">About</a>
                <a href="{{route('service')}}" class="nav-item nav-link {{request()->routeIs('service')? 'active' : ''}}">Services</a>
                
                <a href="{{route('contact')}}" class="nav-item nav-link {{request()->routeIs('contact')?'active':''}}">Contact</a>
            </div>
            <button type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></button>
       
        </div>
    </nav>
</div>
<!-- Navbar End -->