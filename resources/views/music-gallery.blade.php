<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Gallery</title>
    <style>
        /* CSS Reset and Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #ffffff;
            color: #333;
            line-height: 1.5;
        }

        /* Semantic Layout */
        header {
            padding: 20px 40px;
            border-bottom: 1px solid #eee;
        }

        header h1 {
            font-size: 24px;
            font-weight: 600;
        }

        main {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .content-header {
            margin-bottom: 20px;
        }

        .content-header h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        /* Buttons */
        .btn-create {
            background: white;
            border: 1px solid #ccc;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-create:hover {
            background: #f5f5f5;
        }

        /* The Music Card (Semantic Article) */
        .music-card {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 25px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-top: 20px;
        }

        .music-info h3 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .artist-name {
            color: #555;
            font-size: 16px;
        }

        .genre {
            color: #777;
            font-size: 14px;
            margin-top: 4px;
        }

        /* Actions Dropdown Button */
        .actions-btn {
            background: white;
            border: 1px solid #ccc;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions-btn::after {
            content: "▼";
            font-size: 8px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Music Gallery</h1>
    </header>

    <main>
        <section class="content-header">
            <h2>Music</h2>
            <a href="{{ route(name:'create-music') }}">   <button class="btn-create">Create music</button></a>
         
        </section>  

        <section id="music-list">
          @foreach($musics as $music) 
    <article class="music-card">
        <div class="music-info">
            <h3>{{ $music->name }}</h3>
            <p class="artist-name">{{ $music->artist }}</p>
            <p class="genre">{{ $music->genre }}</p>
        </div>
        
        <div class="music-actions">
            <button class="actions-btn">Actions</button>
        </div>
    </article>
@endforeach
        </section>
    </main>

</body>
</html>