<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Journal;
use Illuminate\Support\Facades\Auth;

class JournalController extends Controller
{

    public function index()
    {
        $journals = Journal::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'user.dashboard',
            compact('journals')
        );
    }


 public function store(Request $request)
{
    $request->validate([

        'title'=>'required',
        'content'=>'required'

    ]);

    Journal::create([

        'user_id'=>Auth::id(),
        'title'=>$request->title,
        'content'=>$request->content,
        'mood' => $request->mood,
        'journal_date' => now()->toDateString()

    ]);

    return back()
    ->with(
        'success',
        'Journal added successfully'
    );
}


public function update(Request $request,$id)
{

    $journal=Journal::findOrFail($id);

    $journal->update([

        'title'=>$request->title,
        'content'=>$request->content

    ]);

    return back()
    ->with(
        'success',
        'Journal updated successfully'
    );

}


public function destroy($id)
{

    $journal=Journal::findOrFail($id);

    $journal->delete();

    return back()
    ->with(
        'success',
        'Journal deleted successfully'
    );

}




   public function search(Request $request)
{

$query=Journal::where(
'user_id',
Auth::id()
);

if($request->search){

$query->where(function($q)
use($request){

$q->where(
'title',
'like',
'%'.$request->search.'%'
)

->orWhere(
'content',
'like',
'%'.$request->search.'%'
);

});

}


if($request->date){

$query->whereDate(
'created_at',
$request->date
);

}


$journals=$query
->latest()
->get();


return view(
'user.dashboard',
compact('journals')
);

}
}