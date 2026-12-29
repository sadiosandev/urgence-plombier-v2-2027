<li class="{{ Request::is('articles*') ? 'active' : '' }}">
    <a href="{{ route('articles.index') }}"><i class="fa fa-edit"></i><span>Articles</span></a>
</li>

<li class="{{ Request::is('villes*') ? 'active' : '' }}">
    <a href="{{ route('villes.index') }}"><i class="fa fa-edit"></i><span>Villes</span></a>
</li>

<li class="{{ Request::is('villeImages*') ? 'active' : '' }}">
    <a href="{{ route('villeImages.index') }}"><i class="fa fa-edit"></i><span>Ville Images</span></a>
</li>

<li class="{{ Request::is('categories*') ? 'active' : '' }}">
    <a href="{{ route('categories.index') }}"><i class="fa fa-edit"></i><span>Categories</span></a>
</li>

<li class="{{ Request::is('tags*') ? 'active' : '' }}">
    <a href="{{ route('tags.index') }}"><i class="fa fa-edit"></i><span>Tags</span></a>
</li>

