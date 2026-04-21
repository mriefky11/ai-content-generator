<?php

namespace App\Http\Controllers;

use App\Http\Requests\Content\GenerateContentRequest;
use App\Models\ContentHistory;
use App\Services\ContentService;
use App\Services\ContentHistoryService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentController extends Controller
{
    public function __construct(
        private ContentService $contentService,
        private ContentHistoryService $historyService
    ) {}

    public function index()
    {
        return view('generate');
    }

    public function generate(GenerateContentRequest $request)
    {
        try {
            $result = $this->contentService->generate(
                $request->validated(),
                $request->user()->id,
            );

            return redirect()
                ->route('content.generate.index')
                ->with('result', $result);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function history(Request $request)
    {
        $search = $request->string('search')->toString();
        $histories = $this->historyService->paginateByUser($request->user()->id, $search, 10);

        return view('history', [
            'histories' => $histories->withQueryString(),
            'search' => $search,
        ]);
    }

    public function destroy(ContentHistory $contentHistory, Request $request)
    {
        abort_if($contentHistory->user_id !== $request->user()->id, 403);

        $contentHistory->delete();

        return redirect()
            ->route('content.history.index')
            ->with('success', 'History berhasil dihapus.');
    }

    public function export(ContentHistory $contentHistory, Request $request): StreamedResponse
    {
        abort_if($contentHistory->user_id !== $request->user()->id, 403);

        $filename = sprintf(
            'content-%s-%s.txt',
            $contentHistory->id,
            now()->format('YmdHis')
        );

        $text = implode(PHP_EOL . PHP_EOL, [
            "Jenis Konten: {$contentHistory->content_type}",
            "Topik: {$contentHistory->topic}",
            "Target Audiens: {$contentHistory->target_audience}",
            "Gaya Bahasa: {$contentHistory->tone}",
            'Kata Kunci: ' . ($contentHistory->keywords ?: '-'),
            'Konten Hasil Generate:',
            $contentHistory->result,
        ]);

        return response()->streamDownload(function () use ($text) {
            echo $text;
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
