<?php

namespace App\Http\Controllers;

use App\Http\Requests\BackupRestoreConfirmRequest;
use App\Http\Requests\BackupRestorePrepareRequest;
use App\Services\BackupManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function __construct(private readonly BackupManager $backups) {}

    public function index(): View
    {
        return view('backups.index', [
            'current' => $this->backups->stats(),
            'backups' => $this->backups->list(),
        ]);
    }

    public function store(): RedirectResponse
    {
        set_time_limit(0);

        try {
            $this->backups->create();
        } catch (RuntimeException $exception) {
            report($exception);

            return redirect()->route('backups.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('backups.index')->with('success', __('backups.created'));
    }

    public function download(string $backup): BinaryFileResponse
    {
        return response()->download($this->backups->path($backup), $backup);
    }

    public function destroy(string $backup): RedirectResponse
    {
        $this->backups->delete($backup);

        return redirect()->route('backups.index')->with('success', __('backups.deleted'));
    }

    public function restoreForm(string $backup): View
    {
        return view('backups.restore', $this->restoreData($backup));
    }

    public function restorePrepare(BackupRestorePrepareRequest $request, string $backup): RedirectResponse
    {
        $this->backups->find($backup);

        $request->session()->put('backup_restore', [
            'name' => $backup,
            'reason' => trim((string) $request->validated('reason')),
            'expires_at' => now()->addMinutes(15)->getTimestamp(),
        ]);

        return redirect()->route('backups.restore.confirm', $backup);
    }

    public function restoreConfirmForm(string $backup): View|RedirectResponse
    {
        if ($this->pending($backup) === null) {
            return redirect()
                ->route('backups.restore', $backup)
                ->with('error', __('backups.expired'));
        }

        return view('backups.confirm', array_merge($this->restoreData($backup), [
            'reason' => $this->pending($backup)['reason'],
        ]));
    }

    public function restore(BackupRestoreConfirmRequest $request, string $backup): RedirectResponse
    {
        $pending = $this->pending($backup);

        if ($pending === null) {
            return redirect()
                ->route('backups.restore', $backup)
                ->with('error', __('backups.expired'));
        }

        set_time_limit(0);

        try {
            $safety = $this->backups->restore($backup, $pending['reason']);
        } catch (RuntimeException $exception) {
            report($exception);
            $request->session()->forget('backup_restore');

            return redirect()->route('backups.index')->with('error', $exception->getMessage());
        }

        $request->session()->forget('backup_restore');

        return redirect()
            ->route('backups.index')
            ->with('success', __('backups.restored', ['name' => $safety]));
    }

    /**
     * @return array<string, mixed>
     */
    private function restoreData(string $backup): array
    {
        $current = $this->backups->stats();
        $stored = $this->backups->find($backup);

        return [
            'backup' => $stored,
            'current' => $current,
            'comparison' => $this->backups->comparison($current, $stored),
        ];
    }

    /**
     * @return array{name: string, reason: string, expires_at: int}|null
     */
    private function pending(string $backup): ?array
    {
        $pending = session('backup_restore');

        if (! is_array($pending) || ($pending['name'] ?? null) !== $backup) {
            return null;
        }

        if ((int) ($pending['expires_at'] ?? 0) < now()->getTimestamp()) {
            session()->forget('backup_restore');

            return null;
        }

        return $pending;
    }
}
