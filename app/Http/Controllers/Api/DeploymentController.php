<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeployRequest;
use Illuminate\Http\Request;

class DeploymentController extends Controller
{
    /**
     * Run deployment for a new/updated course
     *
     * @param DeployRequest $request
     * @param $environment
     * @return void
     */
    public function deploy(DeployRequest $request, $environment)
    {

    }

    public function getDeploymentHistory(Request $request)
    {

    }
}
