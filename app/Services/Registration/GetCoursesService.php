<?php

declare(strict_types=1);

namespace App\Services\Registration;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Enrollment;
use App\Models\UserDetail;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetCoursesService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    public function __construct()
    {
    }

    public function getEnrollments(): void
    {
        $userId = $this->getAuthUserId();

        $detail = UserDetail::query()
            ->where('user_id', $userId)
            ->firstOrFail();

        $enrollments = Enrollment::with([
            'course' => function ($query) {
                $query->select(
                    'id',
                    'name',
                    'slug',
                    'description',
                    'modality',
                    'tags',
                    'start_date',
                    'end_date',
                    'total_seats',
                    'available_seats'
                );
            },
            'userDetail'
        ])
            ->where('user_detail_id', $detail->id)
            ->orderByDesc('enrolled_at')
            ->get();

        $formatted = $enrollments->map(function ($enrollment) {
            $userDetail = $enrollment->userDetail;

            $identificationBase64 = null;
            $photoBase64 = null;
            $receiptPathBase64 = null;

            if ($userDetail?->identification_path && Storage::disk('public')->exists($userDetail->identification_path)) {
                $mime = Storage::disk('public')->mimeType($userDetail->identification_path);
                $identificationBase64 = 'data:' . $mime . ';base64,' .
                    base64_encode(Storage::disk('public')->get($userDetail->identification_path));
            }

            if ($userDetail?->photo_path && Storage::disk('public')->exists($userDetail->photo_path)) {
                $mime = Storage::disk('public')->mimeType($userDetail->photo_path);
                $photoBase64 = 'data:' . $mime . ';base64,' .
                    base64_encode(Storage::disk('public')->get($userDetail->photo_path));
            }

            if ($enrollment->receipt_path && Storage::disk('public')->exists($enrollment->receipt_path)) {
                $mime = Storage::disk('public')->mimeType($enrollment->receipt_path);
                $receiptPathBase64 = 'data:' . $mime . ';base64,' .
                    base64_encode(Storage::disk('public')->get($enrollment->receipt_path));
            }

            return [
                'id' => $enrollment->id,
                'order_id' => $enrollment->order_id,
                'course_id' => $enrollment->course_id,
                'user_detail_id' => $enrollment->user_detail_id,
                'receipt_path' => $this->encodeFileToBase64($enrollment->receipt_path ?? null),
                'enrolled_at' => $enrollment->enrolled_at,
                'status' => $enrollment->status,
                'course' => $enrollment->course,
                'user_detail' => [
                    'id' => $userDetail->id ?? null,
                    'first_name' => $userDetail->first_name ?? null,
                    'last_name' => $userDetail->last_name ?? null,
                    'id_number' => $userDetail->id_number ?? null,
                    'birth_date' => $userDetail->birth_date ?? null,
                    'address' => $userDetail->address ?? null,
                    'identification_base64' => $identificationBase64,
                    'photo_base64' => $photoBase64,
                ],
            ];
        });

        $this->setTransaccionStatus(true);
        $this->setFullResponse($formatted);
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

    public function response(): JsonResponse
    {
        try {
            $this->getEnrollments();
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        } catch (\Throwable $e) {
            $this->setError(
                description: 'Error al obtener matrículas: ' . $e->getMessage(),
                type: 'SERVER_ERROR',
                code: 500
            );
        }

        return $this->getResponse();
    }
}
