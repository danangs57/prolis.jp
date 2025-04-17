<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;
use Database\Seeders\AgentSeeder;
use Database\Seeders\AgentProfitSeeder;
use Database\Seeders\BonusSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FileSeeder;
use Database\Seeders\ItemSeeder;
use Database\Seeders\ItemAttributeSeeder;
use Database\Seeders\ItemAttributeValueSeeder;
use Database\Seeders\ItemCategorySeeder;
use Database\Seeders\ItemOptionSeeder;
use Database\Seeders\ItemOptionValueSeeder;
use Database\Seeders\ItemUserVoiceSeeder;
use Database\Seeders\ItemVariationSeeder;
use Database\Seeders\ItemVariationImageSeeder;
use Database\Seeders\ItemVariationItemAttributeValueSeeder;
use Database\Seeders\ItemVariationProfitSeeder;
use Database\Seeders\MemberSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\OrderCostSeeder;
use Database\Seeders\OrderItemSeeder;
use Database\Seeders\OrderItemVariationSeeder;
use Database\Seeders\OrderItemVariationItemOptionValueSeeder;
use Database\Seeders\OrderProfitSeeder;
use Database\Seeders\OrderSaleSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\PageTemplateSeeder;
use Database\Seeders\PageTemplateAccessSeeder;
use Database\Seeders\PageTemplateHeaderSeeder;
use Database\Seeders\PageTemplateItemSeeder;
use Database\Seeders\PageTemplateLimitedUnlockItemSeeder;
use Database\Seeders\PageTemplateQuestionSeeder;
use Database\Seeders\ShippingMethodSeeder;
use Database\Seeders\ShippingMethodVariationSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            AgentSeeder::class,
            // AgentProfitSeeder::class,
            // BonusSeeder::class,
            CategorySeeder::class,
            FileSeeder::class,
            ItemSeeder::class,
            ItemAttributeSeeder::class,
            ItemAttributeValueSeeder::class,
            ItemCategorySeeder::class,
            ItemOptionSeeder::class,
            ItemOptionValueSeeder::class,
            ItemUserVoiceSeeder::class,
            ItemVariationSeeder::class,
            ItemVariationImageSeeder::class,
            // ItemVariationItemAttributeValueSeeder::class,
            ItemVariationProfitSeeder::class,
            // MemberSeeder::class,
            // OrderSeeder::class,
            // OrderCostSeeder::class,
            // OrderItemSeeder::class,
            // OrderItemVariationSeeder::class,
            // OrderItemVariationItemOptionValueSeeder::class,
            // OrderProfitSeeder::class,
            // OrderSaleSeeder::class,
            // PageSeeder::class,
            // PageTemplateSeeder::class,
            // PageTemplateAccessSeeder::class,
            // PageTemplateHeaderSeeder::class,
            // PageTemplateItemSeeder::class,
            // PageTemplateLimitedUnlockItemSeeder::class,
            // PageTemplateQuestionSeeder::class,
            // ShippingMethodSeeder::class,
            // ShippingMethodVariationSeeder::class,
            // UserSeeder::class,
        ]);
    }
}
