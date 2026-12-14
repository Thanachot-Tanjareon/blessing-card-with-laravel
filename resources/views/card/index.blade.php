@extends("layouts.app")

@section("title", "Blessing card")

@section("content")
    <div class="w-180 bg-gray-800 rounded-2xl shadow-2xl shadow-cyan-300/30 p-8">
        <h1 class="text-[2.5rem] font-bold text-center text-blue-200 text-shadow-md text-shadow-amber-200/55 mb-4">Create your blessing card</h1>
        <form action="{{route("card.index")}}" method="get" class="flex flex-col gap-2">
            {{-- <lebel for="">Send to</lebel> --}}
            <input type="text" name="to" required class="bg-gray-700 px-4 pt-1.5 pb-1.5 rounded-md outline-0 text-gray-50" placeholder="Send to someone..." />
            {{-- <lebel for="">From</lebel> --}}
            <input type="text" name="from" required class="bg-gray-700 px-4 pt-1.5 pb-1.5 rounded-md outline-0 text-gray-50" placeholder="Your name...." />
            {{-- <lebel for="">Wish</lebel> --}}
            <input type="text" name="wish" required class="bg-gray-700 px-4 pt-1.5 pb-1.5 rounded-md outline-0 text-gray-50" placeholder="Enter some wish...." />
            <button type="submit" class="bg-blue-500 mt-2 p-1.5 rounded-3xl text-blue-200 font-bold">Create a card</button>
        </form>
    </div>
@endsection