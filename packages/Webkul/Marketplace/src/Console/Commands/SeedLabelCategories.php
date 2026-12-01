<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Webkul\Category\Repositories\CategoryRepository;

class SeedLabelCategories extends Command
{
    /**
     * The storefront categories created under the root category, in display order.
     */
    public const CATEGORIES = [
        'Woven Labels',
        'Printed Labels',
        'Care Labels',
        'Size Labels',
        'Hang Tags',
        'Stickers & Barcode Labels',
        'Heat Transfers',
        'Patches',
        'RFID Tags',
        'Packaging',
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:categories:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the label marketplace categories under the root category, skipping ones that exist';

    /**
     * Create the missing categories.
     */
    public function handle(CategoryRepository $categoryRepository): int
    {
        $rootId = core()->getDefaultChannel()->root_category_id;

        foreach (self::CATEGORIES as $position => $name) {
            $slug = Str::slug($name);

            if ($categoryRepository->findBySlug($slug)) {
                $this->line("Exists: {$name}");

                continue;
            }

            $categoryRepository->create([
                'locale' => 'all',
                'name' => $name,
                'slug' => $slug,
                'description' => $name,
                'status' => 1,
                'position' => $position + 1,
                'display_mode' => 'products_and_description',
                'parent_id' => $rootId,
            ]);

            $this->info("Created: {$name}");
        }

        return self::SUCCESS;
    }
}
