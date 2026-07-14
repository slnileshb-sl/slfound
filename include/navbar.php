<nav class="navbar navbar-expand-lg bg-dark navbar-dark py-2">
  <div class="container-fluid">

    <!-- Left: Bigger Logo -->
    <a href="index" class="navbar-brand">
      <img src="img/sl_foundation.png" alt="Logo" style="height:65px; width:auto; max-height:75px;">
    </a>

    <!-- Mobile Toggle + Donate on right -->
    <div class="d-flex align-items-center">
      <a href="contact" class="btn btn-warning btn-sm rounded-pill px-3 mr-2 d-lg-none"><b>DONATE</b></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <!-- Center Menu -->
    <div class="collapse navbar-collapse justify-content-center mt-2 mt-lg-0" id="navbarCollapse">
      <ul class="navbar-nav text-center px-4 py-2 rounded-pill shadow-sm mx-auto" style="background: rgba(255,255,255,0.1); 
      backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.25);">
        <li class="nav-item">
          <a href="index" class="nav-link active">Home</a>
        </li>
        
        <li class="nav-item dropdown">
          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">About</a>
          <div class="dropdown-menu">
            <a href="about_foundation" class="dropdown-item">About Foundation</a>
            <a href="what_we_do" class="dropdown-item">What We Do</a>
            <a href="careers" class="dropdown-item">Careers</a>
          </div>
        </li>
        
        <li class="nav-item"><a href="event" class="nav-link">Events</a></li>
        
        <li class="nav-item dropdown">
          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">What We Do</a>
          <div class="dropdown-menu">
            <a href="health" class="dropdown-item">Health</a>
            <a href="education" class="dropdown-item">Education</a>
            <a href="sports_for_developement" class="dropdown-item">Sports for Development</a>
            <a href="women_empowerment" class="dropdown-item">Women Empowerment</a>
            <a href="disaster_management" class="dropdown-item">Disaster Management</a>
          </div>
        </li>
        
        <li class="nav-item"><a href="blog" class="nav-link">Blog</a></li>
        <li class="nav-item"><a href="contact" class="nav-link">Contact</a></li>

        <!-- Donate inside collapse for mobile -->
        <li class="nav-item d-lg-none mt-2">
          <a href="#contact" class="btn btn-warning btn-block rounded-pill"><b>DONATE</b></a>
        </li>
      </ul>
    </div>

    <!-- Right: Donate button (Desktop only) -->
    <div class="d-none d-lg-flex">
      <a href="contact" class="btn btn-warning btn-md rounded-pill px-5 shadow-lg"><b>DONATE</b></a>
    </div>
  </div>
</nav>
