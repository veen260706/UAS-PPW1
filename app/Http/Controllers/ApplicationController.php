<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobVacancy;
use App\Models\Application;
use App\Exports\ApplicationsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;
use App\Notifications\NewApplicationNotification;
use App\Models\User;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $jobId = null)
    {
        // Jika jobId ada, ambil aplikasi berdasarkan lowongan tertentu
        // Jika tidak, ambil semua aplikasi (untuk admin)
        $query = Application::with('user', 'job');
        
        if ($jobId) {
            $query->where('job_id', $jobId);
        }
        
        $applications = $query->latest()->paginate(10);

        return view('applications.index', compact('applications'));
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
public function store(Request $request, $jobId)
{
    $request->validate([
        'cv' => 'required|mimes:pdf|max:2048',
    ]);

    // Upload CV
    $cvPath = $request->file('cv')->store('cvs', 'public');

    // Simpan application
    $application = Application::create([
        'user_id' => auth()->id(),
        'job_id'  => $jobId,
        'cv'      => $cvPath,
        'status'  => 'accepted', // bisa default 'pending' atau langsung 'accepted'
    ]);

        // Kirim email ke user
        Mail::to(auth()->user()->email)->send(new JobAppliedMail($application->job, auth()->user()));

        sleep(10);

        // Kirim notifikasi ke admin
        $admin = User::where('role', 'admin')->first();
        $admin->notify(new NewApplicationNotification($application));

        return back()->with('success', 'Lamaran berhasil dikirim! Cek email Anda.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function export()
    {
        return Excel::download(new ApplicationsExport, 'applications.xlsx');
    }
}
