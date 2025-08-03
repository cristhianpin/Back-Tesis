<?php
declare(strict_types=1);

namespace App\Services\Setting;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Enums\SettingsEnum;
use App\Repositories\SettingRepository;
use App\Services\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Storage;

class IndexService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private SettingRepository $settingRepository;
    private array $settings = [];

    public function __construct()
    {
        $this->settingRepository = new SettingRepository();
    }

    public function validate(): void
    {
        $this->settings = $this->settingRepository->all();

        foreach ($this->settings as $index => $setting) {

            if (($setting['type']  === SettingsEnum::IMAGE->value) && (!is_null($setting['value']) && Storage::disk('public')->exists($setting['value']))) {
                $fileContents = Storage::disk('public')->get($setting['value']);
                $mimeType = Storage::disk('public')->mimeType($setting['value']);
                $this->settings[$index]['value'] = "data:$mimeType;base64," . base64_encode($fileContents);
            }
        }
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->validate();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->settings);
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
