<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RedirectRequest;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RedirectController extends Controller
{
    public function index(): View
    {
        $redirects = Redirect::latest()->paginate(15);

        return view('admin.redirects.index', compact('redirects'));
    }

    public function create(): View
    {
        return view('admin.redirects.create');
    }

    public function store(RedirectRequest $request): RedirectResponse
    {
        Redirect::create($request->validated());

        return redirect()
            ->route('admin.redirects.index')
            ->with('success', 'Redirect saved successfully.');
    }

    public function show(Redirect $redirect): View
    {
        return view('admin.redirects.show', compact('redirect'));
    }

    public function edit(Redirect $redirect): View
    {
        return view('admin.redirects.edit', compact('redirect'));
    }

    public function update(RedirectRequest $request, Redirect $redirect): RedirectResponse
    {
        $redirect->update($request->validated());

        return redirect()
            ->route('admin.redirects.index')
            ->with('success', 'Redirect updated successfully.');
    }

    public function destroy(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();

        return redirect()
            ->route('admin.redirects.index')
            ->with('success', 'Redirect deleted successfully.');
    }
}
