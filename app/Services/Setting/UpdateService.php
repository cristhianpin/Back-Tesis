<?php
declare(strict_types=1);

namespace App\Services\Setting;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\Setting;
use App\Repositories\SettingRepository;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use function PHPUnit\Framework\isNull;

class UpdateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private Request $request;
    private SettingRepository $settingRepository;
    private Setting $setting;
    private string|null $value = null;

    public function __construct(Request $request)
    {
        $this->settingRepository = new SettingRepository();
        $this->request = $request;
    }

    public function file(): void
    {
        if ($this->request->hasFile('value')) {
            $file = $this->request->file('value');
            if ($file->isValid()) {
                $path = $file->store('settings', 'public');
                $this->value = $path;
            }
        }
    }


    public function update(): void
    {
        $setting = $this->settingRepository->get(id: $this->request['id']);

        $this->setting = $this->settingRepository->save([
            'id' => $this->request['id'],
            'name' => $this->request['name'],
            'description' => $this->request['description'],
            'value' =>  is_null($this->value) ?  $setting['value'] : $this->value

        ]);
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->file();
            $this->update();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->setting);
        }catch (NotFoundHttpException $exception){
            $this->setError(
                description: $exception->getMessage(),
                type: 'NOT_FOUND',
                code: 404
            );
        }

        return $this->getResponse();
    }
}
