const settings = window.wc.wcSettings.getSetting('cardx_data', {});

const label = window.wp.htmlEntities.decodeEntities(
	settings.title || 'Credit Card (CardX)'
);

const CardXContent = () => {
	return window.wp.element.createElement(
		'div',
		null,
		settings.description || 'Pay securely using CardX.'
	);
};

window.wc.wcBlocksRegistry.registerPaymentMethod({

	name: 'cardx',

	label: label,

	content: window.wp.element.createElement(CardXContent),

	edit: window.wp.element.createElement(CardXContent),

	canMakePayment: () => true,

	ariaLabel: label,

	supports: {
		features: settings.supports || [ 'products' ]
	}

});