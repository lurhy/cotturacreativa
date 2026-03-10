<?php namespace Quivi\Spaghettiboost\Console;

use Illuminate\Console\Command;

use OFFLINE\Mall\Models\Product as ProductModel;
use Quivi\Spaghettiboost\Models\Material as MaterialModel;
use DB;

/**
 * MigrateSpaghettiMaterials Command
 *
 * @link https://docs.octobercms.com/3.x/extend/console-commands.html
 */
class MigrateSpaghettiMaterials extends Command
{
    /**
     * @var string signature for the console command.
     */
    protected $signature = 'spaghettiboost:migrate-materials';
    protected $description = 'Migra i materiali esistenti dalla relazione belongsTo alla nuova belongsToMany';

    /**
     * handle executes the console command.
     */
        

    public function handle()
    {
        $this->info('Inizio migrazione materiali...');

        // Recupera tutti i prodotti con il vecchio campo spaghetti_material_id
        $products = ProductModel::whereNotNull('spaghetti_material_id')->get();
        
        $count = 0;

        foreach ($products as $product) {
            // Verifica che il materiale esista nella nuova tabella
            $material = MaterialModel::where('id', $product->spaghetti_material_id)->first();

            if ($material) {
                // Inserisci nella tabella pivot se non esiste già
                $exists = DB::table('quivi_spaghettiboost_products_materials')
                    ->where('product_id', $product->id)
                    ->where('material_id', $material->id)
                    ->exists();

                if (!$exists) {
                    DB::table('quivi_spaghettiboost_products_materials')->insert([
                        'product_id' => $product->id,
                        'material_id' => $material->id
                    ]);
                    $count++;
                    $this->info("Associato Product {$product->name} (ID {$product->id}) con Material {$material->name} (ID {$material->id})");
                }
            }
        }

        $this->info("Migrazione completata. {$count} relazioni create.");
    }
}