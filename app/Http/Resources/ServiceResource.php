<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Service */
class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'vendor_id' => $this->vendor_id,
            'account_id' => $this->account_id,
            'ip_address' => $this->ip_address,
            'region' => $this->region,
            'operating_system' => $this->operating_system,
            'cpu' => $this->cpu,
            'ram' => $this->ram,
            'storage' => $this->storage,
            'metadata' => $this->metadata,
            'status' => $this->status,
            'notes' => $this->notes,
            'webpanel_installation' => $this->webpanel_installation,
            'application_installation' => $this->application_installation,
            'backup_by_vendor' => (bool) $this->backup_by_vendor,
            'backup' => $this->backup,
            'cloudflare_tunnel' => (bool) $this->cloudflare_tunnel,
            'credential_link' => $this->credential_link,
            'credential_account' => $this->credential_account,
            'credential_password_configured' => $this->hasStoredCredentialPassword(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
