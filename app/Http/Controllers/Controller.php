<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function applyResourcePermissions()
    {
        $resource = str($this->getControllerName())
            ->replace('Controller', '')
            ->lower()
            ->append('s');

        $this->middleware("permission:$resource.view")->only(['index', 'show']);
        $this->middleware("permission:$resource.create")->only(['create', 'store']);
        $this->middleware("permission:$resource.edit")->only(['edit', 'update']);
        $this->middleware("permission:$resource.delete")->only(['destroy']);
    }

    private function getControllerName()
    {
        return class_basename(static::class);
    }
}
