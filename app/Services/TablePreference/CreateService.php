<?php
declare(strict_types=1);

namespace App\Services\TablePreference;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Http\Requests\TablePreference\CreateRequest;
use App\Models\TablePreference;
use App\Repositories\TablePreferenceRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CreateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private CreateRequest $request;
    private TablePreferenceRepository $tablePreferenceRepository;
    private ?TablePreference $tablePreference = null;

    private string $userId;

    public function __construct(CreateRequest $request)
    {
        $this->tablePreferenceRepository = new TablePreferenceRepository();
        $this->request = $request;
        $this->userId = Auth::id();
    }

    public function get(): void{
        $this->tablePreference = $this->tablePreferenceRepository->get(
            tableName: $this->request['tableName'],
            userId: $this->userId
        );
    }
    public function save(): void
    {
        if(!$this->tablePreference){
            $this->tablePreference = $this->tablePreferenceRepository->save([
                'table_name'   => $this->request['tableName'],
                'pageable'     => true,
                'page_size'    => 5,
                'sortable'     => true,
                'reorderable'  => true,
                'resizable'    => true,
                'filterable'   => true,
                'global_filter' => true,
                'exportable'   => true,
                'pdf_export'   => true,
                'xls_export'   => true,
                'csv_export'   => true,
                'user_id'      => $this->userId,
                'created_by'   => $this->userId,
                'is_active'    => true,
            ]);
        }
    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
            $this->get();
            $this->save();
            $this->setTransaccionStatus(true);
            $this->setFullResponse($this->tablePreference);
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
