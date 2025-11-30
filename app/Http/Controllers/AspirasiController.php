<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Pelaporan;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aspirasis = Aspirasi::latest()->get();
        return view('aspirasi.index', compact('aspirasis'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view ('aspirasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'pelaporan_id'=>'required',
            'status'=>'required',
            'feedback'=>'required',
        ]);

        Aspirasi::create([
            'pelaporan_id'=>$request->get('pelaporan_id'),
            'status'=>$request->get('status'),
            'feedback'=>$request->get('feedback'),
        ]);
        return redirect()->back()->with('message-create', 'Aspirasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pelaporans = Pelaporan::find($id);
        return view('aspirasi.create', compact('pelaporans'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $aspirasis = Aspirasi::find($id);
        return view ('aspirasi.edit', compact('aspirasis'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'pelaporan_id'=>'required',
            'status'=>'required',
            'feedback'=>'required',
        ]);
        
        $aspirasis = Aspirasi::find($id);
        $aspirasis->pelaporan_id = $request->get('pelaporan_id');
        $aspirasis->status = $request->get('status');
        $aspirasis->feedback = $request->get('feedback');
        $aspirasis->save();
        return redirect()->back()->with('message', 'Aspirasi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $aspirasis = Aspirasi::find($id);
        $aspirasis->delete();
        return redirect()->route('aspirasi.index')->with('message', 'Aspirasi berhasil dihapus');
    }
}