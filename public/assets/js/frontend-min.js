(function( $ ) {
	'use strict';

	$(function() {

		// To avoid scope issues, use 'self' instead of 'this'
		// to reference this class from internal events and functions.

		var self = this;
		self.events = {};

		self.init = function() {

			self.bindEvents();
		};

		self.bindEvents = function() {
			
		};

		self.init();
	});

})( jQuery );	