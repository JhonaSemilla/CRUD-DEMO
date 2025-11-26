<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top
shadow">
<ul class="navbar-nav ml-auto">
<!-- User Info -->
<li class="nav-item dropdown no-arrow">
<a class="nav-link dropdown-toggle" href="#" id="userDropdown"
role="button"
data-toggle="dropdown">
<span class="mr-2 d-none d-lg-inline text-gray-600 small">
{{ Auth::user()->name }}
</span>
<i class="fas fa-user-circle fa-lg"></i>
</a>
<div class="dropdown-menu dropdown-menu-right shadow animated--growin">
<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="dropdown-item">
<i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray400"></i>
Logout
</button>
</form>
</div>
</li>
</ul>
</nav>