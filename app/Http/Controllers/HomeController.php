<?php

namespace App\Http\Controllers;

use App\Models\AcademicMaterial;
use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Headmaster;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\SpmbInfo;
use App\Models\TeacherStaff;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function getProfile(): SchoolProfile
    {
        return SchoolProfile::first() ?? new SchoolProfile();
    }

    public function index()
    {
        $profile = $this->getProfile();
        $currentHeadmaster = Headmaster::current()->first()
            ?? Headmaster::ordered()->latest('order_number')->first();
        $teachers = TeacherStaff::guru()->take(8)->get();
        $staffCount = TeacherStaff::stafTu()->count();
        $guruCount = TeacherStaff::guru()->count();
        $facilities = Facility::orderBy('sort_order')->take(4)->get();
        $latestPosts = Post::published()->take(3)->get();
        $achievements = Achievement::latest()->take(3)->get();
        $galleries = Gallery::latest('event_date')->take(6)->get();
        $latestMaterials = AcademicMaterial::published()->with('user')->latest()->take(3)->get();
        $materialsCount = AcademicMaterial::published()->count();

        return view('pages.home', compact(
            'profile',
            'currentHeadmaster',
            'teachers',
            'staffCount',
            'guruCount',
            'facilities',
            'latestPosts',
            'achievements',
            'galleries',
            'latestMaterials',
            'materialsCount'
        ));
    }

    public function kepalaSekolah()
    {
        $profile = $this->getProfile();
        $currentHeadmaster = Headmaster::current()->first()
            ?? Headmaster::ordered()->latest('order_number')->first();
        $headmasters = Headmaster::ordered()->get();

        return view('pages.profile.kepala-sekolah', compact('profile', 'currentHeadmaster', 'headmasters'));
    }

    public function visiMisi()
    {
        $profile = $this->getProfile();
        return view('pages.profile.visi-misi', compact('profile'));
    }

    public function guru(Request $request)
    {
        $profile = $this->getProfile();
        $query = TeacherStaff::guru();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('subject', 'like', '%' . $request->q . '%');
            });
        }

        $teachers = $query->paginate(12)->withQueryString();
        return view('pages.profile.guru', compact('profile', 'teachers'));
    }

    public function stafTu()
    {
        $profile = $this->getProfile();
        $staffs = TeacherStaff::stafTu()->get();
        return view('pages.profile.staf-tu', compact('profile', 'staffs'));
    }

    public function fasilitas()
    {
        $profile = $this->getProfile();
        $facilities = Facility::orderBy('sort_order')->get();
        return view('pages.fasilitas', compact('profile', 'facilities'));
    }

    public function ekstrakurikuler()
    {
        $profile = $this->getProfile();
        $ekskul = Extracurricular::all();
        return view('pages.ekstrakurikuler', compact('profile', 'ekskul'));
    }

    public function prestasi()
    {
        $profile = $this->getProfile();
        $achievements = Achievement::latest('year')->get();
        return view('pages.prestasi', compact('profile', 'achievements'));
    }

    public function galeri()
    {
        $profile = $this->getProfile();
        $galleries = Gallery::latest('event_date')->paginate(12);
        return view('pages.galeri', compact('profile', 'galleries'));
    }

    public function spmb()
    {
        $profile = $this->getProfile();
        $spmb = SpmbInfo::where('is_active', true)->latest()->first();
        return view('pages.spmb', compact('profile', 'spmb'));
    }

    public function kontak()
    {
        $profile = $this->getProfile();
        return view('pages.kontak', compact('profile'));
    }
}
