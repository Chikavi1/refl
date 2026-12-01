<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    /**
     * Subscribe the authenticated user to a campaign.
     *
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscribe(Campaign $campaign)
    {
        $user = auth()->user();

        // Check if user is authenticated and has the 'user' role
        if (!$user || $user->role !== 'user') {
            return redirect()->back()->with('error', 'Solo los usuarios pueden suscribirse a campañas.');
        }

        // Check if the campaign is active
        if ($campaign->status !== 'active' ||
            $campaign->starts_at > now() ||
            ($campaign->ends_at && $campaign->ends_at < now())) {
            return redirect()->back()->with('error', 'Esta campaña no está disponible para suscripción.');
        }

        // Check if user is already subscribed to this campaign
        if ($user->affiliates()->where('campaign_id', $campaign->id)->exists()) {
            return redirect()->back()->with('info', 'Ya estás suscrito a esta campaña.');
        }

        // Create a new affiliate record
        $affiliate = $user->affiliates()->create([
            'campaign_id' => $campaign->id,
            'business_id' => $campaign->business_id,
            'code' => strtoupper(Str::random(8)),
            'is_active' => true,
            'commission_type' => $campaign->commission_type,
            'commission_value' => $campaign->commission_value,
        ]);

        return redirect()->back()->with('success', '¡Te has suscrito exitosamente a la campaña! Tu código de afiliado es: ' . $affiliate->code);
    }
    /**
     * Display a listing of the campaigns.
     */
    public function index()
    {
        $campaigns = Campaign::with('business');

        if (auth()->user()->role !== 'admin') {
            $campaigns->whereHas('business', function ($query) {
                $query->where('owner_user_id', auth()->id());
            });
        }

        $campaigns = $campaigns->latest()->paginate(10);

        return view('campaigns.index', compact('campaigns'));
    }
    /**
     * Show the form for creating a new campaign.
     */
    public function create()
    {
        $businesses = auth()->user()->isAdmin()
            ? Business::all()
            : collect([Business::firstOrCreate(
                ['owner_user_id' => auth()->id()],
                ['name' => auth()->user()->name, 'is_active' => true]
            )])->filter();

        $conversionTypes = ['sale', 'subscription', 'lead'];
        $commissionTypes = ['percentage', 'fixed'];
        $commissionScopes = ['first_payment', 'recurring', 'lifetime'];
        $attributionModels = ['first_click', 'last_click'];
        $visibilities = ['public', 'private'];
        $statuses = ['draft', 'active', 'paused', 'ended'];

        return view('campaigns.create', compact(
            'businesses',
            'conversionTypes',
            'commissionTypes',
            'commissionScopes',
            'attributionModels',
            'visibilities',
            'statuses'
        ));
    }

    /**
     * Store a newly created campaign in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,paused,ended'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'conversion_type' => ['required', 'in:sale,subscription,lead'],
            'commission_type' => ['required', 'in:percentage,fixed'],
            'commission_value' => ['required', 'numeric', 'min:0'],
            'commission_scope' => ['required', 'in:first_payment,recurring,lifetime'],
            'commission_duration_months' => ['nullable', 'integer', 'min:1'],
            'cookie_duration_days' => ['required', 'integer', 'min:1'],
            'attribution_model' => ['required', 'in:first_click,last_click'],
            'approval_required' => ['nullable', 'boolean'],
            'visibility' => ['required', 'in:public,private'],
        ];

        if (auth()->user()->isAdmin()) {
            $rules['business_id'] = ['required', 'exists:businesses,id'];
        }

        $validated = $request->validate($rules);

        // Ensure the business belongs to the authenticated user unless they are an admin
        // Auto-provision a business profile if the user doesn't have one to prevent 404 errors
        if (!auth()->user()->isAdmin()) {
            $business = Business::firstOrCreate(
                ['owner_user_id' => auth()->id()],
                ['name' => auth()->user()->name, 'is_active' => true]
            );
            $validated['business_id'] = $business->id;
        }

        // Generate slug from name
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);

        // Convert approval_required to boolean if not set
        $validated['approval_required'] = $request->has('approval_required');

        $campaign = Campaign::create($validated);

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('success', 'Campaña creada exitosamente');
    }

    /**
     * Display the specified campaign.
     */
    public function show(Campaign $campaign)
    {
        $this->authorize('view', $campaign);

        return view('campaigns.show', compact('campaign'));
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $businesses = auth()->user()->isAdmin()
            ? Business::all()
            : collect([Business::firstOrCreate(
                ['owner_user_id' => auth()->id()],
                ['name' => auth()->user()->name, 'is_active' => true]
            )])->filter();
        $conversionTypes = ['sale', 'subscription', 'lead'];
        $commissionTypes = ['percentage', 'fixed'];
        $commissionScopes = ['first_payment', 'recurring', 'lifetime'];
        $attributionModels = ['first_click', 'last_click'];
        $visibilities = ['public', 'private'];
        $statuses = ['draft', 'active', 'paused', 'ended'];

        return view('campaigns.edit', compact(
            'campaign',
            'businesses',
            'conversionTypes',
            'commissionTypes',
            'commissionScopes',
            'attributionModels',
            'visibilities',
            'statuses'
        ));
    }

    /**
     * Update the specified campaign in storage.
     */
    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,paused,ended'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'conversion_type' => ['required', 'in:sale,subscription,lead'],
            'commission_type' => ['required', 'in:percentage,fixed'],
            'commission_value' => ['required', 'numeric', 'min:0'],
            'commission_scope' => ['required', 'in:first_payment,recurring,lifetime'],
            'commission_duration_months' => ['nullable', 'integer', 'min:1'],
            'cookie_duration_days' => ['required', 'integer', 'min:1'],
            'attribution_model' => ['required', 'in:first_click,last_click'],
            'approval_required' => ['nullable', 'boolean'],
            'visibility' => ['required', 'in:public,private'],
        ];

        if (auth()->user()->isAdmin()) {
            $rules['business_id'] = ['required', 'exists:businesses,id'];
        }

        $validated = $request->validate($rules);

        // Ensure the business belongs to the authenticated user unless they are an admin
        if (!auth()->user()->isAdmin()) {
            $business = Business::firstOrCreate(
                ['owner_user_id' => auth()->id()],
                ['name' => auth()->user()->name, 'is_active' => true]
            );
            $validated['business_id'] = $business->id;
        }

        // Generate new slug if name has changed
        if ($campaign->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        }

        // Convert approval_required to boolean if not set
        $validated['approval_required'] = $request->has('approval_required');

        $campaign->update($validated);

        return redirect()
            ->route('campaigns.show', $campaign)
            ->with('success', 'Campaña actualizada exitosamente');
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy(Campaign $campaign)
    {
        $this->authorize('delete', $campaign);

        $campaign->delete();

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaña eliminada exitosamente');
    }

    /**
     * Generate a unique slug for the campaign.
     */
    protected function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = Campaign::where('slug', 'LIKE', "{$slug}%")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }
}
