<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use App\Services\Admin\VendorService;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    protected $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = $this->vendorService->getAllVendors();

        return view('admin.vendors.index', [
            'vendors' => $vendors
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vendors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVendorRequest $request)
    {
        try
        {
            $this->vendorService->createVendor($request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Vendor created successfully'
            ]);

            return redirect()->route('admin.vendors.index');
        }
        catch (\Exception $e)
        {
            return redirect()->back();
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vendor $vendor)
    {
        $vendor = $this->vendorService->getVendorById($vendor);

        return view('admin.vendors.edit', [
            'vendor' => $vendor
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        try
        {
            $vendor = $this->vendorService->getVendorById($vendor);
            $this->vendorService->updateVendor($vendor, $request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Vendor updated successfully'
            ]);

            return redirect()->route('admin.vendors.index');
        }
        catch (\Exception $e)
        {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vendor $vendor)
    {
        try
        {
            $this->vendorService->deleteVendor($vendor);

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Vendor deleted successfully'
            ]);

            return redirect()->route('admin.vendors.index');
        }
        catch (\Exception $e)
        {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
            return redirect()->back();
        }
    }
}
