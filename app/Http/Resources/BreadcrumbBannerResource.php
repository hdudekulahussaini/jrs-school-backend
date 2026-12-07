<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BreadcrumbBannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'page_name' => $this->page_name,
            'page_slug' => $this->page_slug,
            'breadcrumb_title' => $this->breadcrumb_title,
            'title' => $this->title,
            'highlighted_title' => $this->highlighted_title,
            'background_image' => $this->background_image,
            'stats' => $this->when($this->isAboutBanner(), function () {
                return ($this->stats ?? collect())->map(function ($stat) {
                    return [
                        'id' => $stat->id,
                        'icon' => $stat->icon,
                        'value' => $stat->value,
                        'label' => $stat->label,
                        'sort_order' => $stat->sort_order,
                    ];
                })->values();
            }),
        ];
    }
}
