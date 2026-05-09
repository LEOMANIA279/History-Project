<!-- Topbar Start -->

<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
        <a href="{{route('home')}}" class="navbar-brand p-0">
            <h1 class="m-0">LETI</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="{{route('home')}}" class="nav-item nav-link {{request()->routeIs('home')? 'active' : ''}}">ГЛАВНАЯ</a>
                <a href="{{route('about')}}" class="nav-item nav-link {{request()->routeIs('about')? 'active' : ''}}">ИСТОРИЯ</a>
                <a href="{{route('service')}}" class="nav-item nav-link {{request()->routeIs('service')? 'active' : ''}}">ОБРОЗОВАТЕЛЬНЫЕ ПРОГРАММЫ</a>
                
                <a href="{{route('contact')}}" class="nav-item nav-link {{request()->routeIs('contact')?'active':''}}">КОНТАКТЫ</a>
            </div>
            <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">КОРПУСА</a>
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
            <button type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></button>
        </div>
    </nav>
</div>
<!-- Navbar End -->