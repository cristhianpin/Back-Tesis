<?php
declare(strict_types=1);

namespace App\Services\TablePreference;

use App\Core\Interfaces\ResponseInterface;
use App\Core\Traits\ResponsableManager;
use App\Models\TablePreference;
use App\Repositories\TablePreferenceRepository;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateService extends BaseService implements ResponseInterface
{
    use ResponsableManager;
    private Request $request;
    private TablePreferenceRepository $tablePreferenceRepository;
    private ?TablePreference $tablePreference = null;

    private string $userId;

    public function __construct(Request $request)
    {
        $this->tablePreferenceRepository = new TablePreferenceRepository();
        $this->request = $request;
        $this->userId = Auth::id();
    }

    public function save(): void
    {
        $this->tablePreference = $this->tablePreferenceRepository->save([
            'table_name'   => $this->request['table_name'],
            'pageable'     => $this->request['pageable'],
            'page_size'    => (int)$this->request['page_size'],
            'sortable'     => $this->request['sortable'],
            'reorderable'  => $this->request['reorderable'],
            'resizable'    => $this->request['resizable'],
            'filterable'   => $this->request['filterable'],
            'global_filter' => $this->request['global_filter'],
            'exportable'   => $this->request['exportable'],
            'pdf_export'   => $this->request['pdf_export'],
            'xls_export'   => $this->request['xls_export'],
            'csv_export'   => $this->request['csv_export'],
            'user_id'      => $this->userId,
            'updated_by'   => $this->userId,
            'is_active'    => $this->request['is_active'],
            'cols'          => $this->request['cols'],
            'selected_cols' => $this->request['selected_cols']
        ]);

    }

    public function response(): \Illuminate\Http\JsonResponse
    {
        try {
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
