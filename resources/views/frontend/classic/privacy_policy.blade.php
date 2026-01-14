<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #ece9e6, #ffffff);
            color: #1c1c1e;
        }

        .container {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(18px);
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(31, 38, 135, 0.25);
            padding: 40px;
            transition: transform 0.3s ease;
        }

        .glass-card:hover {
            transform: scale(1.01);
        }

        .policy-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 2rem;
            color: #111;
        }

        .policy-content {
            font-size: 1.15rem;
            line-height: 1.9;
            color: #444;
            text-align: justify;
        }

        .policy-content span[style*="background-color: rgb(255, 255, 0)"] {
            background-color: #ffeb3b !important;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .policy-title {
                font-size: 2.25rem;
            }

            .glass-card {
                padding: 25px;
            }

            .policy-content {
                font-size: 1.05rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-card">
        <h1 class="policy-title">
            {{ $privacy_policy->title }}
        </h1>
        <div class="policy-content">
            {!! $privacy_policy->description !!}
        </div>
    </div>
</div>

</body>
</html>
