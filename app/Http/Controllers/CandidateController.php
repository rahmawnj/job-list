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
        if ($request->ajax() && $request->has('draw')) {
            $draw = (int) $request->input('draw');
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $length = $length === -1 ? 1000 : min(max($length, 1), 100);
            $search = trim((string) $request->input('search.value', ''));

            $totalRecords = Candidate::count();
            $query = $this->candidatesQuery($search);
            $recordsFiltered = (clone $query)->count();

            $order = $request->input('order.0');
            $orderColumns = [0 => 'id', 1 => 'name', 2 => 'email', 3 => 'phone'];

            if ($order && isset($order['column'], $order['dir'])) {
                $column = $orderColumns[(int) $order['column']] ?? 'id';
                $query->orderBy($column, $order['dir'] === 'asc' ? 'asc' : 'desc');
            } else {
                $query->orderByDesc('created_at')->orderByDesc('id');
            }

            $candidates = $query->skip($start)->take($length)->get();

            $data = $candidates->values()->map(function ($candidate, $key) use ($start) {
                return [
                    'no' => $start + $key + 1,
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

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        }

        return view('dashboard.candidates.index', ['title' => 'Candidates']);
    }

    public function export(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $candidates = $this->candidatesQuery($search)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $escape = static fn ($value) => e($value ?? '-');
        $rows = '';

        foreach ($candidates as $index => $candidate) {
            $jobs = $candidate->jobCandidates
                ->map(fn ($jobCandidate) => optional($jobCandidate->job)->title ?? 'Unknown Job')
                ->unique()
                ->implode(', ');

            $rows .= '<tr>'
                . '<td>' . ($index + 1) . '</td>'
                . '<td>' . $escape($candidate->name) . '</td>'
                . '<td>' . $escape($candidate->email) . '</td>'
                . '<td>' . $escape($candidate->phone) . '</td>'
                . '<td>' . $escape($jobs) . '</td>'
                . '<td>' . $escape($this->candidateLatestMilestone($candidate)) . '</td>'
                . '<td>' . $escape($candidate->linkedin_url) . '</td>'
                . '<td>' . $escape($candidate->cv_url) . '</td>'
                . '</tr>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>'
            . '<table border="1"><thead><tr>'
            . '<th>No</th><th>Name</th><th>Email</th><th>Phone</th><th>Jobs</th>'
            . '<th>Latest Milestone</th><th>LinkedIn</th><th>CV</th>'
            . '</tr></thead><tbody>' . $rows . '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="candidates-' . now()->format('Y-m-d-His') . '.xls"');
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
