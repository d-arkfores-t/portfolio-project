<?php

namespace App\Http\Repositories;

interface AnalyticsRepositoryInterface
{
    public function allCompletions($siteurl);
    public function allSiteStatistics($siteurl);

    public function fetchAndProcessSiteStatistics(string $cliName, string $range, string $userName);

    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
