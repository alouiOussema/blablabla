/**
 * Edit your profile Javascript
 *
 * @author		Julien CROUZET <jcrouzet@zilok.com>
 * @version		CVS: $Id:$
 * @uses		http://prototype.conio.net/
 * @uses		http://bennolan.com/behaviour/
 */




var										JavascriptAction_1210 = {

	rules :								{

	/**
	 * If we are in hide optionals mode
	 */
	'.userProfileOptionalPartHidden' :	function(el) {
		/**
		 * If optionals are hidden, 6 is number 4
		 */
		$('setOptionsNumber').innerHTML = '4';
	},
	
	'#showOptionalsLink' :				function(el) {
		
		el.onclick =					function() {
			if ($$('.userProfileOptionalPartHidden').size()) {
				$$('.userProfileOptionalPartHidden').each(
				function(part) {
					part.className = part.className.replace('userProfileOptionalPartHidden', 'userProfileOptionalPart');
					$('setOptionsNumber').innerHTML = '6';
				}
				);
			} else {
				$$('.userProfileOptionalPart').each(
				function(part) {
					part.className = part.className.replace('userProfileOptionalPart', 'userProfileOptionalPartHidden');
					$('setOptionsNumber').innerHTML = '4';
				}
				);
			}
		}
	},



	'lastButNotLeast' :					function() {}

	}, /** rules **/

	showLanguagesPopup :				function(transport, answer) {
		if (!AjaxGettedLanguages) {
			AjaxGettedLanguages = answer.html;
		}
		overlib(AjaxGettedLanguages, STICKY, BGCLASS, 'overDivBackground', FGCLASS, 'overDivForeground');
		Behaviour.apply(MotionRights_Language.rules);
	}
	
}

Behaviour.register(JavascriptAction_1210.rules);