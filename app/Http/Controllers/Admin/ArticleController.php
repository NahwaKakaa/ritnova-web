<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleRead;
use App\Models\AuditLog;
use App\Models\CohortArticleSchedule;
use App\Models\ComparisonArticle;
use App\Models\User;
use App\Support\AdminCohort;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Empat artikel edukasi standar kelompok pembanding: isi + versi, jadwal rilis per kohort,
 * dan pemantauan keterbacaan (waktu akses, durasi, status selesai, versi yang diterima).
 */
class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $cohort = AdminCohort::current();
        $articles = ComparisonArticle::orderBy('week')->get();
        $comparisonIds = $cohort ? $this->comparisonIds($cohort->id) : collect();
        $reads = ArticleRead::whereIn('user_id', $comparisonIds)->get()->groupBy('comparison_article_id');

        return view('admin.articles.index', [
            'cohort' => $cohort,
            'articles' => $articles,
            'participants' => $comparisonIds->count(),
            'reads' => $reads,
            'canManage' => $request->user()->role === 'admin',
            'overrides' => $cohort ? CohortArticleSchedule::where('cohort_id', $cohort->id)->pluck('release_at', 'comparison_article_id') : collect(),
        ]);
    }

    public function edit(ComparisonArticle $article): View
    {
        return view('admin.articles.edit', ['article' => $article, 'versions' => $article->versions()->take(10)->get()]);
    }

    public function update(Request $request, ComparisonArticle $article): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'read_estimate' => ['required', 'string', 'max:30'],
            'body' => ['nullable', 'string', 'max:60000'],
        ], [], ['title' => 'judul', 'read_estimate' => 'estimasi durasi baca', 'body' => 'isi artikel']);
        $data['body'] = trim((string) ($data['body'] ?? '')) === '' ? null : $data['body'];

        $contentChanged = $data['title'] !== $article->title || $data['body'] !== $article->body;
        DB::transaction(function () use ($article, $data, $contentChanged, $request) {
            // Simpan versi lama sebelum ditimpa, supaya setiap versi yang diterima peserta bisa ditelusuri.
            if ($contentChanged && ! $article->versions()->where('version', $article->version)->exists()) {
                $article->versions()->create(['version' => $article->version, 'title' => $article->title, 'body' => $article->body, 'edited_by' => null]);
            }
            $article->fill($data);
            if ($contentChanged) {
                $article->version++;
            }
            $article->save();
            if ($contentChanged) {
                $article->versions()->create(['version' => $article->version, 'title' => $article->title, 'body' => $article->body, 'edited_by' => $request->user()->id]);
            }
        });

        return redirect()->route('admin.articles.edit', $article)->with('status', $contentChanged
            ? 'Artikel disimpan sebagai versi '.$article->version.'.'
            : 'Perubahan disimpan. Isi tidak berubah, jadi versi tetap '.$article->version.'.');
    }

    /** Admin: atur jadwal rilis kohort aktif. Kosong = kembali ke jadwal standar (Senin minggu ke-n, 19.00). */
    public function updateSchedule(Request $request): RedirectResponse
    {
        $cohort = AdminCohort::current();
        abort_if($cohort === null, 404);
        $data = $request->validate(['release' => ['array'], 'release.*' => ['nullable', 'date_format:Y-m-d\TH:i']]);

        $changes = [];
        foreach (ComparisonArticle::all() as $article) {
            $value = $data['release'][$article->id] ?? null;
            $at = $value ? Carbon::createFromFormat('Y-m-d\TH:i', $value, config('app.timezone')) : null;
            $default = $article->defaultReleaseAt($cohort);
            if ($at === null || ($default && $at->equalTo($default))) {
                CohortArticleSchedule::where('cohort_id', $cohort->id)->where('comparison_article_id', $article->id)->delete();
            } else {
                CohortArticleSchedule::updateOrCreate(['cohort_id' => $cohort->id, 'comparison_article_id' => $article->id], ['release_at' => $at]);
            }
            $changes[$article->week] = ($at ?? $default)?->toDateTimeString();
        }
        AuditLog::record('article_schedule_updated', $cohort, null, ['releases' => $changes]);

        return back()->with('status', 'Jadwal rilis artikel disimpan.');
    }

    public function reads(): View
    {
        $cohort = AdminCohort::current();
        $articles = ComparisonArticle::orderBy('week')->get();
        $participants = $cohort
            ? User::whereIn('id', $this->comparisonIds($cohort->id))->orderBy('username')->get()
            : collect();
        $reads = ArticleRead::whereIn('user_id', $participants->pluck('id'))->with('article:id,week')->get();

        return view('admin.articles.reads', [
            'cohort' => $cohort,
            'articles' => $articles,
            'participants' => $participants,
            'grid' => $reads->groupBy('user_id')->map(fn ($rows) => $rows->keyBy('comparison_article_id')),
            'log' => $reads->sortByDesc('last_opened_at')->values(),
            'usernames' => $participants->pluck('username', 'id'),
        ]);
    }

    private function comparisonIds(int $cohortId)
    {
        return User::where('cohort_id', $cohortId)->where('role', User::ROLE_PARTICIPANT)
            ->where('study_group', User::GROUP_COMPARISON)->pluck('id');
    }
}
