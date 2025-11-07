<?php

namespace App\Http\Controllers;

use App\Models\Health;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('index');
    }
      public function about()
    {
        return view('about');
    }
      public function contact()
    {
        return view('contact');
    }
     public function Feedback()
    {
        $health=Health::all();
        return view('Feedback',compact('health'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $health=new Health();
        $health ->name=$request->input('name');
        $health ->email=$request->input('email');
        $health ->message=$request->input('message');
        $health->save();
        return redirect()->route('display');



    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Health  $health
     * @return \Illuminate\Http\Response
     */
    public function show(Health $health)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Health  $health
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $health=Health::findOrFail($id);
        return view('edit',compact('health'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Health  $health
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $health=Health::findOrFail($id);
         $health ->name=$request->input('name');
        $health ->email=$request->input('email');
        $health ->message=$request->input('message');
        $health->save();
        return redirect()->route('display');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Health  $health
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $health=Health::findOrFail($id);
        $health->delete();
        return redirect()->route('display');
    }
}
