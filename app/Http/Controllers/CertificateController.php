<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\QuizResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    /**
     * Generate (jika belum ada) lalu unduh sertifikat PDF untuk hasil quiz tertentu.
     */
    public function download(QuizResult $quizResult)
    {
        abort_unless(
            in_array($quizResult->id, session('quiz_result_ids', [])),
            403,
            'Sertifikat ini hanya bisa diunduh oleh peserta yang mengerjakan quiz-nya.'
        );

        abort_if($quizResult->score < 60, 403, 'Nilai minimal 60 diperlukan untuk mendapatkan sertifikat.');

        $certificate = $quizResult->certificate ?? Certificate::create([
            'quiz_result_id' => $quizResult->id,
            'participant_name' => $quizResult->participant_name,
            'score' => $quizResult->score,
            'issued_at' => now(),
        ]);

        if (! $certificate->file_path || ! Storage::disk('public')->exists($certificate->file_path)) {
            $pdf = Pdf::loadView('certificates.pdf', [
                'certificate' => $certificate,
                'quizResult' => $quizResult,
            ])->setPaper('a4', 'landscape');

            $fileName = 'certificates/' . $certificate->certificate_number . '.pdf';
            Storage::disk('public')->put($fileName, $pdf->output());

            $certificate->update(['file_path' => $fileName]);
        }

        return Storage::disk('public')->download(
            $certificate->file_path,
            'Sertifikat-' . str_replace(' ', '-', $certificate->participant_name) . '.pdf'
        );
    }
}
