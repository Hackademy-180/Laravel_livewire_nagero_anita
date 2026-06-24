<!-- nav -->
{{-- x immagine x laravel sempre gli asset percorso migliore :

<img src="{{ asset('media/logo.jpg') }}" class="img-fluid" width="50"

--}}


<nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand" href="{{ route('homepage') }}">
       
       <img src="{{ asset('media/logo.jpg') }}" alt="logo" class="img-fluid me-2" width="40">LiveWire
       </a>
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('homepage') }}">Homepage</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('articles.create')}}">Crea articolo</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="{{ route('articles.index')}}">Vedi lista articoli</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Dropdown
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('counter') }}">Contatore</a></li>
                        <li><a class="dropdown-item" href="{{ route('posts') }}">Posts,vedi..</a></li>
                    </ul>
                </li>
            </ul>
                
                
                  
           
        </div>
    </div>
</nav>