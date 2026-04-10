<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Football EAI - High Performance</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; }
        .hero { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 60px 0 80px 0; border-radius: 0 0 50px 50px; }
        .league-nav .btn { border-radius: 20px; padding: 8px 18px; font-weight: 600; margin: 5px; transition: 0.3s; font-size: 0.9rem; }
        .main-card { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: white; margin-top: -30px; }
        #autocomplete-results { z-index: 1050; background: white; border-radius: 15px; overflow: hidden; top: 100%; left: 0; right: 0; }
        .score-pill { background: #f1f5f9; border-radius: 15px; padding: 2px 10px; font-size: 0.75rem; }
    </style>
</head>
<body>

    <div class="hero text-center">
        <h1 class="fw-bold">{{ $competitionName }}</h1>
        <p class="lead opacity-75"></p>
    </div>

    <div class="container text-center" style="margin-top: -35px;">
        <div class="row justify-content-center mb-4">
            <div class="col-md-7 position-relative">
                <div class="card shadow-lg border-0 rounded-pill p-1">
                    <form action="{{ url('/search') }}" method="POST" id="searchForm" class="d-flex">
                        @csrf
                        <input type="text" id="searchInput" name="query" class="form-control border-0 rounded-pill px-4" placeholder="Ketik nama klub..." autocomplete="off" required>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 ms-2">Cari</button>
                    </form>
                </div>
                <div id="autocomplete-results" class="list-group position-absolute shadow-lg mt-2" style="display: none;"></div>
            </div>
        </div>

        <div class="league-nav mb-5">
            <a href="{{ url('/?league=PL') }}" class="btn {{ $league == 'PL' ? 'btn-primary' : 'btn-light shadow-sm' }}">Premier League</a>
            <a href="{{ url('/?league=PD') }}" class="btn {{ $league == 'PD' ? 'btn-primary' : 'btn-light shadow-sm' }}">La Liga</a>
            <a href="{{ url('/?league=SA') }}" class="btn {{ $league == 'SA' ? 'btn-primary' : 'btn-light shadow-sm' }}">Serie A</a>
            <a href="{{ url('/?league=BL1') }}" class="btn {{ $league == 'BL1' ? 'btn-primary' : 'btn-light shadow-sm' }}">Bundesliga</a>
            <a href="{{ url('/?league=FL1') }}" class="btn {{ $league == 'FL1' ? 'btn-primary' : 'btn-light shadow-sm' }}">Ligue 1</a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger rounded-pill">{{ session('error') }}</div>
        @endif

        <div class="card main-card overflow-hidden">
            <div class="table-responsive text-start">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="70">#</th>
                            <th>Klub</th>
                            <th class="text-center">Main</th>
                            <th class="text-center">Last Match</th>
                            <th class="text-center">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($standings as $row)
                        <tr>
                            <td class="text-center fw-bold">{{ $row['position'] }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $row['team']['crest'] }}" width="30" class="me-3">
                                    <a href="{{ url('/team/'.$row['team']['id']) }}" class="text-decoration-none fw-bold text-dark">
                                        {{ $row['team']['name'] }}
                                    </a>
                                </div>
                            </td>
                            <td class="text-center text-muted">{{ $row['playedGames'] }}</td>
                            <td class="text-center">
                                @if($row['last_match'])
                                    <div class="score-pill">
                                        {{ $row['last_match']['homeTeam']['tla'] }} {{ $row['last_match']['score']['fullTime']['home'] }} - {{ $row['last_match']['score']['fullTime']['away'] }} {{ $row['last_match']['awayTeam']['tla'] }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center fw-bold text-primary">{{ $row['points'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        let typingTimer;
        let doneTypingInterval = 300; // Dikurangi jadi 0.3 detik karena server sudah cepat

        $('#searchInput').on('keyup', function() {
            clearTimeout(typingTimer);
            let query = $(this).val();

            if (query.length >= 2) {
                typingTimer = setTimeout(function() {
                    $.ajax({
                        url: "{{ url('/autocomplete') }}",
                        method: "GET",
                        data: { 
                            query: query,
                            league: "{{ $league }}" // MENGIRIM LIGA AKTIF AGAR CEPAT
                        },
                        success: function(data) {
                            $('#autocomplete-results').html(data).fadeIn();
                        }
                    });
                }, doneTypingInterval);
            } else {
                $('#autocomplete-results').hide();
            }
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.col-md-7').length) {
                $('#autocomplete-results').hide();
            }
        });
    });
    </script>
</body>
</html>