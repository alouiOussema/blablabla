window.onload=function(){
	// prechargement des grosses images (puis initialisation des rollovers) : 
	InitImages(); // réfère à initrollover.js
	
	// initialisation du comportement du checkbox zoom / pas zoom : 
	InitLinks(); // réfère à initrollover.js 
	
	// Permet l'affichage du nombre d'items au panier dans le header
	getNbrItems(); // réfère à compte_panier.js
	
	// Mais un focus sur le submit quant l'id est trouvé
	
	if ( $('submit2') ) {
		$('submit2').focus();
	}
    if ( $('submit_ogone2') ) {
		$('submit_ogone2').focus();
    }
    if ( $('submit_ogone3') ) {
        $('submit_ogone3').focus();
    }
	
	if(typeof(tableauId) != 'undefined'){
		getTailles(tableauId);
	}
	
	getClientStatusConnexion();
		
	if(typeof(sku) != 'undefined' && (typeof(document.getElementById('lastConsult')) != 'undefined' || typeof(document.getElementById('last_consult_items')) != 'undefined' ) ) {
		dernieresCons();
	}
	
}