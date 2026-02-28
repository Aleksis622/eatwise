@extends('layout')

@section('content')

<div class="container fade-in">

    <h1 class="title">Sākuma Informācija</h1>

    <form method="POST" action="/profile" class="form-card">
        @csrf

        <input type="number" name="weight" placeholder="Svars (kg)" value="{{ old('weight') }}">
        <input type="number" name="age" placeholder="Vecums" value="{{ old('age') }}">

        <select name="gender">
            <option value="">Izvēlies dzimumu</option>
            <option value="vīrietis" {{ old('gender') == 'vīrietis' ? 'selected' : '' }}>Vīrietis</option>
            <option value="sieviete" {{ old('gender') == 'sieviete' ? 'selected' : '' }}>Sieviete</option>
        </select>

        <button class="btn">Turpināt</button>
    </form>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

</div>

@endsection