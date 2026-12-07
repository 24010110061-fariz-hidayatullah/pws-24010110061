<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    /**
     * Menampilkan daftar semua kota.
     */
    public function index()
    {
        $cities = City::orderBy('code')->paginate(10);

        return CityResource::collection($cities);
    }

    /**
     * Menyimpan data kota baru.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu kota.
     */
    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    /**
     * Memperbarui data kota.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Menghapus kota secara soft delete.
     */
    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }

    /**
     * Menampilkan kota berdasarkan provinsi.
     */
    public function byProvince(Province $province)
    {
        $cities = $province->cities()
            ->orderBy('code')
            ->paginate(10);

        return CityResource::collection($cities);
    }
}
