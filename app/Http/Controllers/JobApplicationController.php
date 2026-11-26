<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    private array $statuses = ['applied', 'interview', 'offer', 'rejected'];

    public function index(Request $request)
    {
        $applications = JobApplication::where('user_id', auth()->id())
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->input('q');
                $query->where(function ($q) use ($term) {
                    $q->where('company', 'like', "%{$term}%")
                      ->orWhere('position', 'like', "%{$term}%");
                });
            })
            ->latest('applied_date')
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.create', ['statuses' => $this->statuses]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();

        JobApplication::create($data);

        return redirect()->route('applications.index')
            ->with('success', 'Application added successfully!');
    }

    public function edit(JobApplication $application)
    {
        $this->checkOwner($application);

        return view('applications.edit', [
            'application' => $application,
            'statuses' => $this->statuses,
        ]);
    }

    public function update(Request $request, JobApplication $application)
    {
        $this->checkOwner($application);

        $application->update($this->validated($request));

        return redirect()->route('applications.index')
            ->with('success', 'Application updated successfully!');
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $this->checkOwner($application);

        $data = $request->validate([
            'status' => 'required|in:' . implode(',', $this->statuses),
        ]);

        $application->update($data);

        return back()->with('success', $application->company . ' moved to ' . ucfirst($data['status']) . '.');
    }

    public function destroy(JobApplication $application)
    {
        $this->checkOwner($application);

        $application->delete();

        return redirect()->route('applications.index')
            ->with('success', 'Application deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:' . implode(',', $this->statuses),
            'applied_date' => 'required|date',
            'interview_date' => 'nullable|date',
            'follow_up_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
    }

    private function checkOwner(JobApplication $application): void
    {
        abort_if($application->user_id !== auth()->id(), 403);
    }
}