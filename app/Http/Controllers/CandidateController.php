<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    private function candidatesQuery(string $search = '')
    {
        $query = Candidate::query()->with([
            'jobCandidates.job',
            'jobCandidates.milestones',
        ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('linkedin_url', 'like', "%{$search}%")
                    ->orWhere('cv_url', 'like', "%{$search}%")
                    ->orWhereHas('jobCandidates.job', function ($jobQuery) use ($search) {
                        $jobQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('jobCandidates.milestones', function ($milestoneQuery) use ($search) {
                        $milestoneQuery->where('step', 'like', "%{$search}%")
                            ->orWhere('status', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    private function candidateLatestMilestone($candidate): string
    {
        $latestJobCandidate = $candidate->jobCandidates->sortByDesc('created_at')->first();
        $latestMilestone = $latestJobCandidate
            ? $latestJobCandidate->milestones->sortByDesc('date')->first()
            : null;

        $step = $latestMilestone->step ?? $latestJobCandidate->step ?? null;
        $date = $latestMilestone->date ?? $latestJobCandidate->date ?? null;

        return $step
            ? str_replace('_', ' ', ucfirst($step))
                . ($date ? ' · ' . \Carbon\Carbon::parse($date)->format('d-m-Y') : '')
            : '-';
    }

    public function index(Request $request)
    {
        // Load candidates directly with the page. DataTables handles search,
        // ordering, pagination, and Excel export in the browser.
        $candidates = $this->candidatesQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $data = $candidates->values()->map(function ($candidate, $key) {
            return [
                'no' => $key + 1,
                'name' => $candidate->name,
                'email' => $candidate->email,
                'phone' => $candidate->phone,
                'jobs' => $candidate->jobCandidates->map(function ($jobCandidate) {
                    return [
                        'title' => optional($jobCandidate->job)->title ?? 'Unknown Job',
                        'url' => url('/dashboard/jobs/' . $jobCandidate->job_id . '/candidates'),
                    ];
                })->values(),
                'latest_milestone' => $this->candidateLatestMilestone($candidate),
                'linkedin_url' => $candidate->linkedin_url,
                'cv_url' => $candidate->cv_url,
                'edit_url' => url('/dashboard/candidates/' . $candidate->id . '/edit'),
                'show_url' => url('/dashboard/candidates/' . $candidate->id),
                'delete_url' => url('/dashboard/candidates/' . $candidate->id),
            ];
        });

        return view('dashboard.candidates.index', [
            'title' => 'Candidates',
            'candidates' => $data,
        ]);
    }

    public function create()
    {
        return view('dashboard.candidates.create', ['title' => 'Create Candidate']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'cv_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
        ]);

        Candidate::create($validated);

        return redirect('/dashboard/candidates')->with('success', 'Candidate has been added.');
    }

    public function show(Candidate $candidate)
    {
        $candidate->load(['jobCandidates.job.company', 'jobCandidates.milestones']);

        return view('dashboard.candidates.show', [
            'title' => 'Candidate Detail',
            'candidate' => $candidate,
        ]);
    }

    public function edit(Candidate $candidate)
    {
        return view('dashboard.candidates.edit', [
            'title' => 'Edit Candidate',
            'candidate' => $candidate,
        ]);
    }

    public function update(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'cv_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
        ]);

        $candidate->update($validated);

        return redirect('/dashboard/candidates')->with('success', 'Candidate has been updated.');
    }

    public function destroy(Candidate $candidate)
    {
        $candidate->delete();

        return redirect('/dashboard/candidates')->with('success', 'Candidate has been deleted.');
    }
}
