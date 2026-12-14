@extends("layouts.app")

@section("title", "Blessing to " . $to)
@section("content")
    <div class="w-180 bg-gray-800 rounded-2xl shadow-2xl shadow-cyan-300/30 p-8">
        <h1 class="text-[2.5rem] font-bold text-center text-blue-200 text-shadow-md text-shadow-amber-100/55">Blessing Card</h1>
        <div class="w-[80%] mt-8 mb-7 mx-auto">
            <h2 class="text-3xl text-center">
                <span class="text-shadow-md text-shadow-amber-100/30 text-blue-200 font-bold">{{$wish}}</span>
                <span class="text-amber-200 text-shadow-md text-shadow-white/55">{{$to}} o(*^＠^*)o</span>
            </h2>
            <p class="text-lg text-center text-white mt-3"><b>From: </b>{{$from}}</p>
        </div>
        <a href="{{route("card.index")}}" class="block w-full mt-2.5 text-lg text-center pt-1.5 pb-1.5 text-blue-200 text-shadow-md text-shadow-amber-100/40 bg-blue-500 rounded-2xl">Create a new card</a>
    </div>
@endsection