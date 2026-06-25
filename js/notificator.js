var Notificator = Class.create();
Notificator.prototype = {
	initialize: function() {
		this.div = document.createElement('div');
		Element.extend(this.div);
		this.div.setStyle(
			{
				position: "absolute",
				top: '10px',
				left: '10px',
				border: "dashed 1px #000",
				borderLeft: "none",
				borderRight: "none",
				backgroundColor: "#efefef",
				margin: "5px 5px 5px 5px",
				padding: "5px 50px 5px 50px",
				zIndex: 200,
				color: '#cc0000',
				fontWeight: 'bold'
			}
		);
		this.div.hide();
		document.body.appendChild(this.div);
	},
	
	setPosition: function(div_top, div_left) {
		this.div.setStyle({
			top: div_top,
			left: div_left
		});
	},
	
	show: function(message) {
		this.div.innerHTML = message;
		this.div.show();
	},
	
	hide: function() {
		this.div.hide();
	}
	
	
}