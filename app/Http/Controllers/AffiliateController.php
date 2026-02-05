<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function index()
    {
        $affiliates = Affiliate::latest()->paginate(10);
        return view('affiliates.index', compact('affiliates'));
    }

    public function create()
    {
        return view('affiliates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:affiliates,email',
            'payment_info' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = \Str::slug($validated['name']);

        Affiliate::create($validated);

        return redirect()->route('affiliates.index')
                         ->with('success', 'Afiliado creado exitosamente.');
    }

    public function show(Affiliate $affiliate)
    {
        return view('affiliates.show', compact('affiliate'));
    }

    public function edit(Affiliate $affiliate)
    {
        return view('affiliates.edit', compact('affiliate'));
    }

    public function update(Request $request, Affiliate $affiliate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:affiliates,email,' . $affiliate->id,
            'payment_info' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $validated['slug'] = \Str::slug($validated['name']);

        $affiliate->update($validated);

        return redirect()->route('affiliates.index')
                         ->with('success', 'Afiliado actualizado exitosamente.');
    }

    public function destroy(Affiliate $affiliate)
    {
        $affiliate->delete();
        return redirect()->route('affiliates.index')
            ->with('success', 'Afiliado eliminado correctamente');
    }

    /**
     * Redirige al usuario desde un enlace de afiliado
     *
     * @param string $code
     * @return \Illuminate\Http\Response
     */
    public function redirect($code)
    {
        $affiliate = Affiliate::where('code', $code)->firstOrFail();

        // Aquí puedes agregar lógica adicional como:
        // 1. Registrar el clic en el enlace de afiliado
        // 2. Establecer una cookie para rastrear al afiliado
        // 3. Redirigir a la página principal o a una página específica

        // Por ahora, simplemente redirigimos a la página principal
        return redirect('/')->with('success', '¡Bienvenido a través del enlace de afiliado!');
    }
}
