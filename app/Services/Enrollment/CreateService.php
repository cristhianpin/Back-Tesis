<?php
declare(strict_types=1);

namespace App\Services\Enrollment;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Enrollment;
use App\Repositories\EnrollmentRepository;
use App\Services\BaseService;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;


class CreateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;
    private EnrollmentRepository $enrollmentRepository;
    private Enrollment $enrollment;

    public function __construct(array $request)
    {
        $this->request = $request;
        $this->enrollmentRepository = new EnrollmentRepository();
    }

    public function save(): void
    {
        $this->enrollment = $this->enrollmentRepository->save([
            'id' => null,
            'user_detail_id' => $this->request['user_detail_id'],
            'course_id' => $this->request['course_id'],
            'enrolled_at' => Carbon::now(),
            'valid_from' => $this->request['valid_from'],
            'valid_until' => $this->request['valid_until'],
            'status' => $this->request['status'],
            'receipt_path' => $this->request['receipt_path'] ?? null,
            'created_by' => $this->getAuthUserId(),
        ]);

        $pdfPath = $this->generateReceipt($this->enrollment);
        $this->enrollment->update(['receipt_path' => $pdfPath]);
    }

    private function generateReceipt(Enrollment $enrollment): string
    {
        $pdf = PDF::loadView('pdf.comprobante', compact('enrollment'));
        $filename = 'comprobante_matricula_' . $enrollment->id . '.pdf';
        $path = "public/comprobantes/{$filename}";
        Storage::put($path, $pdf->output());
        return "storage/comprobantes/{$filename}";
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->save();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->enrollment);
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        }

        return $this->getResponse();
    }
}
