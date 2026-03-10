<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Artist;
// use Offline\Mall\Models\Product;

use Input;
use DB;

/**
 * Artists Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Artists extends ComponentBase
{

    private $list;
    private $list_initials;

    public function componentDetails()
    {
        return [
            'name' => 'Artists Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties()
    {
        return [];
    }

    public function onRun() {

        if (!empty($this->property('artist_slug'))) {
            try {
                $artist = $this->getArtist($this->property('artist_slug'));
                
                if(!$artist->enable_focus){
                    return \Redirect::to('/404');
                }

                $this->page['artist'] = $artist;
                $this->page['related_artists'] = $this->getRelatedArtists($artist->id);
                $this->page['related_artists_products'] = $this->getRelatedArtistsProducts($artist->id);
                // $this->page['related_artworks'] = $this->getRelatedProducts($artist);

            } catch (\Exception $e) {
                return \Redirect::to('/404');
            }
        } else {

            $this->onFilterArtists();

            // $this->page['highlight_artists'] = Artist::published()->highlighted()->orderBy('nickname', 'asc')->get();
            // $this->page['roster_artists'] = Artist::published()->rostered()->orderBy('nickname', 'asc')->get();

        }

    }

    public function onFilterArtists($paginate = null)
    {;

        $search = Input::get();
        unset($search['page']);

        $this->list = Artist::published()->rostered()->orderBy('nickname', 'asc');

        // INIZIO GENERAZIONE FILTRI

        $artist_decades = Artist::published()
            ->rostered()
            ->select(DB::raw('FLOOR(YEAR(birthdate) / 10) * 10 as decade'))  // Calcola il decennio
            ->distinct()
            ->orderBy('decade')
            ->get()
            ->pluck('decade')  // Estrai i valori della colonna 'decade'
            ->filter()
            ->toArray();

        $this->page['artist_years'] = $artist_decades;

        $artists_birthplace = Artist::select('birthplace_country')->rostered()->distinct()->pluck('birthplace_country')->filter()->toArray();
        $this->page['artists_birthplace_countries'] = $artists_birthplace;


        // VERIFICA SE PRESENTI FILTRI
        if ($search) {

           if (!empty($search['years'])) {
               $selectedYears = array_map('intval', $search['years']);

               $this->list = $this->list->where(function ($query) use ($selectedYears) {
                   foreach ($selectedYears as $year) {
                       $query->orWhereBetween(DB::raw('YEAR(birthdate)'), [$year, $year + 9]);
                   }
               });
           }

            if (!empty($search['birthplace_countries'])) {

                $selectedcountries = $search['birthplace_countries'];

                $this->list = $this->list->where(function ($query) use ($selectedcountries) {
                    $query->whereIn(DB::raw('birthplace_country'), $selectedcountries);
                });

            }

        }

        $this->page["results"] = $this->list->paginate($paginate ?? 999999);

        // Creiamo un array associativo per raggruppare gli artisti per lettera iniziale del nickname
        $grouped_artists = [];

        foreach ($this->page["results"] as $artist) {
            // Estrai la prima lettera del nickname e convertila in maiuscolo
            $initial = strtoupper(substr($artist->nickname, 0, 1));

            // Verifica se esiste già un gruppo per questa iniziale
            if (!isset($grouped_artists[$initial])) {
                $grouped_artists[$initial] = [];
            }

            // Aggiungi l'artista al gruppo corrispondente
            $grouped_artists[$initial][] = $artist;
        }

        // Passa l'array raggruppato alla pagina
        $this->page['results'] = $grouped_artists;

        //$this->page["qs"] = http_build_query($search); // TODO serve?
        $this->page["search"] = $search;

        $this->getInitialNicknameArtistsArray();

        return [
            '#all_artists' => $this->renderPartial(
                'pages/artists/all_artists',
                [
                    "results" => $this->page["results"],
                ]
            ),
            '#artists_pagination' => $this->renderPartial(
                'pages/artists/artists_pagination',
                [
                    "results" => $this->page["results"],
                ]
            ),
            '#filters_active' => $this->renderPartial(
                'pages/artists/filters_active',
                [
                    "search" => $this->page["search"],
                ]
            ),
        ];
    }

    public function getArtist($artist_slug = null) {
        $artist = Artist::where('slug', $artist_slug);
        if (!\BackendAuth::check()) {
            $artist = $artist->published();
        }
        return $artist->firstOrFail();
    }

    public function getRelatedArtists($artist_id = null) {
        $artists = Artist::published()
            ->whereNot('id', $artist_id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->inRandomOrder()
            ->get();

        return $artists ?? null;
    }

    public function getRelatedArtistsProducts($artist_id = null) {
        // Ottieni gli artisti pubblicati che non sono l'artista specificato e hanno prodotti associati
        $artistsWithProducts = Artist::published()
            ->where('id', '!=', $artist_id)
            ->has('products')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Se ci sono meno di 4 artisti con prodotti, aggiungi artisti senza prodotti
        if ($artistsWithProducts->count() < 4) {
            // Calcola quanti artisti mancano
            $remainingCount = 4 - $artistsWithProducts->count();

            // Ottieni artisti pubblicati che non sono l'artista specificato e non hanno prodotti associati
            $artistsWithoutProducts = Artist::published()
                ->where('id', '!=', $artist_id)
                ->doesntHave('products')
                ->orderBy('created_at', 'desc')
                ->take($remainingCount)
                ->get();

            // Unisci gli elenchi di artisti con e senza prodotti
            $artistsWithProducts = $artistsWithProducts->merge($artistsWithoutProducts);
        }
        return $artistsWithProducts;
    }

    // public function getRelatedProducts($artist) {
    //     $relatedProducts = collect();

    //     if ($artist) {
    //         $relatedProducts = $artist->products()
    //             ->published()
    //             ->inRandomOrder()
    //             ->take(4)
    //             ->get();
    //     }

    //     return $relatedProducts;
    // }

    public function getInitialNicknameArtistsArray() {
        $artists = Artist::published()->orderBy('nickname', 'asc')->get();

        // Creiamo un array associativo per raggruppare gli artisti per lettera iniziale del nickname
        $grouped_artists = [];

        foreach ($artists as $artist) {
            // Estrai la prima lettera del nickname e convertila in maiuscolo
            $initial = strtoupper(substr($artist->nickname, 0, 1));

            // Verifica se esiste già un gruppo per questa iniziale
            if (!isset($groupedArtists[$initial])) {
                $grouped_artists[$initial] = [];
            }

            // Aggiungi l'artista al gruppo corrispondente
            $grouped_artists[$initial][] = $artist;
        }

        // Passa l'array raggruppato alla pagina
        $this->page['grouped_initial_artists'] = $grouped_artists;
    }



}
