<!-- Navbar -->
@php
  $currentUser = auth()->user();
  $profileRole = $currentUser->role === 'superadmin' ? 'Super Admin' : 'Admin';
  $profileRoleBadge = $currentUser->role === 'superadmin' ? 'badge-warning' : 'badge-info';
@endphp

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <img src="{{ asset('adminlte3/dist/img/user2-160x160.jpg') }}"
          class="user-image img-circle" alt="Foto profil {{ $currentUser->name }}">
          <span class="d-none d-md-inline">{{ $currentUser->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <!-- User image -->
          <li class="user-header bg-primary">
            <img src="{{ asset('adminlte3/dist/img/user2-160x160.jpg') }}"
            class="img-circle" alt="Foto profil {{ $currentUser->name }}">

            <p class="mb-1">{{ $currentUser->name }}</p>
            <span class="badge {{ $profileRoleBadge }}">{{ $profileRole }}</span>
            <div class="mt-1"><small>{{ $currentUser->email }}</small></div>
          </li>

          <!-- Menu Footer-->
          <li class="user-footer">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-sm btn-danger float-right">
                <i class="fas fa-sign-out-alt"></i> Logout
              </button>
            </form>
          </li>
        </ul>
      </li>   
    </ul>
  </nav>
  <!-- /.navbar -->
