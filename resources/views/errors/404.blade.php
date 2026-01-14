<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f2f5, #ffffff);
            color: #1c1c1e;
        }

        .not-found-section {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .not-found-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(18px);
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(31, 38, 135, 0.25);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .not-found-card:hover {
            transform: scale(1.01);
        }

        .not-found-image {
            max-width: 100%;
            height: auto;
            margin-bottom: 30px;
        }

        .not-found-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .not-found-text {
            font-size: 1.125rem;
            color: #555;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .not-found-card {
                padding: 40px 20px;
            }

            .not-found-title {
                font-size: 2rem;
            }

            .not-found-text {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<section class="not-found-section">
    <div class="not-found-card">
        <img src="{{ static_asset('assets/img/404.svg') }}" alt="404 Image" class="not-found-image" height="260">
        <h1 class="not-found-title">{{ translate('Page Not Found!') }}</h1>
        <p class="not-found-text">{{ translate('The page you are looking for has not been found on our server.') }}</p>
    </div>
</section>

</body>
</html>
