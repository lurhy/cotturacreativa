<?php namespace Quivi\Spaghettiboost\Console;

use Illuminate\Console\Command;

use October\Rain\Support\Str;

use Carbon\Carbon;
use Faker\Factory as Faker;

use Quivi\Spaghettiboost\Models\Artist;
use Quivi\Spaghettiboost\Models\Post;
use Quivi\Spaghettiboost\Models\Member;

use Offline\Mall\Models\Product;

use Quivi\Website\Models\Form;

class Seeds extends Command
{
    /**
     * @var string signature for the console command.
     */
    protected $signature = 'spaghettiboost:seeds {type?} {quantity?} {category?}';

    /**
     * @var string description is the console command description
     */
    protected $description = 'Seeds Spaghettiboost dbs';

    /**
     * handle executes the console command.
     */
    public function handle()
    {
        $quantity = $this->argument('quantity') ?? 5;
        $type = $this->argument('type') ?? 'all';
        $category = $this->argument('category') ?? 'all'; // posts & calls

        $quantity = intval($quantity);
        $quantity = min($quantity, 50);

        $faker = Faker::create();
        $results = [];

        for ($i = 0; $i < $quantity; $i++) {

            switch ($type) {

                case 'all':
                    $this->createArtist($faker);
                    $this->createPost($faker, $category);
                    $this->createCall($faker, $category);
                    $this->createMember($faker);
                    $this->createProduct($faker, $category);
                    break;

                case 'artists':
                    $this->createArtist($faker);
                    break;

                case 'posts':
                    $this->createPost($faker, $category);
                    break;

                case 'calls':
                    $this->createCall($faker, $category);
                    break;

                case 'members':
                    $this->createMember($faker);
                    break;

                case 'products':
                    $this->createProduct($faker, $category);
                    break;

                default:
                    $type = 0;
                    break;
                }
            }

            switch ($type) {
                case 'all':
                    $this->output->writeln("{$quantity} entries for each class created");
                    break;
                case 0:
                    $this->output->writeln("Unvalid class");
                    break;
                default:
                    $this->output->writeln("{$quantity} {$type} created!");
                    break;
            }
            
    }

    private function createProduct($faker, $category)
    {
        $name = ucfirst($faker->words(rand(1, 8), true));
        $categories = ['merch', 'artwork'];

        if (!$category || !in_array($category, $categories)) {
            $category = $categories[rand(0, count($categories) - 1)];
            if ($category === 'artwork') {
                $is_virtual = true;
            }
        }

        #$content = $faker->words(30, true);
        $slug = Str::slug($name);

        Product::create([
            'name' => $name,
            'published' => 1,
            'category' => $category,
            'slug' => $slug,
            'content' => $content,
            'privacy_policy' => true,
            'newsletter' => true,
        ]);

        
    }

    private function createArtist($faker)
    {
        $gender = (rand(0, 1)) ? 'male' : 'female';
        $firstname = ($gender === 'male') ? $faker->firstNameMale() : $faker->firstNameFemale();
        $lastname = $faker->lastName();
        $slug = Str::slug($firstname . '-' . $lastname);

        Artist::create([
            'published' => 1,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'slug' => $slug,
            'gender' => $gender,
            'birthplace_city' => $faker->city(),
            'birthplace_country' => $faker->state(),
            'birthdate' => $faker->dateTime()->format('Y-m-d H:i:s'),
            'email' => $faker->safeEmail(),
            'bio' => $faker->words(20, true),
            'content' => $faker->words(30, true),
            'privacy_policy' => true,
            'newsletter' => true,
        ]);
    }

    private function createPost($faker, $category)
    {
        $title = ucfirst($faker->words(rand(1, 8), true));
        $categories = ['collaborazioni', 'mostre', 'capsule'];

        if (!$category || !in_array($category, $categories)) {
            $category = $categories[rand(0, count($categories) - 1)];
        }

        $content = $faker->words(30, true);
        $slug = Str::slug($title);

        Post::create([
            'published' => 1,
            'category' => $category,
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'privacy_policy' => true,
            'newsletter' => true,
        ]);
    }

    private function createCall($faker, $category)
    {
        $title = ucfirst($faker->words(rand(1, 8), true));
        
        // TODO ADATTARE CATEGORIE
        //$categories = ['collaborazioni', 'mostre', 'capsule'];
        // if (!$category || !in_array($category, $categories)) {
        //     $category = $categories[rand(0, count($categories) - 1)];
        // } 

        $content = $faker->words(30, true);
        $slug = Str::slug($title);

        

        Form::create([
            'is_published' => 1,
            //'category' => $category,
            'name' => $title,
            'slug' => $slug,
            'content' => $content,
            'privacy' => true,
            'newsletter' => true,
            'date_from' =>  Carbon::now()->subDays(rand(1,3))->format('Y-m-d H:i:s'),
            'date_to' =>  Carbon::now()->addDays(rand(1,3))->format('Y-m-d H:i:s'),
        ]);
    }

    private function createMember($faker)
    {
        $gender = (rand(0, 1)) ? 'male' : 'female';
        $firstname = ($gender === 'male') ? $faker->firstNameMale() : $faker->firstNameFemale();
        $lastname = $faker->lastName();
        $slug = Str::slug($firstname . '-' . $lastname);

        Member::create([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'slug' => $slug,
        ]);
    }

}

// QUERY RIPRISTINO VALORI DEFAULT
// INSERT INTO quivi_spaghettiboost_registrationattitudes (name, published, created_at, updated_at) 
// VALUES 
//     ('Interdisciplinare', true, NOW(), NOW()),
//     ('Arti figurative/arti visive', true, NOW(), NOW()),
//     ('Scultura', true, NOW(), NOW()),
//     ('Performing arts', true, NOW(), NOW()),
//     ('Arti del digitale (digital art)', true, NOW(), NOW()),
//     ('Installazioni', true, NOW(), NOW()),
//     ('Arti grafiche', true, NOW(), NOW()),
//     ('Design', true, NOW(), NOW()),
//     ('Moda', true, NOW(), NOW()),
//     ('Web design', true, NOW(), NOW()),
//     ('Contents creator', true, NOW(), NOW());