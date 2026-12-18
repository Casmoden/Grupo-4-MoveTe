<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\SponsorRequest;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SponsorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sponsors = Sponsor::take(4)->get();

        return view('partner', compact('sponsors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SponsorRequest $request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->storeAs('public/sponsors_images', $imageName);
            $imageName = basename($path);
        }

        Sponsor::create([
            'name' => $request->name,
            'user_id' => Auth::id(),
            'email' => $request->email,
            'image' => $imageName ?? null,
        ]);


        return back()->with('success', 'Pedido enviado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sponsor $sponsor)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sponsor $sponsor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SponsorRequest $request, Sponsor $sponsor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sponsor $sponsor)
    {
        //
    }
}
