<?php

namespace App\Http\Controllers\Admin;

use App\Models\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::active()->orderBy('name')->get();
        return view('admin.companies.index', compact('companies'));
    }

    public function inactive()
    {
        $companies = Company::inactive()->orderBy('name')->get();
        return view('admin.companies.inactive', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.companies.form', ['company' => new Company]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        Company::create($data);
        return redirect()->route('companies.index')
                         ->with('success', 'Company created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        $products = $company->products()->with(['category'])->get();
        return view('admin.companies.show', compact('company', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        return view('admin.companies.form', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $data = $this->validated($request);
        $company->update($data);
        return redirect()->route('companies.index')
                         ->with(['success', 'Company created successfully']);
    }

    public function deactivate(Company $company)
    {
        $company->update(['is_active' => false]);
        $company->products()->update(['is_hidden' => true]);
        return back()->with('success', "Company \"{$company->name}\" has been deactivated.");
    }

    public function activate(Company $company)
    {
        $company->update(['is_active' => true]);
        return back()->with('success', "Company \"{$company->name}\" has been reactivated.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'          => 'required|string|max:255',
            'address'       => 'required|string',
            'number'     => 'nullable|string|max:50',
            'email'         => 'nullable|email|max:255',
            'owner_name'    => 'nullable|string|max:255',
            'owner_number'  => 'nullable|string|max:50',
            'owner_email'   => 'nullable|email|max:255',
            'contact_name'  => 'nullable|string|max:255',
            'contact_number'=> 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
        ]);
    }
}
