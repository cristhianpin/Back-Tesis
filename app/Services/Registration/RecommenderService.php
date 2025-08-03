<?php
declare(strict_types=1);

namespace App\Services\Registration;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Course;
use App\Models\UserDetail;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class RecommenderService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private array $request;

    public function __construct(array $request)
    {
        $this->request = $request;
    }

    public function response(): JsonResponse
    {
        try {
            $detail = UserDetail::query()->where('user_id', $this->getAuthUserId())->first();
            $age = Carbon::parse($detail->birth_date)->age;
            $suggestedTags = $this->matchTagsByInterestsAndAge($this->request['interests'], $age);
            $recommendedCourses = Course::query()
                ->where(function ($query) use ($suggestedTags) {
                    foreach ($suggestedTags as $tag) {
                        $query->orWhere('tags', 'ILIKE', "%{$tag}%");
                    }
                })
                ->where('is_enabled', true)
                ->limit(5)
                ->get();

            $this->setFullResponse($recommendedCourses);
            $this->setTransaccionStatus(true);
        } catch (NotFoundHttpException $exception) {
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        } catch (\Throwable $e) {
            $this->setError(
                description: 'Error interno en la recomendación: ' . $e->getMessage(),
                type: 'SERVER_ERROR',
                code: 500
            );
        }

        return $this->getResponse();
    }

    private function matchTagsByInterestsAndAge(array $interests, int $age): array
    {
        $result = [];

        foreach ($interests as $interest) {
            switch ($interest) {
                case 'Modelaje':
                    $result[] = $age < 18 ? 'Juvenil' : 'Avanzado';
                    $result[] = 'Modelaje';
                    break;
                case 'Pasarela':
                    $result[] = $age >= 15 ? 'Pasarela Profesional' : 'Pasarela Básica';
                    break;
                case 'Comercial':
                    $result[] = 'Publicidad';
                    $result[] = 'Expresión Corporal';
                    break;
                case 'Fotografía':
                    $result[] = 'Fotopose';
                    $result[] = $age < 25 ? 'Estilo Urbano' : 'Elegancia';
                    break;
                case 'Etiqueta y Protocolo':
                    $result[] = 'Etiqueta';
                    $result[] = 'Protocolo';
                    break;
                default:
                    $result[] = $interest;
            }
        }

        return array_unique($result);
    }
}
