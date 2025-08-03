<?php

declare(strict_types=1);

namespace App\Services\Contract;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Repositories\EnrollmentRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class IndexService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private EnrollmentRepository $enrollmentRepository;
    private array $enrollment;

    public function __construct()
    {
        $this->enrollmentRepository = new EnrollmentRepository();
    }

    public function validate(): void
    {
        $enrollments = $this->enrollmentRepository->allPending(with: ['userDetail', 'course']);

        foreach ($enrollments as &$enrollment) {
            $enrollment['receipt_path_base64'] = $this->encodeFileToBase64($enrollment['receipt_path'] ?? null);
            $enrollment['pre_contract_path_base64'] = $this->encodeFileToBase64($enrollment['pre_contract_path'] ?? null);
            $userDetail = $enrollment['user_detail'] ?? null;

            if ($userDetail) {
                $enrollment['identification_path_base64'] = $this->encodeFileToBase64($userDetail['identification_path'] ?? null);
                $enrollment['photo_path_base64'] = $this->encodeFileToBase64($userDetail['photo_path'] ?? null);
            } else {
                $enrollment['identification_path_base64'] = null;
                $enrollment['photo_path_base64'] = null;
            }
        }

        $this->enrollment = $enrollments;
    }

    private function encodeFileToBase64(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $localPath = storage_path('app/public/' . str_replace('storage/', '', $path));

        if (!file_exists($localPath)) {
            return null;
        }

        $mime = mime_content_type($localPath);
        $content = file_get_contents($localPath);

        return 'data:' . $mime . ';base64,' . base64_encode($content);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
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
