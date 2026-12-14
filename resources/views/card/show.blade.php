@extends("layouts.app")

@section("title", "Blessing to " . $to)
@section("content")
    <div class="w-180 h-120 bg-gray-800 rounded-2xl shadow-2xl shadow-cyan-300/30 p-8">
        <h1 class="text-[2.5rem] font-bold text-center text-shadow-md text-amber-100">Blessing Card</h1>
        <h2><b>To:</b> {{ $to }}</h2>
        <p>$wish</p>
        <p>From: {{$from}}</p>

        <a href="{{route("card.index")}}">Create a new card</a>
    </div>
@endsection