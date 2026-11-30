<h1>Page not found.</h1>

@if($otherVersions->isEmpty())
    <p>This page may have been moved or removed. Use the search or the navigation to find what you are looking for.</p>
@else
    <p>This page does not exist for this version of Mage-OS but was found in other versions.</p>

    <div>
        <ul class="list-custom leading-4 space-y-3">
            @foreach($otherVersions as $key => $title)
                <li><a href="{{ url('/docs/'.$key.'/'.$page) }}">{{ $title }}</a></li>
            @endforeach
        </ul>
    </div>
@endif
