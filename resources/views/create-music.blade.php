<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Gallery - Create</title>
    <style>
        /* Modern CSS Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #111;
            line-height: 1.6;
        }

        /* Semantic Header */
        header {
            padding: 20px 40px;
            border-bottom: 1px solid #f0f0f0;
        }

        header a {
            text-decoration: none;
            color: inherit;
            font-size: 24px;
            font-weight: 600;
        }

        /* Main Container */
        main {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
            letter-spacing: -0.5px;
        }

        /* Semantic Form Styling */
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #fff;
        }

        /* Matching the blue focus state from your image */
        input:focus {
            outline: none;
            border-color: #a4c5f9;
            box-shadow: 0 0 0 4px rgba(164, 197, 249, 0.25);
        }

        /* Buttons Section */
        .actions {
            margin-top: 10px;
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-submit {
            background-color: #fff;
            border: 1px solid #ccc;
            color: #111;
        }

        .btn-submit:hover {
            background-color: #f9f9f9;
            border-color: #999;
        }

        .btn-cancel {
            background: none;
            border: none;
            color: #666;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 600px) {
            main { margin-top: 30px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="index.html">Music Gallery</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Create music</h2>
            
            <form action="{{ route("store-music") }}" method="POST" id="createForm">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <label for="artist">Artist</label>
                    <input type="text" id="artist" name="artist" placeholder="Artist" required>
                </div>

                <div class="form-group">
                    <label for="genre">Genre</label>
                    <input type="text" id="genre" name="genre" placeholder="Genre" required>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-submit">Add Music</button>
                    <a href="index.html" class="btn btn-cancel">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <script>
        // Optional: Logic to handle data if you want to pass it back to the index
        document.getElementById('createForm').onsubmit = function(e) {
            // In a real app, you'd send this to a database
            // For now, it will just redirect to your main file
            console.log("Form submitted!");
        };
    </script>
</body>
</html>