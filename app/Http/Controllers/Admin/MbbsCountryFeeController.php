<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MbbsCountryFee;
use Illuminate\Http\Request;

class MbbsCountryFeeController extends Controller
{
    public function index()
    {
        $items = MbbsCountryFee::latest()->paginate(10);
        return view('admin.mbbs-country-fee.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mbbs-country-fee.create');
    }

    public function store(Request $request)
    {
        MbbsCountryFee::create($request->all());

        return redirect()->route('admin.mbbs-country-fee.index');
    }

    public function edit(MbbsCountryFee $mbbs_country_fee)
    {
        return view('admin.mbbs-country-fee.edit', compact('mbbs_country_fee'));
    }

    public function update(Request $request, MbbsCountryFee $mbbs_country_fee)
    {
        $mbbs_country_fee->update($request->all());

        return redirect()->route('admin.mbbs-country-fee.index');
    }

    public function destroy(MbbsCountryFee $mbbs_country_fee)
    {
        $mbbs_country_fee->delete();

        return back();
    }
}