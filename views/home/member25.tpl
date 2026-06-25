<!--left--> <div class="left">
 		<h1>{$product->name}</h1>
 <div class="titre">
		{$product->des_court}
		 </div>
       <div class="texte"> 
			{$product->des_long} 
			</div>
 <div class="bande-bleu-1"><span>Member (s)</span></div>
 <div class="bande-gris1">
 <ul>
 <li>{$product->membre_actif} </li><br />

  <li>{$product->membre_actif1} </li><br />
     <li>{$product->membre_actif2}</li>
 </ul></div> 
 <div class="bande-bleu-1"><span> Etat de l'incubation </span></div> 
  <div class="bande-gris1">
 <ul>
 <li>{$catgeory}</li>
 
 
 </ul></div> 
  </div>

 <!--right--> 
 <div class="right">
 
 <div class="cadre"><img src="user_files/thumbs_l/{$product->logo}" border=0></div>
 <div class="bande-bleu-2">
				<span>Parrain (s) technique (s) </span>
				</div>
 <div class="bande-gris2">
				<ul>
				<li> {$product->parrain_technique}</li><br />
				<li> {$product->parrain_technique1}</li>
				</ul>
				</div> 
 
 <div class="bande-bleu-2">
 				<span>Parrain (s) d'affaire(s) </span>
				</div>
 <div class="bande-gris2">
	  			<ul>
		 		<li> {$product->parrain_affaire}</li><br />
		 		<li>  {$product->parrain_affaire1}</li>
		  		</ul>
 				</div> 
 
 <div class="adress">
				 <span>{$product->name}/</span> {$product->site_web} <br /><br />
				 {$product->couriel}<br /><br />
				 Tél.: {$product->telephone}        Cell.:{$product->cellulaire}<br /><br />
				 Région : {$product->region}
				 </div>
 </div> 