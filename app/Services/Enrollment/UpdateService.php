<?php
declare(strict_types=1);

namespace App\Services\Enrollment;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Repositories\EnrollmentRepository;
use App\Services\BaseService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;
    private EnrollmentRepository $enrollmentRepository;
    private Enrollment $enrollment;

    public function __construct(array $request)
    {
        $this->enrollmentRepository = new EnrollmentRepository();
        $this->request = $request;
    }

    public function update(): void
    {
        $course = $this->enrollmentRepository->getCourse($this->request['course_id']);

        if (!$course) {
            throw new NotFoundHttpException('El curso seleccionado no existe.');
        }

        if ($course->available_seats <= 0) {
            throw new NotFoundHttpException('El curso no tiene cupos disponibles.');
        }

        $today = now();
        if ($today->gt($course->end_date)) {
            throw new NotFoundHttpException('El curso ya ha finalizado.');
        }

        $this->enrollment = $this->enrollmentRepository->save([
            'id' => $this->request['id'],
            'user_detail_id' => $this->request['user_detail_id'],
            'course_id' => $this->request['course_id'],
            'status' => $this->request['status'],
            'updated_by' => $this->getAuthUserId(),
        ]);

        if($this->request['status'] === 'COMPLETADA')
        {
            $receiptPath = $this->generateReceipt($this->enrollment);
            $this->enrollment->update(['receipt_path' => $receiptPath]);
        }
    }

    private function generateReceipt(Enrollment $enrollment): string
    {
        $enrollment->load(['userDetail.user', 'course']);
        $pdf = Pdf::loadView('pdf.comprobante', compact('enrollment'));

        $filename = 'comprobante_matricula_' . $enrollment->id . '.pdf';
        $path = "public/comprobantes/{$filename}";
        Storage::put($path, $pdf->output());

        return "storage/comprobantes/{$filename}";
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->update();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->enrollment->fresh(['userDetail.user', 'course']));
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
