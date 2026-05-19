<nav class="navbar navbar-default top-bar affix" data-spy="affix" data-offset-top="250">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="{{ route('index') }}">Voyage</a>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="{{ route('index') }}">Maison</a></li>


                <li><a href="{{ route('index') }}#todo">Liste de choses à faire</a></li>
                <li><a href="{{ route('index') }}#video-sec">Vidéo</a></li>
                <li><a href="{{ route('index') }}#hotels">Hôtels</a></li>

                <li><a href="{{ route('locations') }}">Meilleurs emplacements</a></li>
                <li><a href="{{ route('contact') }}">Rester en contact</a></li>

                <li><a href="{{ route('login') }}">Se connecter</a></li>
            </ul>
        </div>
    </div>
</nav>
