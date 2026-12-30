<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Image as ImageFacade;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Return the profile page.
     */
    public function showProfile(): View
    {
        return view('profile');
    }

    /**
     * Update a user profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string',
            'bio'  => 'nullable',
        ]);

        $user = User::findOrFail(Auth::user()?->id);
        $user->name = $request->input('name');
        $user->bio = $request->input('bio');
        $user->save();

        session()->flash('message', 'Profile updated.');
        return redirect()->back();
    }

    /**
     * Logic to update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::findOrFail(Auth::user()?->id);

        $user->password = Hash::make($request->input('password'));
        $user->save();

        session()->flash('message', 'Your password was updated successfully.');
        return redirect()->back();
    }

    /**
     * Update the user profile picture.
     *
     * 1. Store the image on disk
     * 2. Make an entry of the image filename in the images table
     * 3. Associate the new image to the user
     */
    public function updateProfilePic(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        try {
            $file = $request->file('image');
            if (!$file instanceof UploadedFile) {
                throw new Exception('No image file provided.');
            }
            $filename = ImageController::sanitizeImageFilename($file);
            $subdirectory = ImageController::$avatarImagesSubdirectory;
            $imageContents = ImageFacade::fromUpload($file)
                ->resize(150, 150)
                ->toBytes();

            if (config('filesystems.default') === 's3') {
                $s3Path = ImageController::$imagesDir . "/$subdirectory/$filename";
                if (config('filesystems.disks.s3.path_prefix') !== null) {
                    $s3Path = config('filesystems.disks.s3.path_prefix') . '/' . $s3Path;
                }
                Storage::disk('s3')->put($s3Path, $imageContents);
            } else {
                $localPath = ImageController::getImagePublicPath($subdirectory, $filename);
                if ($localPath !== null) {
                    file_put_contents($localPath, $imageContents);
                }
            }

            $image = new Image();
            $image->subdirectory = ImageController::$avatarImagesSubdirectory;
            $image->filename = $filename;
            $image->save();

            $user = User::findOrFail(Auth::user()?->id);
            $user->image_id = $image->id;
            $user->save();

            session()->flash('message', 'Avatar updated successfully.');
        } catch (Exception) {
            session()->flash('error', 'Avatar upload failed, please try again.');
        }

        return redirect()->back();
    }

    /**
     * Delete a user profile (account).
     */
    public function delete(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        try {
            $image = Image::findOrFail($user->image_id);
            if (config('filesystems.default') === 's3') {
                $s3Path = ImageController::$imagesDir . "/$image->subdirectory/$image->filename";
                if (config('filesystems.disks.s3.path_prefix') !== null) {
                    $s3Path = config('filesystems.disks.s3.path_prefix') . '/' . $s3Path;
                }
                Storage::disk('s3')->delete($s3Path);
            } else {
                $localPath = ImageController::getImagePublicPath($image->subdirectory, $image->filename);
                if ($localPath !== null) {
                    unlink($localPath);
                }
            }
            $image->delete();
        } catch (ModelNotFoundException) {
            // Don't delete an image that doesn't exist
        }
        $user->delete();

        session()->flash('message', 'User deleted.');
        return redirect()->back();
    }
}
