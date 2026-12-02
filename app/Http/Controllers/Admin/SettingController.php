<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use App\Services\ImageService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function __construct(private SettingService $settings, private ImageService $images) {}

    public function edit(): Response
    {
        return Inertia::render('Admin/Settings/Edit', ['settings' => $this->settings->all()]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $values = $request->validated();
        $oldFavicon = $this->settings->get('favicon');
        $removeFavicon = $request->boolean('remove_favicon');
        unset($values['favicon'], $values['remove_favicon']);

        if ($request->hasFile('favicon')) {
            $values['favicon'] = $this->images->storeFavicon($request->file('favicon'));
        } elseif ($removeFavicon) {
            $values['favicon'] = '';
        }

        $this->settings->setMany($values);

        if ($oldFavicon && array_key_exists('favicon', $values) && $values['favicon'] !== $oldFavicon) {
            $this->images->delete($oldFavicon);
        }

        return back()->with('success', 'Settings updated.');
    }
}
