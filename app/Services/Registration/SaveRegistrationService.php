<?php
declare(strict_types=1);

namespace App\Services\Registration;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\UserDetail;
use App\Services\BaseService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SaveRegistrationService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;
    private string $userId;
    private Enrollment $enrollment;

    public function __construct(array $request)
    {
        $this->request = $request;
        $this->userId = $this->getAuthUserId();
    }

    public function save(): void
    {
        $detail = UserDetail::query()->where('user_id', $this->userId)->firstOrFail();

        /** @var UploadedFile|null $identificationFile */
        $identificationFile = $this->request['identification_path'] ?? null;

        /** @var UploadedFile|null $photoFile */
        $photoFile = $this->request['photo_path'] ?? null;

        $identificationPath = $identificationFile?->store('identifications', 'public');
        $photoPath = $photoFile?->store('photos', 'public');

        $detail->update([
            'id_number' => $this->request['id_number'] ?? $detail->id_number,
            'birth_date' => $this->request['birth_date'] ?? $detail->birth_date,
            'address' => $this->request['address'] ?? $detail->address,
            'identification_path' => $identificationPath ?? $detail->identification_path,
            'photo_path' => $photoPath ?? $detail->photo_path,
        ]);

        // Buscar el curso y verificar disponibilidad
        $course = Course::query()->where('id', $this->request['course_id'])->firstOrFail();

        if ($course->available_seats <= 0) {
            throw new \Exception('No hay cupos disponibles para este curso.');
        }

        $course->decrement('available_seats');

        $this->enrollment = Enrollment::create([
            'id' => Str::uuid(),
            'user_detail_id' => $detail->id,
            'course_id' => $this->request['course_id'],
            'enrolled_at' => Carbon::now(),
            'status' => 'PENDIENTE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pdfContract = $this->generateContract($this->enrollment);
        $this->enrollment->update(['pre_contract_path' => $pdfContract]);
    }


    private function generateContract(Enrollment $enrollment): string
    {
        $pdf = PDF::loadView('pdf.contrato', compact('enrollment'));
        $filename = 'contrato_matricula_' . $enrollment->id . '.pdf';
        $path = "public/contratos/{$filename}";
        Storage::put($path, $pdf->output());
        return "storage/contratos/{$filename}";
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
        } catch (\Throwable $e) {
            $this->setError(
                description: 'Error al guardar matrícula: ' . $e->getMessage(),
                type: 'SERVER_ERROR',
                code: 500
            );
        }

        return $this->getResponse();
    }
}
