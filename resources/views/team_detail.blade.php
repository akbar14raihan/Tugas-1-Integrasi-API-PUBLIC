<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Tim - {{ $team['name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; padding: 40px 0; }
        .main-card { border: none; border-radius: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: white; }
        .match-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 15px; transition: 0.3s; }
        .match-card:hover { transform: translateY(-5px); border-color: #3b82f6; }
        .score-box { background: #1e3a8a; color: white; padding: 5px 15px; border-radius: 10px; font-weight: 700; min-width: 80px; }
        .status-win { color: #10b981; } .status-loss { color: #ef4444; } .status-draw { color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card main-card p-5 text-center mb-4">
                    <img src="{{ $team['crest'] }}" width="120" class="mx-auto mb-3">
                    <h1 class="fw-bold">{{ $team['name'] }}</h1>
                    <p class="text-muted"><i class="fas fa-landmark me-2"></i>{{ $team['venue'] }} | Berdiri: {{ $team['founded'] }}</p>
                    <div class="mt-2">
                        <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                    </div>
                </div>

                <h4 class="fw-bold mb-4 mt-5"><i class="fas fa-history me-2 text-primary"></i>5 Pertandingan Terakhir</h4>
                @foreach($matches as $match)
                <div class="match-card p-4 mb-3">
                    <div class="row align-items-center text-center">
                        <div class="col-md-4">
                            <span class="d-block fw-bold text-truncate">{{ $match['homeTeam']['name'] }}</span>
                        </div>
                        <div class="col-md-4 my-2 my-md-0">
                            <div class="d-inline-block score-box">
                                {{ $match['score']['fullTime']['home'] }} - {{ $match['score']['fullTime']['away'] }}
                            </div>
                            <div class="small mt-1 text-muted">{{ date('d M Y', strtotime($match['utcDate'])) }}</div>
                        </div>
                        <div class="col-md-4">
                            <span class="d-block fw-bold text-truncate">{{ $match['awayTeam']['name'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach

                <footer class="text-center mt-5 text-muted small">
                    <p>Integrasi Data menggunakan Football-Data.org API v4</p>
                </footer>
            </div>
        </div>
    </div>
</body>
</html>