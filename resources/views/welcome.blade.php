<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DHT22 Sensor Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top left, #473472, #53629E, #87BAC3);
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        .particle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            animation: float 10s infinite ease-in-out;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); opacity: 0.7; }
            50% { transform: translateY(-30px) scale(1.3); opacity: 0.4; }
            100% { transform: translateY(0) scale(1); opacity: 0.7; }
        }

        .sensor-card {
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
            transition: all 0.35s ease;
            color: #fff;
        }

        .sensor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
        }

        .temperature {
            background: linear-gradient(135deg, rgba(230, 60, 60, 0.4), rgba(255, 160, 122, 0.3));
        }

        .humidity {
            background: linear-gradient(135deg, rgba(0, 190, 255, 0.4), rgba(80, 230, 255, 0.3));
        }

        h1 {
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.4);
        }

        .reading {
            font-size: 2.5rem;
            font-weight: 700;
            margin-top: 10px;
        }

        footer {
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="particle" style="top: 10%; left: 15%; animation-delay: 0s;"></div>
    <div class="particle" style="top: 40%; left: 75%; animation-delay: 2s;"></div>
    <div class="particle" style="top: 70%; left: 25%; animation-delay: 4s;"></div>
    <div class="particle" style="top: 80%; left: 80%; animation-delay: 6s;"></div>

    <div class="container py-5 text-center">
        <h1 class="mb-5">🌡️ Monitoring DHT22 Sensor</h1>
        <div class="row justify-content-center g-4">
            <div class="col-10 col-md-4 sensor-card temperature mx-2">
                <i class="bi bi-thermometer-half fs-1"></i>
                <h5 class="mt-2">Temperature</h5>
                <div class="reading"><span id="temperature">--</span> °C</div>
            </div>

            <div class="col-10 col-md-4 sensor-card humidity mx-2">
                <i class="bi bi-droplet-half fs-1"></i>
                <h5 class="mt-2">Humidity</h5>
                <div class="reading"><span id="humidity">--</span> %</div>
            </div>
        </div>
        
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            function getData() {
                $.ajax({
                    type: "GET",
                    url: "/get-data",
                    success: function (response) {
                        $("#temperature").text(response.temperature);
                        $("#humidity").text(response.humidity);
                    }
                });
            }
            setInterval(getData, 2000);
        });
    </script>
</body>
</html>