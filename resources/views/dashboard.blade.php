@extends('layout')

@section('content')

<div class="container fade-in">

    <h1 class="title">Uztura Panelis</h1>

    <div class="card profile-card">
        <p><strong>Svars:</strong> {{ $profile->weight }} kg</p>
        <p><strong>Vecums:</strong> {{ $profile->age }}</p>
        <p><strong>Dzimums:</strong> {{ ucfirst($profile->gender) }}</p>
    </div>

    <form method="POST" action="/meal" class="form-card">
        @csrf

        <input type="text" name="name" placeholder="Ēdiena nosaukums" value="{{ old('name') }}">

        <select name="category">
            <option value="">Kategorija</option>
            <option value="brokastis">Brokastis</option>
            <option value="pusdienas">Pusdienas</option>
            <option value="uzkodas">Uzkodas</option>
            <option value="vakariņas">Vakariņas</option>
        </select>

        <input type="number" name="water_ml" placeholder="Ūdens (ml)">
        <input type="number" name="protein" placeholder="Proteīns (g)">
        <input type="number" name="fat" placeholder="Tauki (g)">
        <input type="number" name="carbs" placeholder="Ogļhidrāti (g)">
        <input type="number" name="calories" placeholder="Kalorijas (kcal)">

        <button class="btn">Pievienot</button>
    </form>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div class="success-box">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="card totals-card">
        <h3>Dienas Kopējie Dati</h3>
        <p>💧 Ūdens: {{ $totals['water'] }} ml</p>
        <p>🥩 Proteīns: {{ $totals['protein'] }} g</p>
        <p>🧈 Tauki: {{ $totals['fat'] }} g</p>
        <p>🍞 Ogļhidrāti: {{ $totals['carbs'] }} g</p>
        <p>🔥 Kalorijas: {{ $totals['calories'] }} kcal</p>
    </div>

    <div class="meal-list">
        <h3>Šodienas Ēdieni</h3>

        @forelse($meals as $meal)
            <div class="meal-item">
                <div>
                    <strong>{{ $meal->name }}</strong>
                    <span class="category">{{ ucfirst($meal->category) }}</span>
                </div>

                <div class="macros">
                    <span>{{ $meal->calories }} kcal</span>
                    <span>P: {{ $meal->protein }}g</span>
                    <span>T: {{ $meal->fat }}g</span>
                    <span>O: {{ $meal->carbs }}g</span>
                    <span>💧 {{ $meal->water_ml }}ml</span>
                </div>
            </div>
        @empty
            <p>Nav pievienotu ēdienu.</p>
        @endforelse
    </div>

</div>

@endsection