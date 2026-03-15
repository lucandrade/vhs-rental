<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>VHS Rental System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/home">VHS Rental</a>
        @auth
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-current="page" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rentals.*') ? 'active' : '' }}" aria-current="page" href="{{ route('rentals.index') }}">Rentals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" aria-current="page" href="{{ route('customers.index') }}">Customers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('movies.*') ? 'active' : '' }}" aria-current="page" href="{{ route('movies.index') }}">Movies</a>
                </li>
            </ul>
            <div class="ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>
<div class="modal fade" id="chatbotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Help</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="chatbotModalBody">
        </div>
    </div>
  </div>
</div>
<button id="chat-toggle" class="btn btn-primary rounded-circle shadow d-none"@auth style="display: inline-block!important" @endauth>
    💬
</button>

<div id="chat-window" class="card shadow d-none">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fs-6">VHS Assistant</h5>
        <button id="chat-close" class="btn-close btn-close-white" aria-label="Close"></button>
    </div>
    
    <div class="card-body" id="chat-history">
        <div class="chat-message bot-message mb-3">
            <div class="p-2 rounded bg-light text-dark d-inline-block float-start">
                Hi there! How can I help you?
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    
    <div class="card-footer bg-white">
        <div id="chat-loading" class="text-muted small mb-2 d-none">
            <span class="spinner-grow spinner-grow-sm text-primary" role="status" aria-hidden="true"></span>
            Thinking...
        </div>
        <div class="input-group">
            <input type="text" id="chat-input" class="form-control" placeholder="Type a message...">
            <button class="btn btn-primary" id="chat-send">Send</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@vite(['resources/js/app.js'])
</body>
</html>