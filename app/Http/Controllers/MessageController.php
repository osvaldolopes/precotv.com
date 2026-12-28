<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class MessageController extends Controller
{
    public function message()
    {
        return view('admin.message');
    }

    public function log()
    {
        $filePath = public_path('log.log');

        if (!file_exists($filePath)) {
            return response("Arquivo não encontrado.", 404);
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        rsort($lines);

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function executarpython(): RedirectResponse
    {
        $python  = env('PYTHON_BIN');
        $script  = env('PYTHON_SCRIPT');
        $dir     = env('PYTHON_DIR', base_path());
        $timeout = (int) env('PYTHON_TIMEOUT', 300);

        if (!$python || !$script || !file_exists($python) || !file_exists($script)) {
            return $this->voltarDashboard(
                "Erro: verifique PYTHON_BIN e PYTHON_SCRIPT no .env.\nPython: {$python}\nScript: {$script}",
                'danger'
            );
        }

        set_time_limit($timeout + 30);

        $process = new Process([$python, $script], $dir, ['PYTHONIOENCODING' => 'utf-8']);
        $process->setTimeout($timeout);

        try {
            $process->run();
        } catch (ProcessTimedOutException $e) {
            return $this->voltarDashboard("Erro: o script passou de {$timeout} segundos.", 'danger');
        }

        if (!$process->isSuccessful()) {
            $erro = trim($process->getOutput() . "\n" . $process->getErrorOutput());

            return $this->voltarDashboard("Erro:\n{$erro}", 'danger');
        }

        return $this->voltarDashboard("Resultado:\n" . trim($process->getOutput()), 'success');
    }

    private function voltarDashboard(string $mensagem, string $tipo): RedirectResponse
    {
        return redirect('/dashboard')
            ->with('mensagem', $mensagem)
            ->with('tipo', $tipo);
    }

    public function about()
    {
        return view('admin.about');
    }
}
