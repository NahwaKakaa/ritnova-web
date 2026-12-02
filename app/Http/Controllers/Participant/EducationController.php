<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\ArticleRead;
use App\Models\ComparisonArticle;
use App\Services\ComparisonEducation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Edukasi kesehatan tidur standar (kelompok pembanding): artikel teks, rilis tiap Senin,
 * tanpa kuis atau tugas. Mencatat waktu akses, durasi halaman aktif, status selesai, dan versi.
 */
class EducationController extends Controller
{
    /** Batas tambahan durasi per ping (detik), supaya tab yang tertinggal terbuka tidak menggelembungkan data. */
    private const MAX_PING_SECONDS = 30;

    public function index(Request $request): View
    {
        return view('participant.education.index', ['rows' => ComparisonEducation::forUser($request->user())]);
    }

    public function show(Request $request, ComparisonArticle $article): View
    {
        $user = $request->user();
        abort_unless($article->isReleasedFor($user->cohort), 404);

        $read = null;
        if ($article->isReady()) {
            $read = ArticleRead::firstOrNew(['user_id' => $user->id, 'comparison_article_id' => $article->id]);
            if (! $read->exists) {
                $read->fill(['version_opened' => $article->version, 'first_opened_at' => now(), 'open_count' => 0]);
            }
            $read->last_opened_at = now();
            $read->open_count++;
            $read->save();
        }

        return view('participant.education.show', [
            'article' => $article,
            'read' => $read,
        ]);
    }

    /** Ping dari halaman yang sedang aktif dilihat: tambah durasi baca. */
    public function heartbeat(Request $request, ComparisonArticle $article): JsonResponse
    {
        $seconds = min(self::MAX_PING_SECONDS, max(0, (int) $request->input('seconds')));
        ArticleRead::where('user_id', $request->user()->id)->where('comparison_article_id', $article->id)
            ->increment('active_seconds', $seconds, ['last_opened_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function complete(Request $request, ComparisonArticle $article): RedirectResponse
    {
        $read = ArticleRead::where('user_id', $request->user()->id)->where('comparison_article_id', $article->id)->first();
        abort_if($read === null, 404);
        if ($read->completed_at === null) {
            $read->update(['completed_at' => now(), 'completed_version' => $article->version]);
        }

        return redirect()->route('education.index')->with('status', 'Artikel minggu '.$article->week.' ditandai sudah dibaca. Terima kasih.');
    }
}
