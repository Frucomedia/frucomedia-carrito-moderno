/* Frucomedia Carrito Moderno · Colores en el listado: cambia la foto del producto al pasar por un color. */
(function () {
	'use strict';
	var CARD = 'li.product, .product, .e-loop-item, .elementor-loop-item';

	function cardImage(sw) {
		var card = sw.closest(CARD);
		if (!card) { return null; }
		return card.querySelector('img.attachment-woocommerce_thumbnail, img.wp-post-image, .woocommerce-LoopProduct-link img, img');
	}

	function swap(sw) {
		var src = sw.getAttribute('data-img');
		var img = cardImage(sw);
		if (!src || !img) { return; }
		if (!img.hasAttribute('data-fcm-src')) {
			img.setAttribute('data-fcm-src', img.currentSrc || img.src);
			img.setAttribute('data-fcm-srcset', img.getAttribute('srcset') || '');
		}
		var srcset = sw.getAttribute('data-srcset') || '';
		if (srcset) { img.setAttribute('srcset', srcset); } else { img.removeAttribute('srcset'); }
		img.src = src;
		var group = sw.parentNode.querySelectorAll('.fcm-swatch');
		for (var i = 0; i < group.length; i++) { group[i].classList.toggle('is-active', group[i] === sw); }
	}

	function restore(box) {
		var sw = box.querySelector('.fcm-swatch');
		var img = sw ? cardImage(sw) : null;
		if (!img || !img.hasAttribute('data-fcm-src')) { return; }
		var srcset = img.getAttribute('data-fcm-srcset');
		if (srcset) { img.setAttribute('srcset', srcset); } else { img.removeAttribute('srcset'); }
		img.src = img.getAttribute('data-fcm-src');
		var group = box.querySelectorAll('.fcm-swatch');
		for (var i = 0; i < group.length; i++) { group[i].classList.remove('is-active'); }
	}

	// Solo con ratón: en pantallas táctiles el toque va directo a la ficha con el color elegido.
	if (!window.matchMedia || !window.matchMedia('(hover: hover)').matches) { return; }

	document.addEventListener('mouseover', function (e) {
		var sw = e.target.closest && e.target.closest('.fcm-swatch[data-img]');
		if (sw) { swap(sw); }
	});
	document.addEventListener('mouseout', function (e) {
		var box = e.target.closest && e.target.closest('.fcm-swatches');
		if (box && !(e.relatedTarget && box.contains(e.relatedTarget))) { restore(box); }
	});
}());
