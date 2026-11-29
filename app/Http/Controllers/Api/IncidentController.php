<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreIncidentRequest;
use App\Http\Requests\UpdateIncidentRequest;
use App\Models\Ward;
use App\Models\Incident;
use App\Http\Resources\IncidentResource;

class IncidentController extends Controller
{
    public function index(Request $request, Ward $ward)
    {
        $request->validate([
            'category' => ['sometimes', 'string'],
            'dateFrom' => ['sometimes', 'date'],
            'dateTo'   => ['sometimes', 'date', 'after_or_equal:dateFrom'],
            'sort'     => ['sometimes', 'in:asc,desc'],
        ]);

        $query = $ward->incidents()
            ->where('is_public', true)
            ->with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('name', $request->category));
        }

        if ($request->filled('dateFrom')) {
            $query->whereDate('reported_at', '>=', $request->dateFrom);
        }

        if ($request->filled('dateTo')) {
            $query->whereDate('reported_at', '<=', $request->dateTo);
        }

        $query->orderBy('reported_at', $request->input('sort', 'asc'))
              ->orderBy('reference_number');

        return IncidentResource::collection($query->paginate());

    }

    public function store(Ward $ward, StoreIncidentRequest $request)
    {

        $incident=$ward->incidents()->create($request->validated());
        return (new IncidentResource($incident->load('category')))->response()->setStatusCode(201);

    }

    public function update(UpdateIncidentRequest $request, Incident $incident)
    {
        $incident->update($request->validated());
        return new IncidentResource($incident->load('category'));

    }
}
