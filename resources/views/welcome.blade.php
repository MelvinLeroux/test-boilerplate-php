<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie Photos</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div id="loader" class="loader">
        <div class="spinner"></div>
    </div>

    <button id="theme-toggle" class="btn" style="position:fixed; top:10px; right:10px; z-index:1000;">
        🌞 / 🌙
    </button>

    <main style="max-width: 900px; margin: auto; padding: 20px; text-align: center;">

        <div class="search-form">
            <form action="{{ url('/') }}" method="GET">
                <label for="site-search">Search photos</label>
                <input
                    type="search"
                    id="site-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nature, city, people..."
                >
                <br>
                <button class="btn" type="submit">Search</button>
            </form>
        </div>

        <div class="gallery">
            @foreach ($items as $item)
                <img src="{{ $item['url'] }}" alt="">
                <br>
                <a class="btn btn-secondary" href="{{ url('/show/' . $item['id']) }}">Show photo</a>
                <br><br>
            @endforeach
        </div>

        <div style="margin-top: 20px;">
            @if (request()->get('page', 1) > 1)
                <a class="btn btn-secondary"
                    href="?search={{ request('search') }}&page={{ request('page') - 1 }}">
                    ← Previous
                </a>
            @endif

            <a class="btn"
                href="?search={{ request('search') }}&page={{ request('page', 1) + 1 }}">
                Next →
            </a>
        </div>

    </main>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');
            if(loader) loader.style.display = 'none';
        });

        const btn = document.getElementById('theme-toggle');

        if(localStorage.getItem('theme') === 'light'){
            document.body.classList.add('theme-light');
        }

        btn.addEventListener('click', () => {
            document.body.classList.toggle('theme-light');
            if(document.body.classList.contains('theme-light')){
                localStorage.setItem('theme','light');
            } else {
                localStorage.setItem('theme','dark');
            }
        });
    </script>

</body>
</html>
