<?php

declare(strict_types = 1);

namespace App\Livewire\Projects;

use App\Models\Product;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\ProjectItem;
use App\Models\ProjectVersion;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectDetailsModal extends Component
{
    use WithFileUploads;

    public bool $show = false;

    public bool $showImagePreview = false;

    public ?string $previewImageUrl = null;

    public ?Project $project = null;

    public ?ProjectVersion $version = null;

    public ?int $selectedVersionId = null;

    // Item form
    public ?int $selectedProductId = null;

    public float $quantity = 1.0;

    // Image upload
    /** @var mixed */
    public $newImage;

    #[On('open-project-details')]
    public function openModal(int $projectId): void
    {
        $this->project = Project::with(['versions', 'images', 'kanbanStage', 'tenant'])->findOrFail($projectId);

        $this->version = $this->project->versions()->where('status', 'approved')->first()
            ?? $this->project->versions()->latest('version_number')->first();

        if (! $this->version) {
            $this->version = ProjectVersion::create([
                'project_id'     => $this->project->id,
                'version_number' => 1,
                'name'           => 'V1',
                'status'         => 'draft',
                'total_amount'   => 0,
            ]);
            $this->project->load('versions');
        }

        $this->selectedVersionId = $this->version->id;
        $this->version->load(['items.product', 'images']);

        $this->resetItemForm();
        $this->show = true;
    }

    public function updatedSelectedVersionId(?int $value): void
    {
        if ($value && $this->project instanceof Project) {
            $this->version = $this->project->versions()->find($value);
            $this->version?->load(['items.product', 'images']);
        }
    }

    public function cloneVersion(): void
    {
        if ($this->version instanceof ProjectVersion && $this->project instanceof Project) {
            $newVersion = $this->version->clone();
            $this->project->load('versions');
            $this->version           = $newVersion;
            $this->selectedVersionId = $newVersion->id;
            $this->version->load(['items.product', 'images']);
        }
    }

    public function newVersion(): void
    {
        if ($this->project instanceof Project) {
            /** @var int|null $maxVersion */
            $maxVersion        = $this->project->versions()->max('version_number');
            $nextVersionNumber = (int) ($maxVersion ?? 0) + 1;

            $newVersion = ProjectVersion::create([
                'project_id'     => $this->project->id,
                'version_number' => $nextVersionNumber,
                'name'           => 'V' . $nextVersionNumber,
                'status'         => 'draft',
                'total_amount'   => 0,
            ]);

            $this->project->load('versions');
            $this->version           = $newVersion;
            $this->selectedVersionId = $newVersion->id;
            $this->version->load(['items.product', 'images']);
        }
    }

    public function closeModal(): void
    {
        $this->show    = false;
        $this->project = null;
        $this->version = null;
    }

    public function openImagePreview(string $url): void
    {
        $this->previewImageUrl  = $url;
        $this->showImagePreview = true;
    }

    public function addItem(): void
    {
        if (! $this->version instanceof ProjectVersion || ! $this->selectedProductId) {
            return;
        }

        $product = Product::find($this->selectedProductId);

        if (! $product) {
            return;
        }

        $unitPrice = (float) $product->suggested_sale_price;
        $subtotal  = $unitPrice * $this->quantity;

        $existingItem = ProjectItem::where('project_version_id', $this->version->id)
            ->where('product_id', $this->selectedProductId)
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $this->quantity;
            $existingItem->subtotal = $existingItem->quantity * $existingItem->unit_price;
            $existingItem->save();
        } else {
            ProjectItem::create([
                'project_version_id' => $this->version->id,
                'product_id'         => $this->selectedProductId,
                'quantity'           => $this->quantity,
                'unit_price'         => $unitPrice,
                'subtotal'           => $subtotal,
            ]);
        }

        $this->updateVersionTotal();

        if ($this->version instanceof ProjectVersion) {
            $this->version->load('items.product');
        }

        $this->resetItemForm();
    }

    public function updateQuantity(int $itemId, float $quantity): void
    {
        $item = ProjectItem::find($itemId);

        if ($item && $item->project_version_id === $this->version?->id) {
            $item->quantity = $quantity;
            $item->subtotal = $item->unit_price * $quantity;
            $item->save();

            $this->updateVersionTotal();

            if ($this->version instanceof ProjectVersion) {
                $this->version->load('items.product');
            }
        }
    }

    public function removeItem(int $itemId): void
    {
        $item = ProjectItem::find($itemId);

        if ($item && $item->project_version_id === $this->version?->id) {
            $item->delete();

            $this->updateVersionTotal();

            if ($this->version instanceof ProjectVersion) {
                $this->version->load('items.product');
            }
        }
    }

    private function updateVersionTotal(): void
    {
        if ($this->version instanceof ProjectVersion) {
            $total = $this->version->items()->sum('subtotal');
            $this->version->update(['total_amount' => $total]);
        }
    }

    private function resetItemForm(): void
    {
        $this->selectedProductId = null;
        $this->quantity          = 1.0;
    }

    public function uploadImage(): void
    {
        $this->validate([
            'newImage' => 'image|max:5120', // 5MB max
        ]);

        if ($this->project instanceof Project && $this->version instanceof ProjectVersion && $this->newImage) {
            /** @var UploadedFile $image */
            $image = $this->newImage;
            $path  = $image->store('project-images', 's3');

            ProjectImage::create([
                'project_id'         => $this->project->id,
                'project_version_id' => $this->version->id,
                'path'               => $path,
            ]);

            $this->version->load('images');
            $this->newImage = null;
        }
    }

    public function removeImage(int $imageId): void
    {
        $image = ProjectImage::find($imageId);

        if ($image && $image->project_version_id === $this->version?->id) {
            Storage::disk('s3')->delete($image->path);
            $image->delete();

            $this->version?->load('images');
        }
    }

    public function render(): Factory | View
    {
        return view('livewire.projects.project-details-modal', [
            'products' => Product::orderBy('slug')->get(),
        ]);
    }
}
