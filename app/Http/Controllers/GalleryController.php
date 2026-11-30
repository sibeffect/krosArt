<?php

namespace App\Http\Controllers;

use App\Actions\Gallery\DeleteGalleryFanArt;
use App\Actions\Gallery\StoreGalleryFanArt;
use App\Actions\Gallery\UpdateGalleryFanArt;
use App\Http\Requests\StoreGalleryRequest;
use App\Http\Requests\UpdateGalleryRequest;
use App\Models\Gallery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $fanArt = Gallery::query()
            ->with('user')
            ->latest()
            ->paginate(8);

        return view('pages.Gallery.index', compact('fanArt'));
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
    public function store(StoreGalleryRequest $request, StoreGalleryFanArt $storeGalleryFanArt): RedirectResponse
    {
        $storeGalleryFanArt(
            $request->user(),
            $request->file('image'),
            $request->string('title')->toString(),
        );

        return redirect()
            ->route('gallery.mine')
            ->with('fan-art-uploaded', true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateGalleryRequest $request,
        Gallery $gallery,
        UpdateGalleryFanArt $updateGalleryFanArt,
    ): RedirectResponse {
        $updateGalleryFanArt(
            $gallery,
            $request->string('title')->toString(),
        );

        return redirect()
            ->route('gallery.mine')
            ->with('fan-art-updated', true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Gallery $gallery,
        DeleteGalleryFanArt $deleteGalleryFanArt,
    ): RedirectResponse {
        abort_unless($request->user()->can('delete', $gallery), 403);

        $deleteGalleryFanArt($gallery);

        return redirect()
            ->route('gallery.mine')
            ->with('fan-art-deleted', true);
    }
}
