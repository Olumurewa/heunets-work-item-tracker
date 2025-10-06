<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkItemRequest;
use App\Models\WorkItem;

class WorkItemController extends Controller
{
    public function index()
    {
        return WorkItem::all();
    }

    public function store(StoreWorkItemRequest $request)
    {
        return WorkItem::create($request->validated());
    }
}
