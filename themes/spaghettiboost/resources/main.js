import "./sass/main.scss";

import Alpine from "alpinejs";
import intersect from "@alpinejs/intersect";
// import persist from "@alpinejs/persist";
import collapse from "@alpinejs/collapse";

// Load Alpine Components
import Header from "./js/components/Header";
import BannerCall from "./js/components/Banner_call.js";
import storeGlobal from "./js/store/StoreGlobal.js";
import MasonryFeaturesArticles from "./js/components/Masonry_features_articles.js";  // TODO 
import SliderProducts from "./js/components/SliderProducts.js";
import SliderMainstream from "./js/components/SliderMainstream.js";
import SliderServiceLogos from "./js/components/SliderServiceLogos.js";
import SliderFocusCall from "./js/components/SliderFocusCall.js";
import SliderHomepage from "./js/components/SliderHomepage.js";
import Spacer from './js/components/Spacer.js';
import { InputFiles , DateForm } from './js/components/CallForm.js';
import OpenCart from './js/components/OpenCart.js';
import OpenTicketRequest from './js/components/OpenTicketRequest.js';
// import FiltersPosts from './js/components/FiltersPosts.js';
import FiltersProducts from './js/components/FiltersProducts.js';
import Checkout from './js/components/Checkout.js';

// Alpine directive
import marquee from "./js/directive/marquee.js";
import cursor from "./js/directive/cursor.js";

console.log(
    `%c=== Powered by Quivi ===\n%chttps://quivi.it/`,
    'font-size: 24px; color: #ffad5b; text-transform: uppercase; font-weight: bold;',
    'font-size: 14px; color: #ffad5b;'
  );

$ = jQuery; // fix mall + masonry problem
window.Alpine = Alpine;

Alpine.plugin(intersect);
Alpine.plugin(collapse);
// Alpine.plugin(persist);

// Init Alpine Components
storeGlobal();

Alpine.data("Header", Header);
Alpine.data("BannerCall", BannerCall);
Alpine.data("MasonryFeaturesArticles", MasonryFeaturesArticles); // TODO 
Alpine.data("SliderMainstream", SliderMainstream);
Alpine.data("Spacer", Spacer);
Alpine.data("SliderHomepage", SliderHomepage);
Alpine.data("InputFiles", InputFiles);
Alpine.data("DateForm", DateForm);
Alpine.data("SliderProducts", SliderProducts);
Alpine.data("SliderFocusCall", SliderFocusCall);
Alpine.data("OpenCart", OpenCart);
Alpine.data("OpenTicketRequest", OpenTicketRequest);
// Alpine.data("FiltersPosts", FiltersPosts);
Alpine.data("FiltersProducts", FiltersProducts);
Alpine.data("Checkout", Checkout);
Alpine.data("SliderServiceLogos", SliderServiceLogos);
Alpine.start();

