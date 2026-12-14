<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller {
    function index(Request $req) {
        if ($req->filled("to")) {
            return redirect()->route("card.show", array_filter([
                'to' => $req->to,
                'from' => $req->from,
                'wish' => $req->wish
            ]));
        }

        return view('card.index');
    }


    function show(Request $req, string $to, string $from, string $wish) {
        return view("card.show", compact("to", "from", "wish"));
    }
}
