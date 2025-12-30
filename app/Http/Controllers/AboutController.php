<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('id', 'asc')->limit(4)->get(); // Ambil 4 pertama
        return view('about', compact('members'));
    }

    public function uploadPhoto(Request $request, $id)
    {
        try {
            // Validasi
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $member = TeamMember::findOrFail($id);
            
            if (!$request->hasFile('photo')) {
                return redirect()->back()->with('error', 'No file selected');
            }

            $image = $request->file('photo');
            
            if (!$image->isValid()) {
                return redirect()->back()->with('error', 'Invalid file');
            }

            // Bikin nama file unik
            $fileName = 'member_' . $member->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            
            // Simpan file langsung ke public/uploads/team
            $image->move(public_path('uploads/team'), $fileName);
            
            // Hapus foto lama kalau ada
            if ($member->photo) {
                $oldPath = public_path('uploads/team/' . $member->photo);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            // Update database
            $member->photo = $fileName;
            $member->save();
            
            return redirect()->back()->with('success', 'Photo uploaded successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }
}