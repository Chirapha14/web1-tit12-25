<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;


class CardController extends Controller
{
    function index(Request $resquest){
     
      if($resquest->filled('to')){
        return redirect()->route('card.show', array_filter([
            'to' => $resquest->to,
            'from' => $resquest->from,
            'wish' => $resquest->wish,
        ]));

      }


        return view ('card.index');
    }

    function show(Request $request, string $to, string $from,string $wish){

        return view('card.show', compact('to','from','wish'));

    }
}