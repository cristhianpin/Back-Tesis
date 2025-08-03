<?php
declare(strict_types=1);

namespace App\Services\Setting;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Enums\SettingsEnum;
use App\Models\Setting;
use App\Repositories\SettingRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindService extends BaseService implements ResponseInterface
{
    use ResponsableManager;

    private SettingRepository $settingRepository;
    private string $id;

    public function __construct(string $id)
    {
        $this->settingRepository = new SettingRepository();
        $this->id = $id;
    }

    public function findSetting(): Setting
    {
        $setting = $this->settingRepository->get(id: $this->id);

        if (($setting['type']  === SettingsEnum::IMAGE->value) && (!empty($setting->value) && Storage::disk('public')->exists($setting->value))) {
            $fileContents = Storage::disk('public')->get($setting->value);
            $mimeType = Storage::disk('public')->mimeType($setting->value);
            $setting->value = "data:$mimeType;base64," . base64_encode($fileContents);
        }

        return $setting;
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->findSetting());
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
