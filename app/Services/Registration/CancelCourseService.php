<?php

declare(strict_types=1);

namespace App\Services\Registration;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Enrollment;
use App\Models\UserDetail;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CancelCourseService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;
    private string $userId;
    public function __construct(array $request)
    {
        $this->request = $request;
        $this->userId = $this->getAuthUserId();
    }

    public function response(): JsonResponse
    {
        try {
            $enrollment = Enrollment::query()
                ->where('id', $this->request['enrollment_id'])
                ->where('status', 'PENDIENTE')
                ->firstOrFail();

            $enrollment->status = 'CANCELADA';
            $enrollment->save();

            $this->setFullResponse([
                'message' => 'Matrícula cancelada exitosamente.',
                'enrollment' => $enrollment,
            ]);
            $this->setTransaccionStatus(true);
        } catch (ModelNotFoundException $exception) {
            $this->setError(
                description: 'No se puede cancelar la matrícula.',
                type: 'NOT_FOUND',
                code: 404
            );
        } catch (\Throwable $e) {
            $this->setError(
                description: 'Error interno al cancelar la matrícula: ' . $e->getMessage(),
                type: 'SERVER_ERROR',
                code: 500
            );
        }

        return $this->getResponse();
    }
}
