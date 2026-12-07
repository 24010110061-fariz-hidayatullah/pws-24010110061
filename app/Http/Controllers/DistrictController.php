<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::orderBy('code')->paginate(10);

        return DistrictResource::collection($districts);
    }

    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function byCity(City $city)
    {
        $districts = $city->districts()
            ->orderBy('code')
            ->paginate(10);

        return DistrictResource::collection($districts);
    }
}
